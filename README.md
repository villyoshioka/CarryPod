# Carry Pod

**WordPress サイトを静的サイトに変換するプラグイン。**

[![License: GPLv3](https://img.shields.io/badge/License-GPLv3-blue.svg)](https://www.gnu.org/licenses/gpl-3.0)
[![WordPress](https://img.shields.io/badge/WordPress-7.0%2B-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.5.12%2B-blue.svg)](https://www.php.net/)
[![Version](https://img.shields.io/badge/Version-3.10.0-green.svg)](https://github.com/villyoshioka/CarryPod/releases)

> **注意**: **コードは公開していますが、サポートは行っていません。**

---

## Carry Pod とは？

自分の PC で作った WordPress サイトをまるごと静的ファイルに変換し、GitHub・Cloudflare Workers・Netlify などへ公開できるプラグインです。

公開するのは静的ファイルだけなので、メンテナンスの手間やセキュリティ上のリスクを抑えられ、表示も軽くなります。

---

## 主な機能

- **複数の出力先**  
  GitHub、GitLab、Cloudflare Workers、Netlify、ローカルの Git リポジトリ、ZIP、ローカルのフォルダから選べます。
- **wp-includes / wp-content の名前変更**  
  攻撃の標的になりやすい WordPress 特有のフォルダ名を、静的化したファイルでは別の名前に変えられます。
- **自動静的化**  
  投稿を公開・更新したときに、静的化を自動で実行できます。

---

## 想定環境

Carry Pod は [Local](https://localwp.com/) や [MAMP](https://www.mamp.info/) などのツールを使って自分の PC（ローカル）で WordPress を動かす使い方を想定しています。

- 管理画面には自分の PC からしかアクセスできないため、外部から攻撃を受けにくくなります。
- WordPress を動かすサーバーが不要なため、費用を抑えられます。静的ホスティングなら、無料または低価格で公開できます。
- 手元の環境なので、壊すことを気にせず試行錯誤できます。

必要なのは PC とドメイン代だけです。

---

## クイックスタート

1. [Releases](https://github.com/villyoshioka/CarryPod/releases) から ZIP をダウンロードし、WordPress 管理画面の「プラグイン → プラグインを追加 → プラグインのアップロード」からインストールして有効化します。
2. 管理メニューの「CarryPod」を開き、出力先とオプションを選びます。
3. 「静的化を実行」ボタンを押して、完了するまで待ちます。

### デバッグモード

不具合の調査や動作確認には、CarryPod の画面の URL の末尾に `&debugmode=on` を付けると、詳細なログを確認できます。無効にするときは `&debugmode=off` を付けます。

---

## プライバシー

ユーザーの追跡や個人データの収集は一切行いません。処理はすべて手元の PC で完結します。

_※ 公開先のサービスへのアップロードと、アップデートの確認のときだけ、外部のサービスに接続します。_

---

## ライセンス

Carry Pod は [GPLv3 ライセンス](https://www.gnu.org/licenses/gpl-3.0) で公開しています。バックグラウンド処理には [Action Scheduler](https://actionscheduler.org/) を使っています。

---

## 謝辞

このプラグインの制作にあたり、先人である [WP2Static](https://github.com/elementor/wp2static) 作者の Leon Stafford 氏に深く敬意を表します。

---

## 開発体制

本プラグインは、開発者が設計および品質管理を行いながら、Anthropic 社の Claude を補助的に用いて開発しています。詳細は [AI 利用ポリシー](AI_POLICY.md) をご参照ください。

**Author**: Vill Yoshioka ([@villyoshioka](https://github.com/villyoshioka))
