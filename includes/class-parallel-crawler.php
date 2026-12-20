<?php
/**
 * Parallel crawler class (implementation based on WP2Static)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CP_Parallel_Crawler {

    private int $concurrency = 5;
    private int $timeout = 30;
    private string $user_agent = 'Carry Pod/1.0';

    public function crawl_urls( array $urls ): array {
        $results = array();
        $chunks = array_chunk( $urls, $this->concurrency );

        foreach ( $chunks as $chunk ) {
            $multi_handle = curl_multi_init();
            $curl_handles = array();

            foreach ( $chunk as $index => $url ) {
                $ch = curl_init();
                curl_setopt( $ch, CURLOPT_URL, $url );
                curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
                curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, true );
                curl_setopt( $ch, CURLOPT_MAXREDIRS, 3 );
                curl_setopt( $ch, CURLOPT_TIMEOUT, $this->timeout );
                curl_setopt( $ch, CURLOPT_USERAGENT, $this->user_agent );

                $parsed_url = parse_url( $url );
                $is_localhost = in_array(
                    $parsed_url['host'] ?? '',
                    array( 'localhost', '127.0.0.1', '::1' ),
                    true
                );

                curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, ! $is_localhost );
                curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, $is_localhost ? 0 : 2 );

                $basic_auth = CP_Settings::get_instance()->get_basic_auth_credentials();
                if ( $basic_auth ) {
                    curl_setopt( $ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC );
                    curl_setopt( $ch, CURLOPT_USERPWD, $basic_auth[0] . ':' . $basic_auth[1] );
                }

                curl_multi_add_handle( $multi_handle, $ch );
                $curl_handles[ $index ] = $ch;
            }

            $running = null;
            do {
                $mrc = curl_multi_exec( $multi_handle, $running );
            } while ( $mrc == CURLM_CALL_MULTI_PERFORM );

            while ( $running && $mrc == CURLM_OK ) {
                if ( curl_multi_select( $multi_handle ) == -1 ) {
                    usleep( 100 );
                }

                do {
                    $mrc = curl_multi_exec( $multi_handle, $running );
                } while ( $mrc == CURLM_CALL_MULTI_PERFORM );
            }

            foreach ( $curl_handles as $index => $ch ) {
                $info = curl_getinfo( $ch );
                $content = curl_multi_getcontent( $ch );
                $error = curl_error( $ch );

                $results[ $chunk[ $index ] ] = array(
                    'content' => $content,
                    'status_code' => $info['http_code'],
                    'effective_url' => $info['url'],
                    'error' => $error,
                    'cached' => false,
                );

                curl_multi_remove_handle( $multi_handle, $ch );
            }

            curl_multi_close( $multi_handle );
        }

        return $results;
    }

    public function set_concurrency( int $concurrency ): void {
        $this->concurrency = max( 1, min( 10, $concurrency ) );
    }

    public function set_timeout( int $timeout ): void {
        $this->timeout = max( 10, $timeout );
    }
}
