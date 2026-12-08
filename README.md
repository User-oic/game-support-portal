# ゲームバグ報告・テスター募集ポータル

## 1. 概要

自作ゲームのバグ報告や改善要望を受け付けるWebアプリケーションです。

プレイヤーはゲームの不具合や要望を投稿でき、管理者は専用の管理画面から報告内容の確認・管理を行えます。

## 2. 主な機能

### 一般ユーザー向け
- バグ報告フォーム
- 報告カテゴリの選択
- プレイヤー名・タイトル・本文の入力
- 入力内容のバリデーション
- 報告送信時の管理者へのメール通知

### 管理者向け
- 管理者ログイン・ログアウト
- 報告一覧の表示
- 報告件数の集計
- 未対応・対応済みステータスの管理
- 報告の削除

## 3. 使用技術

| 項目 | 技術 |
|---|---|
| フレームワーク | Laravel 13 |
| 言語 | PHP 8.4 |
| データベース | SQLite |
| メールテスト | Mailpit |
| 開発環境 | Windows / Laravel Herd |
| バージョン管理 | Git / GitHub |

## 4. データベース構成

### categories（カテゴリ）
- id
- name
- created_at
- updated_at

### reports（報告）
- id
- category_id
- player_name
- title
- body
- status
- created_at
- updated_at

categories と reports は1対多のリレーションで関連付けています。

1つのカテゴリに対して複数の報告を登録できます。

## 5. セキュリティ対策

- Bladeの `{{ }}` による出力エスケープ（XSS対策）
- `@csrf` によるCSRF対策
- バリデーションによる不正な入力の防止
- 認証ミドルウェアによる管理画面へのアクセス制限
- `$fillable` による一括代入可能な項目の制限
- `.env` などの秘密情報をGit管理対象から除外

## 6. 環境構築・起動方法

### ① リポジトリをクローン

```bash
git clone https://github.com/User-oic/game-support-portal.git
cd game-support-portal
```

### ② Composerの依存関係をインストール

```bash
composer install
```

### ③ 環境設定ファイルを作成

```bash
cp .env.example .env
```

### ④ アプリケーションキーを生成

```bash
php artisan key:generate
```

### ⑤ データベースを準備

`.env` のデータベース設定をSQLiteにし、SQLiteのデータベースファイルを用意します。

その後、以下を実行します。

```bash
php artisan migrate --seed
```

### ⑥ 開発サーバーを起動

```bash
php artisan serve
```

ブラウザから以下にアクセスします。

```text
http://127.0.0.1:8000
```

※ メール通知をテストする場合はMailpitなどのメール受信環境を別途設定してください。

※ 管理者アカウントは開発環境で別途作成してください。

## 7. 開発について

本アプリケーションはLaravelを使用したポートフォリオ制作課題として開発しました。

開発中はAIを活用して実装方法の確認やエラーの原因調査を行い、実際に動作確認をしながら修正・改善を繰り返しました。
