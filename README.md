# Certify LMS

マルチ資格対応の資格学習プラットフォームです。受講生は資格ごとの教材で学習し、演習問題・模擬試験で理解度を確かめながら、コーチの面談サポートを受けて資格取得を目指せます。

> プロジェクト構造・ドメインモデル・コードの読み進め方は [ONBOARDING.md](./ONBOARDING.md) を参照してください。

> 設計書の読み順・正本一覧・更新ルールは [設計書の読み方と管理規約](docs/design/README.md) を参照してください。

## 主な機能

| ロール | 機能 |
|---|---|
| 受講生（student） | 教材閲覧 / 演習問題・苦手分野ドリル / 模擬試験（分野別ヒートマップ・合格可能性スコア）/ 面談予約 / チャット / 学習時間・進捗・ストリーク管理 / 修了証の受領 |
| コーチ（coach） | 教材・演習問題・模試の管理 / 担当受講生の進捗フォロー / 面談対応・面談メモ / チャット |
| 管理者（admin） | ユーザー招待・管理 / 資格・資格分類マスタ管理 / 資格へのコーチ割当 / 面談回数の付与 / 全体ダッシュボード |

## 動作環境

- Docker Desktop / Docker Compose
- 開発環境は Laravel Sail で構築します（PHP コンテナ・MySQL・Mailpit・phpMyAdmin を起動）

## 環境構築手順

### 1. リポジトリの clone

```bash
git clone <このリポジトリの URL>
cd <リポジトリ名>
```

### 2. 環境変数ファイルの作成

```bash
cp .env.example .env
```

`.env.example` は Sail 向けに設定済みのため、コピーするだけでローカル開発を始められます（外部サービス連携のキーは後述）。

### 3. 依存パッケージのインストール（初回のみ）

`vendor/` がまだ無いため、初回のみ Docker 経由で Composer を実行します。

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

### 4. Sail エイリアスの設定（推奨）

```bash
alias sail='./vendor/bin/sail'
```

以降のコマンドはこのエイリアス前提で記載します（未設定の場合は `./vendor/bin/sail` に読み替えてください）。

### 5. コンテナの起動

```bash
sail up -d
```

### 6. アプリケーションの初期化

```bash
sail artisan key:generate
sail artisan storage:link
sail artisan migrate:fresh --seed
```

`storage:link` は教材画像・プロフィール画像の配信に必要です。`migrate:fresh --seed` でテーブル作成とデモデータ投入が行われます（いつでも再実行してデータを初期状態に戻せます）。

### 7. フロントエンドのビルド

```bash
sail npm install
sail npm run build
```

Blade / CSS / JS を編集しながら開発する場合は、`build` の代わりに `sail npm run dev` を起動したままにしてください（Vite のホットリロードが効きます）。

### 8. 動作確認

http://localhost:8000 にアクセスし、下記の[ログインアカウント](#ログインアカウント)でログインできればセットアップ完了です。

## 開発環境 URL

| 用途 | URL |
|---|---|
| アプリケーション | http://localhost:8000 |
| phpMyAdmin（DB 確認） | http://localhost:8080 |
| Mailpit（メール確認） | http://localhost:8025 |

アプリケーションが送信するメール（招待メールなど）はすべて Mailpit に届きます。実際のメールは送信されません。

## ログインアカウント

`migrate:fresh --seed` 後、以下の固定アカウントが使えます（パスワードはすべて `password`）。

| ロール | メールアドレス | 備考 |
|---|---|---|
| 管理者 | admin@certify-lms.test | 全機能にアクセス可能 |
| コーチ | coach@certify-lms.test | IT 系資格の担当 |
| コーチ | coach2@certify-lms.test | ビジネス系資格の担当 |
| 受講生 | student@certify-lms.test | 受講中の資格・学習履歴・面談などのデモデータ付き |

このほか、ライフサイクル（招待中 / 受講中 / 卒業 / 退会）を網羅したデモユーザーが投入されます。

> 本サービスは**招待制**です。公開の会員登録画面はありません。新規ユーザーを作るには、管理者でログイン → ユーザー管理から招待 → Mailpit で招待メールの URL を開く → オンボーディング登録、という流れになります。

## テスト

```bash
sail artisan test                  # 全テスト実行
sail artisan test --filter=Xxx    # クラス名・メソッド名で絞り込み
```

## コード整形

Laravel Pint を使用しています。コミット前に実行してください。

```bash
sail bin pint --dirty    # 変更ファイルのみ整形
sail bin pint --test     # 整形漏れの確認（CI 相当のチェック）
```

## 使用技術

- PHP 8.5 / Laravel 10
- MySQL 8.4
- Laravel Fortify（認証）/ Laravel Sanctum（API 認証）
- Blade + Tailwind CSS + Vite（JavaScript は素の JS、フレームワーク不使用）
- PHPUnit / Laravel Pint
- league/commonmark（教材本文の Markdown レンダリング）
- Pusher（チャットのリアルタイム配信）
- Docker（Laravel Sail）

## 環境変数

`.env.example` をコピーするだけで、すべての機能がローカルで動作します（メールは Mailpit に配信されます）。

- `PUSHER_*` — チャットのリアルタイム配信に使用します。有効にする場合は Pusher のキーを取得して設定し、`BROADCAST_DRIVER=pusher` に変更してください。未設定（既定の `BROADCAST_DRIVER=log`）でもメッセージの送受信自体は動作し、相手画面へのリアルタイム反映のみ行われません

新しい環境変数やセットアップ手順を追加した場合は、`.env.example` と本 README に追記し、チームの誰でも環境を再現できる状態を保ってください。

## 要件定義書外の決定事項

### 管理する情報

要件資料に明示されていない個別決定のうち、通知文言・保持・送信時点の内容固定、Seeder再実行、候補0件等を管理する。2026-12-26のユーザー指定により記入欄を設けた。下表は未確定であり、欄の作成を仕様採用とは扱わない。

### 他文書へ委譲する項目

- 正本一覧・読み順・管理規約：[docs/design/README.md](docs/design/README.md)
- QA履歴・回答者・回答状態：[questions.md](docs/design/questions.md)
- 機能・Seederの責務と指定初期データ：[features.md](docs/design/features.md)
- 通常の画面文言・表示箇所・表示用丸め：[screens.md](docs/design/screens.md)
- 物理型・キー・関連・削除制約：[data.md](docs/design/data.md)
- 認可・エンドポイント・API応答：[permissions-api.md](docs/design/permissions-api.md)
- 保存順・競合・バッチ・エラー処理：[behavior.md](docs/design/behavior.md)
- ブラウザAC：[acceptance.md](docs/design/acceptance.md)、内部・API等のT：[test_case.md](docs/design/test_case.md)

### 決定事項の記入欄

| 対象 | 決定内容 | 確認先Q | 状態・根拠 | 実現する契約の参照先 |
|---|---|---|---|---|
| 通知文言 | 未確定。具体的なタイトル・本文・差込項目を回答後にここだけへ記載 | [Q-13](docs/design/questions.md#q-13) | 未回答 | [表示箇所](docs/design/screens.md) |
| 通知・関連記録の保持 | 未確定。保持期間・削除後の参照を区別して記載 | [Q-13](docs/design/questions.md#q-13) | 未回答 | [DBと削除制約](docs/design/data.md) |
| 送信時点の内容固定 | 未確定。対象確定・文言生成・送信・保存のどの時点かを記載 | [Q-13](docs/design/questions.md#q-13) | 未回答 | [保存順](docs/design/behavior.md) |
| Seeder再実行 | 未確定。既存入力の上書き・重複・通知副作用の扱いを記載 | [Q-14](docs/design/questions.md#q-14) | 未回答 | [指定初期データ](docs/design/features.md#seederの責務と指定初期データ)・[保存順](docs/design/behavior.md) |
| 候補0件 | 未確定。候補種別ごとの操作可否を記載 | [Q-15](docs/design/questions.md#q-15) | 未回答 | [0件表示](docs/design/screens.md#表示用丸めと0件表示) |

確定時は決定日・決定者・根拠を添え、QA側には要約とこの節へのリンクを残す。他の正本は決定全文を複写せず、実現に必要な型・処理順・表示箇所のみを管理する。
