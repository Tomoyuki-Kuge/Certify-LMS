# 画面とWeb入力

## 管理する情報

画面一覧・画面遷移・画面項目・Web入力チェック・画面表示文言・表示用丸め・0件表示を管理する。ワイヤーフレームと画像ファイルは作成せず、既存Bladeを画面構成の参照先とする。

## 他文書へ委譲する項目

- 機能目的・対象範囲：[features.md](features.md)
- DB型・集計値・順位：[data.md](data.md)
- サーバー側認可・エンドポイント・API・HTTP応答：[permissions-api.md](permissions-api.md)
- 保存順・失敗時の挙動：[behavior.md](behavior.md)
- QA・決定の状態：[questions.md](questions.md)、ブラウザAC：[acceptance.md](acceptance.md)
- 通知文言・保持等の管理先は[配置規約](README.md#正本一覧)に従う。QAで回答された方針の本文はルートREADME、回答の出典・状態はquestionsを参照する。

## 文書状態と目次

2026-12-29更新。Basic27機能の画面設計にQA回答を反映した。業務要件の根拠は `docs/design/` と `docs/reference/` とし、今回の監査反映で元チケットの明記を再確認した。画面構成・リンク・入力属性・JSON通信の観測根拠は完成済みBlade／JS。コードがそう動くという観測だけで業務仕様を確定しない。

今回の監査後の確認先・時期は[クライアント確認一覧](questions.md#後日クライアントへ確認する事項)を参照する。[確認事項](questions.md#確認事項)のQ-01〜21は回答受領済み。回答で確定した条件と、Q-10の回答済み入力条件と、残る通知文言・方式案を区別する。Q-10により入力エラーは自然な日本語でよく、固定文言の合意待ちにはしない。以下の「Blade観測」は確定QAの代用ではなく、サーバー側の検証実装済み・認可済み・動作確認済みを意味しない。数値や文言がない箇所は補完しない。

- [画面一覧](#画面一覧)
- [Basicの画面対応](#basicの画面対応)
- [画面遷移図](#画面遷移図)
- [画面項目定義](#画面項目定義)
- [Web入力の観測値](#web入力の観測値)
- [入力エラーの表示と文言](#入力エラーの表示と文言)
- [表示用丸めと0件表示](#表示用丸めと0件表示)
- [資料と完成画面の不一致](#資料と完成画面の不一致)
- [確認待ちの事項](#確認待ちの事項)
- [更新と検証](#更新と検証)

## 画面一覧

SC-01からの連番。1ページを1画面とし、同じBladeのロール別表示、タブ、モーダル、空状態は親画面へまとめる。認可を確定する一覧ではなく、利用者欄はBlade・機能一覧で確認したUI文脈を表す。管理者の通知リンク等が存在しても、機能一覧の対象外を解除しない。

Basic外の既存ページも所在確認のため採番する。「既存」は今回の改修要求との直接対応を付けていないページであり、完成・動作保証の意味ではない。Advance専用UIは所在だけを記録する。

| ID | 画面名 | 利用者・UI文脈 | 関連機能・範囲 | 根拠Blade（resources/views/配下） |
|---|---|---|---|---|
| SC-01 | ログイン | 認証前 | 入口 | [auth/login](../../resources/views/auth/login.blade.php) |
| SC-02 | パスワード再設定依頼 | 認証前 | 既存 | [auth/forgot-password](../../resources/views/auth/forgot-password.blade.php) |
| SC-03 | パスワード再設定 | 認証前 | 既存 | [auth/reset-password](../../resources/views/auth/reset-password.blade.php) |
| SC-04 | アカウント作成 | 招待利用者 | F-15・21・22 | [auth/onboarding](../../resources/views/auth/onboarding.blade.php) |
| SC-05 | 招待リンク無効案内 | 招待利用者 | F-15 | [auth/invitation-invalid](../../resources/views/auth/invitation-invalid.blade.php) |
| SC-06 | 受講生ダッシュボード | 受講生 | 既存 | [dashboard/student](../../resources/views/dashboard/student.blade.php) |
| SC-07 | コーチダッシュボード | コーチ | F-26 | [dashboard/coach](../../resources/views/dashboard/coach.blade.php) |
| SC-08 | 管理ダッシュボード | 管理者 | 既存 | [dashboard/admin](../../resources/views/dashboard/admin.blade.php) |
| SC-09 | 卒業後ダッシュボード | 卒業済み受講生 | F-25・27 | [dashboard/graduated](../../resources/views/dashboard/graduated.blade.php) |
| SC-10 | 資格カタログ | 受講生 | 既存 | [certification/index](../../resources/views/certification/index.blade.php) |
| SC-11 | 資格カタログ詳細 | 受講生 | 既存 | [certification/show](../../resources/views/certification/show.blade.php) |
| SC-12 | 受講登録一覧 | 受講生・コーチ・管理者 | F-24 | [enrollment/index](../../resources/views/enrollment/index.blade.php) |
| SC-13 | 受講登録詳細 | 受講生・コーチ・管理者 | F-05・07・17・25 | [enrollment/show](../../resources/views/enrollment/show.blade.php) |
| SC-14 | 教材・演習入口 | 受講生 | 既存 | [learning/index](../../resources/views/learning/index.blade.php) |
| SC-15 | 受講資格別の教材・演習 | 受講生 | 既存 | [learning/enrollments/show](../../resources/views/learning/enrollments/show.blade.php) |
| SC-16 | Part教材詳細 | 受講生 | F-12・18 | [learning/parts/show](../../resources/views/learning/parts/show.blade.php) |
| SC-17 | Chapter教材詳細 | 受講生 | F-12・18 | [learning/chapters/show](../../resources/views/learning/chapters/show.blade.php) |
| SC-18 | Section教材詳細 | 受講生 | F-12・18 | [learning/sections/show](../../resources/views/learning/sections/show.blade.php) |
| SC-19 | 学習時間目標 | 受講生 | 既存 | [learning/hour-targets/show](../../resources/views/learning/hour-targets/show.blade.php) |
| SC-20 | 教材検索結果 | 受講生 | 既存 | [content/search](../../resources/views/content/search.blade.php) |
| SC-21 | Section問題一覧 | 受講生 | 既存 | [quiz/sections/show](../../resources/views/quiz/sections/show.blade.php) |
| SC-22 | Section問題解答 | 受講生 | 既存 | [quiz/sections/question](../../resources/views/quiz/sections/question.blade.php) |
| SC-23 | Section解答結果 | 受講生 | 既存 | [quiz/sections/result](../../resources/views/quiz/sections/result.blade.php) |
| SC-24 | 苦手分野ドリル一覧 | 受講生 | 既存 | [quiz/drills/index](../../resources/views/quiz/drills/index.blade.php) |
| SC-25 | 苦手分野ドリルの問題一覧 | 受講生 | 既存 | [quiz/drills/show](../../resources/views/quiz/drills/show.blade.php) |
| SC-26 | 苦手分野ドリル解答 | 受講生 | 既存 | [quiz/drills/question](../../resources/views/quiz/drills/question.blade.php) |
| SC-27 | 苦手分野ドリル解答結果 | 受講生 | 既存 | [quiz/drills/result](../../resources/views/quiz/drills/result.blade.php) |
| SC-28 | 解答履歴 | 受講生 | 既存 | [quiz/history/index](../../resources/views/quiz/history/index.blade.php) |
| SC-29 | 問題別サマリ | 受講生 | 既存 | [quiz/stats/index](../../resources/views/quiz/stats/index.blade.php) |
| SC-30 | 模試一覧 | 受講生 | 既存 | [mock-exam/index](../../resources/views/mock-exam/index.blade.php) |
| SC-31 | 模試詳細 | 受講生 | 既存 | [mock-exam/show](../../resources/views/mock-exam/show.blade.php) |
| SC-32 | 模試受験待機 | 受講生 | 既存 | [mock-exam-session/lobby](../../resources/views/mock-exam-session/lobby.blade.php) |
| SC-33 | 模試受験 | 受講生 | 既存 | [mock-exam-session/take](../../resources/views/mock-exam-session/take.blade.php) |
| SC-34 | 模試受験結果 | 受講生 | 既存 | [mock-exam-session/result](../../resources/views/mock-exam-session/result.blade.php) |
| SC-35 | 模試キャンセル済み | 受講生 | 既存 | [mock-exam-session/canceled](../../resources/views/mock-exam-session/canceled.blade.php) |
| SC-36 | 模試受験履歴 | 受講生 | 既存 | [mock-exam-session/index](../../resources/views/mock-exam-session/index.blade.php) |
| SC-37 | 面談履歴 | 受講生 | F-19・27 | [meeting/index](../../resources/views/meeting/index.blade.php) |
| SC-38 | 担当面談一覧 | コーチ | 既存 | [meeting/coach/index](../../resources/views/meeting/coach/index.blade.php) |
| SC-39 | 面談予約 | 受講生 | 既存 | [meeting/create](../../resources/views/meeting/create.blade.php) |
| SC-40 | 面談予約詳細 | 受講生・コーチ | F-19 | [meeting/show](../../resources/views/meeting/show.blade.php) |
| SC-41 | 面談回数履歴 | 受講生 | F-19 | [meeting-quota/history](../../resources/views/meeting-quota/history.blade.php) |
| SC-42 | チャット | 受講生・コーチ・管理者文脈 | F-23 | [chat-room/show](../../resources/views/chat-room/show.blade.php) |
| SC-43 | 質問掲示板一覧・モデレーション一覧 | 受講生・コーチ・管理者 | F-01 | [qa-thread/index](../../resources/views/qa-thread/index.blade.php) |
| SC-44 | 質問詳細・モデレーション詳細 | 受講生・コーチ・管理者 | F-01 | [qa-thread/show](../../resources/views/qa-thread/show.blade.php) |
| SC-45 | 質問投稿 | 受講生（認可は正本参照） | F-01 | [qa-thread/create](../../resources/views/qa-thread/create.blade.php) |
| SC-46 | 質問編集 | 投稿者の操作UI | F-01 | [qa-thread/edit](../../resources/views/qa-thread/edit.blade.php) |
| SC-47 | 回答編集 | 投稿者の操作UI | F-01 | [qa-thread/reply-edit](../../resources/views/qa-thread/reply-edit.blade.php) |
| SC-48 | 個人目標編集 | 受講生本人 | F-05 | [enrollment-goal/edit](../../resources/views/enrollment-goal/edit.blade.php) |
| SC-49 | コーチメモ編集 | コーチ・管理者 | F-07 | [enrollment-note/edit](../../resources/views/enrollment-note/edit.blade.php) |
| SC-50 | 通知一覧 | 受講生・コーチ | F-04・09 | [notifications/index](../../resources/views/notifications/index.blade.php) |
| SC-51 | 通知詳細 | 受信者 | F-04・08 | [notifications/show](../../resources/views/notifications/show.blade.php) |
| SC-52 | プロフィール設定 | 受講生・コーチ・管理者 | F-06・25 | [settings/profile](../../resources/views/settings/profile.blade.php) |
| SC-53 | 面談設定 | コーチ | 既存・F-06対象外 | [settings/availability](../../resources/views/settings/availability.blade.php) |
| SC-54 | ユーザー管理一覧 | 管理者 | F-13 | [user/management/index](../../resources/views/user/management/index.blade.php) |
| SC-55 | ユーザー管理詳細 | 管理者 | 既存 | [user/management/show](../../resources/views/user/management/show.blade.php) |
| SC-56 | 資格マスタ一覧 | 管理者・コーチ | F-20 | [certification/management/index](../../resources/views/certification/management/index.blade.php) |
| SC-57 | 資格マスタ詳細 | 管理者・コーチ | F-10の入口 | [certification/management/show](../../resources/views/certification/management/show.blade.php) |
| SC-58 | 資格マスタ作成 | 管理者 | 既存 | [certification/management/create](../../resources/views/certification/management/create.blade.php) |
| SC-59 | 資格マスタ編集 | 管理者 | 既存 | [certification/management/edit](../../resources/views/certification/management/edit.blade.php) |
| SC-60 | 資格分類マスタ | 管理者 | F-16 | [certification-category/management/index](../../resources/views/certification-category/management/index.blade.php) |
| SC-61 | 教材階層一覧 | 管理者・担当コーチ | F-10・11 | [part/management/index](../../resources/views/part/management/index.blade.php) |
| SC-62 | Part管理詳細 | 管理者・担当コーチ | F-10・11 | [part/management/show](../../resources/views/part/management/show.blade.php) |
| SC-63 | Chapter管理詳細 | 管理者・担当コーチ | F-10・11 | [chapter/management/show](../../resources/views/chapter/management/show.blade.php) |
| SC-64 | Section管理詳細 | 管理者・担当コーチ | F-10 | [section/management/show](../../resources/views/section/management/show.blade.php) |
| SC-65 | 出題分野マスタ | 管理者・担当コーチ | F-10 | [question-category/management/index](../../resources/views/question-category/management/index.blade.php) |
| SC-66 | 演習問題管理一覧 | 管理者・担当コーチ | F-10 | [section-question/management/index](../../resources/views/section-question/management/index.blade.php) |
| SC-67 | 演習問題作成 | 管理者・担当コーチ文脈 | 既存 | [section-question/management/create](../../resources/views/section-question/management/create.blade.php) |
| SC-68 | 演習問題管理詳細・編集 | 管理者・担当コーチ文脈 | 既存 | [section-question/management/show](../../resources/views/section-question/management/show.blade.php) |
| SC-69 | 模試マスタ一覧 | 管理者・コーチ文脈 | 既存 | [mock-exam/management/index](../../resources/views/mock-exam/management/index.blade.php) |
| SC-70 | 模試マスタ詳細 | 管理者・コーチ文脈 | 既存 | [mock-exam/management/show](../../resources/views/mock-exam/management/show.blade.php) |
| SC-71 | 模試マスタ作成 | 管理者・コーチ文脈 | F-14 | [mock-exam/management/create](../../resources/views/mock-exam/management/create.blade.php) |
| SC-72 | 模試マスタ編集 | 管理者・コーチ文脈 | F-14 | [mock-exam/management/edit](../../resources/views/mock-exam/management/edit.blade.php) |
| SC-73 | 模試問題管理一覧 | 管理者・コーチ文脈 | 既存 | [mock-exam-question/management/index](../../resources/views/mock-exam-question/management/index.blade.php) |
| SC-74 | 模試問題管理詳細 | 管理者・コーチ文脈 | 既存 | [mock-exam-question/management/show](../../resources/views/mock-exam-question/management/show.blade.php) |
| SC-75 | 模試問題作成 | 管理者・コーチ文脈 | 既存 | [mock-exam-question/management/create](../../resources/views/mock-exam-question/management/create.blade.php) |
| SC-76 | 模試問題編集 | 管理者・コーチ文脈 | 既存 | [mock-exam-question/management/edit](../../resources/views/mock-exam-question/management/edit.blade.php) |
| SC-77 | 受験セッション管理一覧 | 管理者 | 既存 | [mock-exam-session/management/index](../../resources/views/mock-exam-session/management/index.blade.php) |
| SC-78 | 受験セッション管理詳細 | 管理者 | 既存 | [mock-exam-session/management/show](../../resources/views/mock-exam-session/management/show.blade.php) |
| SC-79 | プラン管理一覧 | 管理者 | F-03 | [plan/management/index](../../resources/views/plan/management/index.blade.php) |
| SC-80 | プラン管理詳細 | 管理者 | F-03 | [plan/management/show](../../resources/views/plan/management/show.blade.php) |
| SC-81 | プラン作成 | 管理者 | F-03 | [plan/management/create](../../resources/views/plan/management/create.blade.php) |
| SC-82 | プラン編集 | 管理者 | F-03 | [plan/management/edit](../../resources/views/plan/management/edit.blade.php) |
| SC-83 | 面談パック管理一覧 | 管理者 | F-02 | [meeting-pack/management/index](../../resources/views/meeting-pack/management/index.blade.php) |
| SC-84 | 面談パック管理詳細 | 管理者 | F-02 | [meeting-pack/management/show](../../resources/views/meeting-pack/management/show.blade.php) |
| SC-85 | 面談パック作成 | 管理者 | F-02 | [meeting-pack/management/create](../../resources/views/meeting-pack/management/create.blade.php) |
| SC-86 | 面談パック編集 | 管理者 | F-02 | [meeting-pack/management/edit](../../resources/views/meeting-pack/management/edit.blade.php) |
| SC-87 | お知らせ配信履歴 | 管理者 | F-08 | [announcement/management/index](../../resources/views/announcement/management/index.blade.php) |
| SC-88 | お知らせ新規配信 | 管理者 | F-08 | [announcement/management/create](../../resources/views/announcement/management/create.blade.php) |
| SC-89 | お知らせ配信詳細 | 管理者 | F-08 | [announcement/management/show](../../resources/views/announcement/management/show.blade.php) |
| SC-90 | AI相談 | 受講生 | Advance・今回詳細対象外 | [ai-chat/show](../../resources/views/ai-chat/show.blade.php) |
| SC-91 | 追加面談購入 | 受講生 | Advance・今回詳細対象外 | [meeting-quota/checkout-select](../../resources/views/meeting-quota/checkout-select.blade.php) |
| SC-92 | 追加面談支払い完了 | 受講生 | Advance・今回詳細対象外 | [meeting-quota/success](../../resources/views/meeting-quota/success.blade.php) |
| SC-93 | アクセス権限なし | エラー対象者 | F-18・25等 | [errors/403](../../resources/views/errors/403.blade.php) |
| SC-94 | ページなし | エラー対象者 | F-12等 | [errors/404](../../resources/views/errors/404.blade.php) |
| SC-95 | セッション切れ | エラー対象者 | 共通 | [errors/419](../../resources/views/errors/419.blade.php) |
| SC-96 | 入力エラー | エラー対象者 | F-22の状態コードとの画面対応は要確認 | [errors/422](../../resources/views/errors/422.blade.php) |
| SC-97 | 一時的なエラー | エラー対象者 | 共通 | [errors/500](../../resources/views/errors/500.blade.php) |
| SC-98 | メンテナンス | 利用者 | 共通 | [errors/maintenance](../../resources/views/errors/maintenance.blade.php) |

### 同一画面に含める部品と一覧の境界

| 親画面 | 別IDを付けないBlade・表示 |
|---|---|
| SC-12 | `enrollment/_partials/student-index`・`staff-index`。ロールによる一覧切替 |
| SC-13 | `enrollment-goal/_form`・`enrollment-note/_list`。個人目標の追加・一覧とコーチメモの追加・一覧 |
| SC-30 | `mock-exam/empty-state`。模試の空状態 |
| SC-39 | `meeting/empty-state`。受講資格がない場合の予約入口 |
| SC-40 | `meeting/_modals/cancel-confirm`・`meeting/coach/_memo_form` |
| SC-42 | `chat-room/empty-state`・`coach-empty-state`、各チャット部品 |
| SC-43・44 | 同じ一覧・詳細Bladeを管理者モデレーションでも使用 |
| SC-50 | `notifications/_partials/notification-row`。通知ポップオーバーは共通ヘッダの部品で、JSフロント通知表示はAdvance対象外 |
| SC-52 | プロフィール・パスワードの2タブ、アバター送信・削除フォーム |
| SC-54・55 | 招待・退会・延長・面談付与等のモーダル。今回はモーダル全項目を定義しない |
| SC-60・65 | 分類・出題分野の登録／編集／削除モーダル |
| SC-90 | `ai-chat/empty-state`。Advanceの空状態 |
| SC-93〜98 | `errors/_layout` を共通表示に使用 |

`components/`・`layouts/` は共通部品、`emails/invitation` はメール、`certificates/pdf` はPDF、`_dev/components` は開発用見本としてWeb画面一覧の対象外。サイドバーにある `admin.stats.index`・`admin.chat-rooms.index` 等の参照だけでは専用ページを特定できないため、独立画面を想像で採番しない。これらの対応先は確認待ち。

## Basicの画面対応


画面パスは実在を確認した参照先。ルート参照・入力属性は観測事実であり、HTTPエンドポイントの実装済み宣言ではない。機能目的と資料の担当は[機能一覧](features.md#basic機能一覧)を参照する。

| F | 主な画面・部品 | 対応上の注意 |
|---|---|---|
| F-01 | [qa-thread/index.blade.php](<../../resources/views/qa-thread/index.blade.php>)、[qa-thread/show.blade.php](<../../resources/views/qa-thread/show.blade.php>)、[qa-thread/create.blade.php](<../../resources/views/qa-thread/create.blade.php>)、[qa-thread/reply-edit.blade.php](<../../resources/views/qa-thread/reply-edit.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-02 | [meeting-pack/management/index.blade.php](<../../resources/views/meeting-pack/management/index.blade.php>)、[meeting-pack/management/show.blade.php](<../../resources/views/meeting-pack/management/show.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-03 | [plan/management/index.blade.php](<../../resources/views/plan/management/index.blade.php>)、[plan/management/show.blade.php](<../../resources/views/plan/management/show.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-04 | [notifications/index.blade.php](<../../resources/views/notifications/index.blade.php>)、[notifications/_partials/notification-row.blade.php](<../../resources/views/notifications/_partials/notification-row.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-05 | [enrollment/show.blade.php](<../../resources/views/enrollment/show.blade.php>)、[enrollment-goal/_form.blade.php](<../../resources/views/enrollment-goal/_form.blade.php>)、[enrollment-goal/edit.blade.php](<../../resources/views/enrollment-goal/edit.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-06 | [settings/profile.blade.php](<../../resources/views/settings/profile.blade.php>)、[settings/_partials/tab-profile.blade.php](<../../resources/views/settings/_partials/tab-profile.blade.php>)、[settings/_partials/tab-password.blade.php](<../../resources/views/settings/_partials/tab-password.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-07 | [enrollment/show.blade.php](<../../resources/views/enrollment/show.blade.php>)、[enrollment-note/_list.blade.php](<../../resources/views/enrollment-note/_list.blade.php>)、[enrollment-note/edit.blade.php](<../../resources/views/enrollment-note/edit.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-08 | [announcement/management/create.blade.php](<../../resources/views/announcement/management/create.blade.php>)、[announcement/management/show.blade.php](<../../resources/views/announcement/management/show.blade.php>)、[notifications/show.blade.php](<../../resources/views/notifications/show.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-09 | [notifications/index.blade.php](<../../resources/views/notifications/index.blade.php>) | 定期コマンドが入口。専用操作画面なし。通知一覧は結果の参照先 |
| F-10 | [part/management/index.blade.php](<../../resources/views/part/management/index.blade.php>)、[section/management/show.blade.php](<../../resources/views/section/management/show.blade.php>)、[section-question/management/index.blade.php](<../../resources/views/section-question/management/index.blade.php>)、[question-category/management/index.blade.php](<../../resources/views/question-category/management/index.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-11 | [part/management/index.blade.php](<../../resources/views/part/management/index.blade.php>)、[part/management/show.blade.php](<../../resources/views/part/management/show.blade.php>)、[chapter/management/show.blade.php](<../../resources/views/chapter/management/show.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-12 | [learning/parts/show.blade.php](<../../resources/views/learning/parts/show.blade.php>)、[learning/chapters/show.blade.php](<../../resources/views/learning/chapters/show.blade.php>)、[learning/sections/show.blade.php](<../../resources/views/learning/sections/show.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-13 | [user/management/index.blade.php](<../../resources/views/user/management/index.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-14 | [mock-exam/management/create.blade.php](<../../resources/views/mock-exam/management/create.blade.php>)、[mock-exam/management/edit.blade.php](<../../resources/views/mock-exam/management/edit.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-15 | [auth/onboarding.blade.php](<../../resources/views/auth/onboarding.blade.php>)、[auth/invitation-invalid.blade.php](<../../resources/views/auth/invitation-invalid.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-16 | [certification-category/management/index.blade.php](<../../resources/views/certification-category/management/index.blade.php>)、[components/flash.blade.php](<../../resources/views/components/flash.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-17 | [enrollment/show.blade.php](<../../resources/views/enrollment/show.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-18 | [learning/parts/show.blade.php](<../../resources/views/learning/parts/show.blade.php>)、[learning/chapters/show.blade.php](<../../resources/views/learning/chapters/show.blade.php>)、[learning/sections/show.blade.php](<../../resources/views/learning/sections/show.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-19 | [meeting/show.blade.php](<../../resources/views/meeting/show.blade.php>)、[meeting/_modals/cancel-confirm.blade.php](<../../resources/views/meeting/_modals/cancel-confirm.blade.php>)、[meeting-quota/history.blade.php](<../../resources/views/meeting-quota/history.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-20 | [certification/management/index.blade.php](<../../resources/views/certification/management/index.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-21 | [auth/onboarding.blade.php](<../../resources/views/auth/onboarding.blade.php>)、[auth/login.blade.php](<../../resources/views/auth/login.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-22 | [auth/onboarding.blade.php](<../../resources/views/auth/onboarding.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-23 | [chat-room/_partials/rooms-pane.blade.php](<../../resources/views/chat-room/_partials/rooms-pane.blade.php>)、[layouts/_partials/sidebar-student.blade.php](<../../resources/views/layouts/_partials/sidebar-student.blade.php>)、[layouts/_partials/sidebar-coach.blade.php](<../../resources/views/layouts/_partials/sidebar-coach.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-24 | [enrollment/_partials/staff-index.blade.php](<../../resources/views/enrollment/_partials/staff-index.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-25 | [dashboard/graduated.blade.php](<../../resources/views/dashboard/graduated.blade.php>)、[enrollment/show.blade.php](<../../resources/views/enrollment/show.blade.php>)、[settings/profile.blade.php](<../../resources/views/settings/profile.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-26 | [dashboard/coach.blade.php](<../../resources/views/dashboard/coach.blade.php>)、[dashboard/_partials/coach/assigned-students-list.blade.php](<../../resources/views/dashboard/_partials/coach/assigned-students-list.blade.php>) | 資料の「インターフェース」と実装ルートを別途照合 |
| F-27 | [dashboard/graduated.blade.php](<../../resources/views/dashboard/graduated.blade.php>)、[enrollment/show.blade.php](<../../resources/views/enrollment/show.blade.php>)、[meeting/index.blade.php](<../../resources/views/meeting/index.blade.php>) | 定期処理が入口。列挙画面は更新結果の参照先 |

### SC番号との対応

| F | 対応SC | 設計上の着目点 |
|---|---|---|
| F-01 | SC-43〜47 | 一覧・質問／回答・モデレーション。Q-01・17の削除条件を適用 |
| F-02 | SC-83〜86 | マスタCRUD。Basicの購入履歴0件表示は許容。削除はQ-03で確定 |
| F-03 | SC-79〜82 | マスタCRUD・受講者参照。削除条件はQ-03で確定 |
| F-04 | SC-50・51 | 本人の通知一覧・既読化・全文表示 |
| F-05 | SC-13・48 | 個人目標の追加・編集・達成切替・削除 |
| F-06 | SC-52 | プロフィール・パスワード・アバター。SC-53は同機能の対象外 |
| F-07 | SC-13・49 | 内部メモの追加・編集・削除。受講生には表示しない |
| F-08 | SC-87〜89・51 | 管理者の配信と受信者の通知全文 |
| F-09 | SC-50、参照先SC-40 | 専用画面なし。定期通知の結果を閲覧 |
| F-10 | SC-57・61〜66 | 担当資格の教材管理へのアクセス |
| F-11 | SC-61〜63 | Part・Chapter・Section一覧の順序 |
| F-12 | SC-16〜18・94 | アーカイブ資格の教材詳細拒否 |
| F-13 | SC-54 | 退会フィルタ指定時の一覧 |
| F-14 | SC-71・72 | 合格点の入力範囲 |
| F-15 | SC-04・05 | 使用済み招待の再利用拒否。具体表示先は確認待ち |
| F-16 | SC-60 | 削除成功フラッシュ。固定文言は確認待ち |
| F-17 | SC-13 | 目標受験日更新後は同じ受講登録詳細へ戻る |
| F-18 | SC-16〜18・93 | 未受講資格の教材詳細拒否 |
| F-19 | SC-40・41 | キャンセル操作・1回分返却の参照 |
| F-20 | SC-56 | 状態フィルタと結果の一致 |
| F-21・22 | SC-04・01 | 初回登録後の再ログイン、確認用パスワード不一致拒否 |
| F-23 | SC-42と共通サイドバー | 本人発言を未読集計から除外 |
| F-24 | SC-12 | コーチの担当資格による一覧制限 |
| F-25 | SC-09・13・52・93 | 卒業後のプラン機能拒否。受講登録詳細・目標一覧閲覧は維持（Q-08） |
| F-26 | SC-07 | 担当受講生一覧の表示を変えず最適化 |
| F-27 | SC-09・13・37 | 専用画面なし。定期処理結果の参照 |

## 画面遷移図

実線はBladeのリンク・パンくず、破線はフォーム送信または機能一覧で定義された業務結果。丸い「操作」ノードは画面ではない。送信先のルート名はBladeの参照値であり、実在するHTTPエンドポイントの保証ではない。成功後のリダイレクト先を資料から確認できない操作は、操作ノードで止める。モーダル・タブは同一画面内操作として表す。

### 共通ナビゲーション

根拠：[受講生サイドバー](../../resources/views/layouts/_partials/sidebar-student.blade.php)・[コーチサイドバー](../../resources/views/layouts/_partials/sidebar-coach.blade.php)・[管理者サイドバー](../../resources/views/layouts/_partials/sidebar-admin.blade.php)・[共通ヘッダ](../../resources/views/layouts/_partials/topbar.blade.php)。メニューは各ロールの画面で利用する共通部品。管理者の通知メニューはBlade観測であり、F-04の管理者向け通知追加を意味しない。

```mermaid
flowchart LR
    SM[受講生メニュー] --> S06[SC-06 ダッシュボード]
    SM --> S10[SC-10 資格カタログ]
    SM --> S12[SC-12 受講登録一覧]
    SM --> S14[SC-14 教材・演習入口]
    SM --> MF[模試入口ルート]
    SM --> S42[SC-42 チャット]
    SM --> S43[SC-43 質問掲示板]
    SM --> S90[SC-90 AI相談・Advance]
    SM --> RF[面談予約入口ルート]
    CM[コーチメニュー] --> S07[SC-07 ダッシュボード]
    CM --> S12
    CM --> S56[SC-56 資格マスタ]
    CM --> S69[SC-69 模試マスタ]
    CM --> S42
    CM --> S43
    CM --> S38[SC-38 担当面談]
    CM --> S53[SC-53 面談設定]
    AM[管理者メニュー] --> S08[SC-08 ダッシュボード]
    AM --> S54[SC-54 ユーザー管理]
    AM --> S12
    AM --> S79[SC-79 プラン管理]
    AM --> S83[SC-83 面談パック管理]
    AM --> S56
    AM --> S69
    AM --> S77[SC-77 受験セッション]
    AM --> S87[SC-87 お知らせ]
    AM --> S43
    AM --> UN[chat監査・運用統計のBlade対応は要確認]
    COMMON[共通メニュー] --> S50[SC-50 通知一覧]
    COMMON --> S52[SC-52 プロフィール設定]
    COMMON -.-> OUT([ログアウト操作・完了後の行き先は要確認])
```

模試・面談の入口ルートには受講資格なしの表示が別Bladeとして存在する。SC-30・39への振り分け条件や実際のリダイレクトは今回確認していない。卒業済みのSC-09と各機能の利用可否はF-25の範囲とQ-08で扱い、受講中と同じ操作可とはしない。

### 認証・招待

根拠：SC-01〜05のBlade。招待受領の成功後遷移先は未定義。F-21は再ログイン可能になることを要求するが、登録直後の遷移先を指定するものではない。

```mermaid
flowchart LR
    S01[SC-01 ログイン] --> S02[SC-02 再設定依頼]
    S02 --> S01
    RESET[再設定リンク] --> S03[SC-03 再設定]
    S03 -.-> RP([パスワード再設定送信])
    S01 -.-> LOGIN([ログイン送信・遷移先は要確認])
    S02 -.-> MAIL([再設定メール依頼])
    INV[招待リンク] -.-> CHECK([招待判定・具体的な振り分けは要確認])
    CHECK -.-> S04[SC-04 アカウント作成]
    CHECK -.-> S05[SC-05 無効案内]
    S04 -.-> ONBOARD([アカウント作成送信・成功後は要確認])
    S05 --> S01
```

### 受講・教材・演習

根拠：SC-10〜29の各Blade、SC-12の[受講生一覧部品](../../resources/views/enrollment/_partials/student-index.blade.php)・[スタッフ一覧部品](../../resources/views/enrollment/_partials/staff-index.blade.php)、SC-15の[教材タブ](../../resources/views/learning/enrollments/_partials/contents-tab.blade.php)・[演習タブ](../../resources/views/learning/enrollments/_partials/quizzes-tab.blade.php)。解答送信後の行き先は未確認なのでリンクと区別する。

```mermaid
flowchart LR
    S10[SC-10 カタログ] --> S11[SC-11 資格詳細]
    S11 -.-> REG([受講登録送信])
    S12[SC-12 受講登録一覧] --> S13[SC-13 受講登録詳細]
    S13 --> S15[SC-15 受講資格の教材・演習]
    S14[SC-14 教材・演習入口] --> S15
    S15 --> S16[SC-16 Part]
    S16 --> S17[SC-17 Chapter]
    S17 --> S18[SC-18 Section]
    S15 --> S19[SC-19 学習時間目標]
    S20[SC-20 教材検索] --> S18
    S18 --> S21[SC-21 問題一覧]
    S21 --> S22[SC-22 問題解答]
    S22 -.-> ANSWER([解答送信])
    S23[SC-23 解答結果] --> S22
    S23 --> S21
    S15 --> S24[SC-24 苦手分野一覧]
    S24 --> S25[SC-25 ドリル問題一覧]
    S25 --> S26[SC-26 ドリル解答]
    S26 -.-> DRILL([ドリル解答送信])
    S27[SC-27 ドリル結果] --> S26
    S27 --> S25
    S15 --> S28[SC-28 解答履歴]
    S15 --> S29[SC-29 問題別サマリ]
    S29 --> S14
    S13 --> S48[SC-48 目標編集]
    S48 -->|キャンセル| S13
    S13 --> S49[SC-49 メモ編集]
    S49 -->|キャンセル| S13
    S13 -.-> DATE([目標受験日の更新])
    DATE -.->|F-17の要求| S13
```

SC-16〜18へのアクセス拒否はF-12（404）・F-18（403）の要求。画面リンクがあることだけで閲覧可能とはしない。目標・メモの保存／達成切替／削除は各フォームへ送信し、完了後の戻り先は確認待ち。

### 質問掲示板・通知・設定・チャット

根拠：SC-43〜52のBladeと回答・通知行の部品。通知の既読化後の遷移先は本文データとサーバー処理に依存し、Bladeだけでは確定できない。

```mermaid
flowchart LR
    S43[SC-43 質問一覧] --> S44[SC-44 質問詳細]
    S43 --> S45[SC-45 質問投稿]
    S45 -->|キャンセル| S43
    S44 --> S46[SC-46 質問編集]
    S46 -->|キャンセル| S44
    S44 --> S47[SC-47 回答編集]
    S47 -->|キャンセル| S44
    S44 -.-> QA([回答・解決切替・削除の各送信])
    S45 -.-> POST([質問投稿送信])
    S46 -.-> PATCH([質問更新送信])
    S47 -.-> REPLY([回答更新送信])
    S50[SC-50 通知一覧] -.-> READ([通知行の既読化送信])
    S50 -.-> ALL([全件既読送信])
    READ -.-> DEST([通知詳細または関連業務画面・振り分けは要確認])
    S51[SC-51 通知詳細] --> S50
    S52[SC-52 設定] -->|tab=profile または password| S52
    S52 -.-> SET([プロフィール・パスワード・アバター各送信])
    S42[SC-42 チャット] -.-> CHAT([メッセージ送信・既読管理])
```

### 面談・模試

根拠：SC-30〜41・91・92のBlade。受験セッションの状態別画面（待機・受験・結果・キャンセル済み）は別SCとするが、どの状態で表示するかの処理は今回の根拠に含めない。支払いUIはAdvanceとして所在のみを記録する。

```mermaid
flowchart LR
    S30[SC-30 模試一覧] --> S31[SC-31 模試詳細]
    S30 --> S36[SC-36 受験履歴]
    S31 -.-> START([受験セッション作成送信])
    S32[SC-32 待機] -.-> RUN([開始・キャンセル送信])
    S33[SC-33 受験] -.-> SUBMIT([解答保存・提出送信])
    S34[SC-34 結果] --> S36
    S34 --> S24[SC-24 苦手分野ドリル]
    S35[SC-35 キャンセル済み] --> S36
    S35 --> S31
    S36 -.-> SESSION([セッション詳細ルート・状態別表示は要確認])
    S37[SC-37 面談履歴] --> S40[SC-40 面談詳細]
    S38[SC-38 担当面談] --> S40
    S37 --> RF[面談予約入口]
    S39[SC-39 面談予約] -.-> BOOK([予約送信])
    S40 -.-> CANCEL([キャンセル確認モーダルから送信])
    S40 -->|パンくず・ロール別| S37
    S40 -->|パンくず・ロール別| S38
    S41[SC-41 面談回数履歴] --> S91[SC-91 購入・Advance]
    S39 --> S91
    S91 -.-> PAY([チェックアウト送信・Advance])
    S92[SC-92 支払い完了・Advance] --> S41
```

### マスタ管理・お知らせ

根拠：SC-54〜89の各Blade。作成・編集からの実線の戻りはキャンセルリンクまたはパンくずであり、保存成功後の遷移ではない。

```mermaid
flowchart LR
    S54[SC-54 ユーザー一覧] --> S55[SC-55 ユーザー詳細]
    S56[SC-56 資格一覧] --> S57[SC-57 資格詳細]
    S56 --> S58[SC-58 資格作成]
    S57 --> S59[SC-59 資格編集]
    S56 --> S60[SC-60 資格分類]
    S57 --> S61[SC-61 教材階層]
    S61 --> S62[SC-62 Part管理]
    S62 --> S63[SC-63 Chapter管理]
    S63 --> S64[SC-64 Section管理]
    S57 --> S65[SC-65 出題分野]
    S64 --> S66[SC-66 演習問題一覧]
    S66 --> S67[SC-67 演習問題作成]
    S66 --> S68[SC-68 演習問題詳細・編集]
    S66 --> S65
    S69[SC-69 模試一覧] --> S70[SC-70 模試詳細]
    S69 --> S71[SC-71 模試作成]
    S70 --> S72[SC-72 模試編集]
    S70 --> S73[SC-73 模試問題一覧]
    S73 --> S74[SC-74 模試問題詳細]
    S73 --> S75[SC-75 模試問題作成]
    S74 --> S76[SC-76 模試問題編集]
    S77[SC-77 セッション一覧] --> S78[SC-78 セッション詳細]
    S79[SC-79 プラン一覧] --> S80[SC-80 プラン詳細]
    S79 --> S81[SC-81 プラン作成]
    S80 --> S82[SC-82 プラン編集]
    S81 --> S79
    S82 --> S80
    S80 --> S55
    S83[SC-83 パック一覧] --> S84[SC-84 パック詳細]
    S83 --> S85[SC-85 パック作成]
    S84 --> S86[SC-86 パック編集]
    S85 --> S83
    S86 --> S84
    S84 --> S55
    S87[SC-87 配信履歴] --> S88[SC-88 新規配信]
    S87 --> S89[SC-89 配信詳細]
    S88 -->|キャンセル| S87
    S89 --> S87
    S89 --> S88
    S88 -.-> SEND([配信送信・完了後の遷移先は要確認])
```

資格・教材・模試・プラン・面談パックの保存／公開状態変更／削除、ユーザー操作、分類モーダルの操作はフォーム送信であり、送信成功後の画面は未確定。全送信を「一覧へ戻る」等の同じ挙動にはしない。

### エラー画面

根拠：[機能一覧](features.md#basic機能一覧)のF-12・18・22・25とSC-93〜98のBlade。403・404・422は要求される状態コードと、用意されている画面を区別する。

```mermaid
flowchart LR
    DENY([未受講教材アクセス等・403]) -.-> S93[SC-93 権限なし画面候補]
    MISSING([アーカイブ教材アクセス等・404]) -.-> S94[SC-94 ページなし画面候補]
    EXPIRED([セッション切れ・419]) -.-> S95[SC-95 セッション切れ]
    INVALID([入力エラー・422]) -.-> S96[SC-96 入力エラー画面候補]
    FAILURE([サーバーエラー・500]) -.-> S97[SC-97 一時的エラー]
    MAINTENANCE([保守中・503]) -.-> S98[SC-98 メンテナンス]
```

入力エラー時にフォームへ戻すかSC-96を表示するか、403の個別メッセージを何にするかは確認待ち。F-22の「422で拒否」から専用エラー画面への遷移を決めない。

## 画面項目定義

### 詳細化する範囲と選定理由

29画面（SC-04・13・40・43〜52・54・56・60・71・72・79〜89）を詳細化する。SC-13・40・54・56・60・71・72は今回のBasicに関係する領域を中心に記載し、既存の全モーダル・編集項目までを網羅した定義ではない。

| 選定対象 | 選んだ理由 |
|---|---|
| SC-43〜47、79〜89、50〜52 | Basicの機能追加で、一覧・入力・詳細・操作の契約を明確にする必要がある |
| SC-13・48・49 | 1画面内に目標・メモ・試験日の異なる入力と権限が同居するため、表示と送信を分けて記録する |
| SC-04 | 招待の再利用・利用状態・確認用パスワードの3つのBugが関係する |
| SC-54・56 | 一覧の状態フィルタと結果の一致がBasicの修正対象 |
| SC-60 | 削除成功メッセージの表示場所を特定する必要がある |
| SC-71・72 | 合格点に確定した範囲要求があり、入力境界を記録する必要がある |
| SC-40 | キャンセル確認と面談回数返却の利用者への案内を確認するため |

教材閲覧・演習・受験・ダッシュボード等は一覧・遷移までとする。Basicの変更が認可・並び順・集計・状態処理に限られる箇所では、画面項目を全面的に再定義しない。Advance専用UIの詳細は対象外。

入力条件は[Web入力の観測値](#web入力の観測値)を正本とし、項目表ではV番号で参照する。「表示」は入力欄を持たない項目、「入力」は利用者の送信値。共通のパンくず・ページ見出し・操作ボタンも必要な範囲で記載する。

### SC-04 アカウント作成

根拠：[onboarding](../../resources/views/auth/onboarding.blade.php)。表示メール・ロールは招待情報。コーチのURL欄だけ条件表示。送信先はBladeに渡された `$postUrl` で、固定ルート名は推定しない。

| 区分 | 項目・入力名 | 表示・初期値・操作 | 入力条件 |
|---|---|---|---|
| 表示 | メールアドレス・ロール・有効期限 | 招待情報。期限は `YYYY/MM/DD HH:mm` | — |
| 入力 | お名前 `name` | `old('name')`、自動フォーカス | [V-32](#v-32) |
| 入力 | 自己紹介 `bio` | 複数行、任意の案内 | [V-33](#v-33) |
| 入力 | ミーティング URL `meeting_url` | 招待ロールがコーチのときのみ表示 | [V-34](#v-34) |
| 入力 | パスワード `password` | 初期値を再表示しない | [V-35](#v-35) |
| 入力 | パスワード（確認） `password_confirmation` | 初期値を再表示しない | [V-36](#v-36) |
| 操作 | アカウントを作成して開始する | POST `$postUrl`。成功後の遷移先は要確認 | F-15・21・22 |

### SC-43〜47 質問掲示板

2026-12-30、ユーザー依頼「仮採用して実装」により、一覧は1ページ20件、created_at降順・同値はid降順を仮採用する。既定の新着順は元チケットの確定要求。質問作成・更新・解決切替・回答操作後は質問詳細、質問削除後は一覧へ戻す。管理者は管理画面内で遷移する。入力エラーとなる一覧フィルタは日本語のフラッシュエラー付きで条件なし一覧へ戻し、不正入力を表示欄へ戻さない。入力の妥当性と検索結果の区別は[V-04](#v-04)の最新PM回答を優先する。ページ件数・遷移等はPM確認済みとは扱わない。

根拠：各SCのBladeと[フィルタ](../../resources/views/qa-thread/_filter.blade.php)・[質問カード](../../resources/views/qa-thread/_thread-card.blade.php)・[回答表示](../../resources/views/qa-thread/_reply.blade.php)・[回答フォーム](../../resources/views/qa-thread/_reply-form.blade.php)。SC-43・44は管理者文脈でも共用する。

| 画面・区分 | 項目・入力名 | 表示・初期値・操作 | 入力条件 |
|---|---|---|---|
| SC-43 入力 | 資格 `certification_id` | 資格チップ。「すべての資格」あり | [V-01](#v-01) |
| SC-43 入力 | 解決状態 `status` | すべて／未解決／解決済。空文字／`unresolved`／`resolved` | [V-04](#v-04) |
| SC-43 入力 | 本文検索 `keyword` | GETで一覧へ送信。現在の条件を表示 | [V-04](#v-04) |
| SC-43 表示 | 件数・質問カード・ページ操作 | 作成日時の新しい順・ページネーションあり（S-B-01「要件」）。タイトル、本文抜粋、資格、回答数、投稿者、日時、状態、最近の回答情報。カードからSC-44。ページ件数・同日時の順序は本節冒頭の仮採用条件を適用 | — |
| SC-43 操作 | 質問を投稿 | `$canPost` が真のときSC-45へのリンク | — |
| SC-44 表示 | 資格・タイトル・本文・投稿者・日時・状態 | 本文はエスケープして改行保持。解決日時があれば表示 | — |
| SC-44 表示 | 回答一覧 | 本文、投稿者、コーチ／本人バッジ、投稿日時・編集済み表示 | — |
| SC-44 入力 | 回答を投稿 `body` | `QaReply` のcreate許可時のみフォーム。管理者には閲覧・削除のみの案内 | [V-03](#v-03) |
| SC-44 操作 | 編集・削除・解決／未解決へ戻す | 各 `can` 判定で表示。質問・回答削除は確認ダイアログ。本人は回答0件のみ削除、管理者は配下回答も削除。認可正本参照 | Q-01 |
| SC-45 入力 | 資格 `certification_id` | 公開中の資格から選択。「受講していない資格でも質問できます。」というヒント | [V-01](#v-01) |
| SC-45・46 入力 | タイトル `title` | 新規はold値、編集はold値優先で既存値 | [V-02](#v-02) |
| SC-45・46 入力 | 本文 `body` | 複数行。編集は既存値を表示 | [V-03](#v-03) |
| SC-46 表示 | 資格 | バッジ表示のみ。変更入力なし | — |
| SC-47 入力 | 回答本文 `body` | old値優先で既存回答 | [V-03](#v-03) |
| SC-45〜47 操作 | 投稿／更新・キャンセル | 送信は下表。キャンセルはSC-45のみSC-43、SC-46・47はSC-44 | — |

| 操作 | Bladeの送信先参照 |
|---|---|
| 質問新規投稿 | POST `qa-board.store` |
| 質問更新 | PATCH `qa-board.update` |
| 回答投稿・更新 | POST `qa-board.replies.store` ／ PATCH `qa-board.replies.update` |
| 解決・未解決へ戻す | POST `qa-board.resolve` ／ POST `qa-board.unresolve` |
| 質問削除 | DELETE `qa-board.destroy` ／管理者文脈は `admin.qa-board.destroy` |
| 回答削除 | DELETE `qa-board.replies.destroy` ／管理者文脈は `admin.qa-board.replies.destroy` |

質問新規投稿の権限は[認可の正本](permissions-api.md#認可マトリクス)を参照する。SC-45の旧「受講生・コーチ」表記はS-B-01と一致しないため訂正した。

管理者による内容編集・解決代行、添付、ベスト回答等は[機能境界](features.md#f-01-の境界)の対象外。Policyの実装済みを意味しない。削除の回答件数条件はQ-01・17と[認可正本](permissions-api.md#認可マトリクス)に従う。

### SC-13・48 個人目標、SC-13・49 コーチメモ、目標受験日

根拠：[受講登録詳細](../../resources/views/enrollment/show.blade.php)・[目標部品](../../resources/views/enrollment-goal/_form.blade.php)・[目標編集](../../resources/views/enrollment-goal/edit.blade.php)・[メモ部品](../../resources/views/enrollment-note/_list.blade.php)・[メモ編集](../../resources/views/enrollment-note/edit.blade.php)。SC-13の個人目標は `Route::has('enrollments.goals.store')` の条件付きで配置される。

| 画面・区分 | 項目・入力名 | 表示・初期値・操作 | 入力条件 |
|---|---|---|---|
| SC-13 表示 | 資格・受講状態・現在ターム・登録日 | スタッフには受講生名・メール、進捗があれば完了数も表示 | — |
| SC-13 入力 | 目標受験日 `exam_date` | `updateExamDate`許可時。old値優先、初期表示は `Y-m-d` | [V-37](#v-37) |
| SC-13 入力 | 学習中止の理由 `reason` | 管理者かつLearning、未削除のとき。任意表示 | [V-38](#v-38) |
| SC-13・48 入力 | 目標 `title` | SC-13はcreate許可時、SC-48は編集値 | [V-05](#v-05) |
| SC-13・48 入力 | 目標期日 `target_date` | 日付入力、編集は `Y-m-d` | [V-06](#v-06) |
| SC-13・48 入力 | 詳細(任意) `description` | 複数行入力 | [V-07](#v-07) |
| SC-13 表示 | 目標一覧 | タイトル・詳細・期日・達成日。達成済みは取消線とアイコン | — |
| SC-13 操作 | 追加／達成／未達成／編集／削除 | 各 `can` 判定で表示。削除は確認ダイアログ、編集はSC-48 | Q-08 |
| SC-13 表示 | コーチメモ | `viewAny`許可時のみカード表示。本文・作成者・日時。受講生向け動線なし | F-07 |
| SC-13・49 入力 | 新規メモ／メモ本文 `body` | 追加はcreate許可時。編集は既存本文 | [V-08](#v-08) |
| SC-13 操作 | メモの追加／編集／削除 | 編集はSC-49。各許可で表示、削除は確認ダイアログ | — |
| SC-48・49 操作 | 保存・キャンセル | PATCH更新。キャンセルは対象SC-13 | — |

| 操作 | Bladeの送信先参照 |
|---|---|
| 目標受験日 | PATCH `enrollments.updateExamDate` ／管理者は `admin.enrollments.updateExamDate`。F-17の要求はSC-13へ戻ること |
| 学習中止 | POST `admin.enrollments.fail` |
| 目標追加・更新・削除 | POST `enrollments.goals.store` ／ PATCH `enrollment-goals.update` ／ DELETE `enrollment-goals.destroy` |
| 目標達成・解除 | POST／DELETE `enrollment-goals.markAchieved`・`unmarkAchieved` |
| メモ追加・更新・削除 | POST `enrollments.notes.store` ／ PATCH `enrollment-notes.update` ／ DELETE `enrollment-notes.destroy` |

目標・メモは[機能一覧](features.md#basic機能一覧)の対象者を維持する。Q-08により卒業後も受講登録詳細・目標一覧の閲覧可、目標操作不可。Q-09により受講解除後は目標削除・メモ保持かつ通常一覧から除外。サーバー側の許可条件をBladeの `can` から推定しない。

### SC-52 プロフィール設定

根拠：[画面](../../resources/views/settings/profile.blade.php)・[プロフィールタブ](../../resources/views/settings/_partials/tab-profile.blade.php)・[パスワードタブ](../../resources/views/settings/_partials/tab-password.blade.php)。`tab=profile`／`password`、初期はprofile、不正なtab値はprofile表示。メールとロールの変更は管理者へ依頼する案内。

| 区分 | 項目・入力名 | 表示・初期値・操作 | 入力条件 |
|---|---|---|---|
| 表示 | ロール・ステータス | バッジ表示 | — |
| 入力 | 氏名 `name` | old値優先で本人の現在値 | [V-09](#v-09) |
| 表示 | メールアドレス `email` | readonly。変更できる契約にはしない | — |
| 入力 | 自己紹介 `bio` | old値優先、複数行 | [V-10](#v-10) |
| 入力 | 固定面談 URL `meeting_url` | コーチのみ表示。現在値を初期表示 | [V-11](#v-11) |
| 表示 | 現在のアイコン | 未設定時は氏名のイニシャルの案内 | — |
| 入力 | 新しい画像を選ぶ `avatar` | multipart/form-data。別フォーム | [V-12](#v-12) |
| 操作 | 画像削除 | 既存画像ありの場合のみ表示。確認ダイアログあり | — |
| 入力 | 現在のパスワード `current_password` | パスワードタブ。値を再表示しない | [V-13](#v-13) |
| 入力 | 新しいパスワード `password` | 同上 | [V-14](#v-14) |
| 入力 | 新しいパスワード(確認) `password_confirmation` | 同上 | [V-15](#v-15) |

送信先はプロフィールPATCH `settings.profile.update`、アバターPOST `settings.avatar.store`／DELETE `settings.avatar.destroy`、パスワードPUT `settings.password.update`。パスワードのエラーは `updatePassword` バッグを優先し、なければ既定バッグを参照する。パスワード不一致時の該当タブでの日本語エラーは[V-13・15](#v-13)の回答に従う。その他の失敗時のタブは要確認。面談設定・Calendar連携・通知設定はF-06の対象外。

### SC-79〜82 プラン管理、SC-83〜86 面談パック管理

根拠：各SCのBlade。同じ種類の一覧・詳細・新規・編集を対応づける。プラン価格は[機能境界](features.md#f-03-の境界)で保持しないと確定しており、価格欄を追加しない。

| 画面・区分 | 項目・入力名 | 表示・初期値・操作 | 入力条件 |
|---|---|---|---|
| SC-79・83 入力 | 検索 `keyword`・状態 `status` | 名前検索、状態指定、クリア。GETで各一覧へ送信 | [V-04](#v-04) |
| SC-79 表示 | プラン一覧 | 名前、状態、受講期間、初期面談回数、受講者数。詳細／新規へ | — |
| SC-83 表示 | パック一覧 | 名前、状態、面談回数、価格、購入件数。詳細／新規へ | Q-02 |
| SC-80 表示 | プラン基本情報・受講者 | 名前、状態、説明、受講期間、初期面談回数、受講者数。受講者名・メール・期限・面談回数、ユーザー詳細リンク | — |
| SC-84 表示 | パック基本情報・購入履歴 | 名前、状態、説明、面談回数、価格、購入件数。履歴があると購入者・金額・回数・状態・支払日 | Q-02 |
| SC-80・84 表示 | 管理情報 | 作成者・更新者・作成／更新日時。SC-84はStripe Price IDと並び順も表示 | — |
| SC-80・84 操作 | 編集・公開・アーカイブ・下書きへ戻す・削除 | 各 `can` と状態による表示。SC-84の削除は公開中以外、SC-80の削除は `can` の判定。削除前確認あり | Q-03 |
| SC-81・82 入力 | プラン名 `name`、説明 `description` | 新規はold値、編集はold値優先で既存値 | [V-16](#v-16)・[V-17](#v-17) |
| SC-81・82 入力 | 受講期間(日) `duration_days` | 新規の初期値30 | [V-18](#v-18) |
| SC-81・82 入力 | 初期付与面談回数 `default_meeting_quota` | 新規の初期値4 | [V-19](#v-19) |
| SC-81・82 入力 | 並び順 `sort_order` | 新規の初期値0 | [V-20](#v-20) |
| SC-85・86 入力 | SKU 名 `name`、説明 `description` | 新規はold値、編集はold値優先で既存値 | [V-16](#v-16)・[V-17](#v-17) |
| SC-85・86 入力 | 面談回数 `meeting_count` | 新規の初期値1 | [V-21](#v-21) |
| SC-85・86 入力 | 価格(円) `price` | 新規の初期値3000 | [V-22](#v-22) |
| SC-85・86 入力 | Stripe Price ID(任意) `stripe_price_id` | 任意。決済実行の追加とは区別 | [V-23](#v-23) |
| SC-85・86 入力 | 並び順 `sort_order` | 新規の初期値0 | [V-20](#v-20) |
| SC-81・82・85・86 操作 | 作成／保存・キャンセル | フォーム送信、作成のキャンセルは一覧、編集は詳細へ | — |

送信先：プランPOST `admin.plans.store`／PUT `admin.plans.update`、パックPOST `admin.meeting-packs.store`／PATCH `admin.meeting-packs.update`。状態変更はそれぞれPOSTの `publish`・`archive`・`unarchive`、削除はDELETE `destroy`。一覧の状態選択肢はBladeのEnum列挙で生成しており、受け付ける値のサーバー契約は確認待ち。

削除ダイアログはプランとパックで説明が異なる。文言の観測・認可条件・未確定範囲は[削除条件の正本](permissions-api.md#マスタ削除条件の照合)へ集約し、Q-03の確定条件をプラン／パック共通の条件へまとめない。

### SC-87〜89 お知らせ、SC-50・51 通知

根拠：各SCのBlade・[配信対象部品](../../resources/views/announcement/management/_partials/target-fields.blade.php)・[通知行](../../resources/views/notifications/_partials/notification-row.blade.php)。配信済みのお知らせの編集・取消・再配信は[機能境界](features.md#f-08-の境界)の対象外。

| 画面・区分 | 項目・入力名 | 表示・初期値・操作 | 入力条件 |
|---|---|---|---|
| SC-87 表示 | 配信履歴 | タイトル、対象種別と対象名、配信件数・日時、配信者。詳細リンク・ページ操作 | — |
| SC-87 操作 | + 新規配信 | SC-88へ | — |
| SC-88 入力 | タイトル `title` | old値、通常テキスト | [V-24](#v-24) |
| SC-88 入力 | 本文 `body` | old値、複数行、プレーンテキスト | [V-25](#v-25) |
| SC-88 入力 | 配信対象 `target_type` | 全受講生／資格指定／ユーザー指定。初期は全受講生、old値優先 | [V-26](#v-26) |
| SC-88 入力 | 対象資格 `target_certification_id` | 資格候補から選択。常時表示 | [V-26](#v-26) |
| SC-88 入力 | 対象受講生 `target_user_id` | 氏名とメールを候補に表示。常時表示 | [V-26](#v-26) |
| SC-88 操作 | この内容で配信する・キャンセル | POST `admin.announcements.store`。キャンセルはSC-87 | Q-05・07・13 |
| SC-89 表示 | 配信済み内容 | タイトル、対象種別・対象名、件数、日時、配信者、本文全文。本文は改行保持・エスケープ | — |
| SC-89 操作 | 一覧に戻る・新しいお知らせを作成 | SC-87／88へ。編集入力なし | — |
| SC-50 表示 | 未読件数・通知行・ページ操作 | タイトル、メッセージまたは抜粋、相対日時、種別アイコン。未読は太字とドット | — |
| SC-50 入力 | 全件／未読のみタブ | 表示値は `all`／`unread` | 未定義のタブ値の扱いは要確認 |
| SC-50 操作 | 全件既読にする | 未読件数が正のとき。POST `notifications.markAllAsRead` | — |
| SC-50 操作 | 通知行を押す | POST `notifications.markAsRead`。具体的な遷移先は要確認 | — |
| SC-51 表示 | 通知全文 | タイトル、種別、受信日時、本文。本文がなければmessageを参照、改行保持・エスケープ | — |
| SC-51 操作 | 通知一覧に戻る | SC-50へ。入力なし | — |

配信対象の両セレクトは選択タイプに応じて入力する案内であり、非該当欄とIDの検証は[V-26](#v-26)の回答に従う。通知の実際のタイトル・本文テンプレートは今回の根拠内に確定記録がなく、サンプルを作らない。

### SC-54・56 一覧フィルタ、SC-60 分類、SC-71・72 合格点

根拠：各SCのBladeと[分類フォーム](../../resources/views/certification-category/management/_modals/form.blade.php)。フィルタの選択肢はEnum・渡された候補から生成されるため、Bladeに書かれていない値やラベルを足さない。

| 画面・区分 | 項目・入力名 | 表示・初期値・操作 | 入力条件 |
|---|---|---|---|
| SC-54 入力 | キーワード `keyword`・ロール `role`・状態 `status` | 氏名・メール検索。「全ロール」「全ステータス」、絞り込み・クリア。GET `admin.users.index` | [V-39](#v-39) |
| SC-54 表示 | 一覧・件数 | 名前・メール・ロール・ステータス・プラン・最終ログイン。各行からSC-55。招待は別モーダル。退会者を含める条件はF-13の要求 | — |
| SC-56 入力 | キーワード `keyword`・状態 `status`・分類 `category_id`・難易度 `difficulty` | 資格名検索。各全件選択肢、絞り込み・クリア。GET `admin.certifications.index` | [V-40](#v-40) |
| SC-56 表示 | 一覧・件数 | 資格名・カテゴリ・難易度・状態・担当コーチ・修了証。各行からSC-57、create許可時はSC-58へ。指定状態と一致させる要求はF-20 | — |
| SC-60 表示 | 分類一覧・件数 | 分類名・スラッグ・表示順・資格数・編集／削除操作 | — |
| SC-60 入力 | 分類名 `name` | 新規／編集モーダル | [V-41](#v-41) |
| SC-60 入力 | スラッグ `slug` | 同上、URL用の識別子 | [V-42](#v-42) |
| SC-60 入力 | 表示順 `sort_order` | 数値入力。新規は0、編集は既存値、old値優先 | [V-43](#v-43) |
| SC-60 操作 | 作成・更新・削除 | POST `admin.certification-categories.store`／PUT `update`／DELETE `destroy`。削除確認あり | 成功文言は要確認 |
| SC-71 入力 | 資格 `certification_id` | 候補から選択。SC-72には変更入力なし | [V-27](#v-27) |
| SC-71・72 入力 | 模試名 `title`・説明 `description` | 新規はold値、編集は既存値 | [V-28](#v-28)・[V-29](#v-29) |
| SC-71・72 入力 | 並び順 `order` | 新規の初期値0 | [V-30](#v-30) |
| SC-71・72 入力 | 合格点 (%) `passing_score` | 新規の初期値60 | [V-31](#v-31) |
| SC-71・72 操作 | 作成・保存・キャンセル | POST `admin.mock-exams.store`／PUT `admin.mock-exams.update`。キャンセルは一覧／詳細 | — |

### SC-40 面談キャンセル

根拠：[面談詳細](../../resources/views/meeting/show.blade.php)・[キャンセル確認](../../resources/views/meeting/_modals/cancel-confirm.blade.php)。今回はキャンセルに関係する項目を定義する。面談メモ編集の全項目は対象外。

| 区分 | 項目 | 表示・操作 |
|---|---|---|
| 表示 | 資格・日時・時間・担当コーチ・状態・相談内容 | 予約日時と終了時刻、60分の表示。状態バッジ |
| 表示 | 面談URL | Reservedかつスナップショットありのときリンク。Reservedで未設定のときは案内 |
| 表示 | 面談情報 | 受講生・コーチ・資格・予約日時、キャンセル済みならキャンセル者・日時 |
| 操作 | 予約をキャンセル | `$canCancel` が真のとき確認モーダルを開く |
| 表示 | 確認モーダルの説明 | 「キャンセルすると面談回数が 1 回返却され、相手方に通知メールが届きます。」 |
| 操作 | 戻る／キャンセルを実行 | 戻るは閉じる。実行はPOST `meetings.cancel`。追加入力なし |

F-19は返却の要求、F-04は業務通知の担当。ボタンの表示だけでキャンセル可否・返却処理・通知成功を保証しない。
## Web入力の観測値

この節を入力チェックの一覧とする。上限・必須・型の根拠を「設計内で確定した要求」と「Bladeの属性・ヒント」に分ける。Q-10に従い既存必須条件・制約を維持する。画面だけで判断できない値はチケット・項目を指定して追加確認し、Bladeの値をサーバー側の確定契約へ自動昇格しない。属性がないことは「制限なし」「任意が確定」の意味ではない。

**Q-10により入力者に伝わる自然な日本語のエラーを作成できる。** 個別文言は実装時に具体化し、入力条件が未指定であることと文言の作成可否を分ける。固定のエラーページ見出しは[別表](#入力エラーの表示と文言)に記載する。

<a id="s-b-01-provisional-input"></a>
**Q-10の入力条件（2026-12-30回答確認）**：出典は[要件シート「Q-10 Validation確認」／対象チケットは各V行／V-01〜43「PM回答」](<../reference/CertifyLMS_sheet/Q-10 Validation確認.html>)。43件すべてに回答があり、下表の第4列へ反映した。第3列のBlade観測とは区別する。回答者氏名・回答日・版番号は未記載であり、確認日から推定しない。

S-B-01の入力条件は、従前のユーザー仮採用からV-01〜04のPM回答範囲へ更新した。旧アンカーは参照互換のため維持する。文字数をバイト数でなく文字数で判定することはPM回答。Laravelによる計測・Unicode正規化を追加しないこと・タブや改行だけの拒否・空白のみの検索を条件なしにする具体方式は従前のユーザー採用として区別し、他チケットへ自動転用しない。ページ件数・遷移・複合失敗応答までPM承認済みとはしない。

質問・回答のフォーム検証失敗時は、正常な文字列・NULL・送信済みの空欄や資格選択値をOld Inputへ保持する。title／body／certification_idへ配列等の不正型が送られた場合は、エラーを返し、再表示用の値だけを空欄にする。入力自体を文字列化して検証を通したり、編集前の保存値で空欄を埋めたりしない。Web経路のJSON入力エラーは標準の422応答を維持する。

列挙した入力条件の回答受領と、実装・自動テスト・UATの完了は別状態。HTTP複合失敗・保存失敗時の補償・通知文言の未指定部分を今回の回答で確定しない。

| ID | 対象・入力 | Bladeで確認した必須・型・範囲・形式 | サーバー側の契約・回答範囲 |
|---|---|---|---|
| <a id="v-01"></a>V-01 | SC-43・45 `certification_id` | 投稿はselect・required・公開中候補の案内。一覧は資格チップ・hidden | 投稿時必須：存在する公開中の資格／投稿権限は既存の仕様を維持／有効な候補がない場合は登録せず案内（Q-10／V-01回答） |
| <a id="v-02"></a>V-02 | SC-45・46 `title` | required、maxlength=200 | 必須、文字列、200文字以内／全角・半角の空白のみは不可／バイト数ではなく文字数で判定（Q-10／V-02回答） |
| <a id="v-03"></a>V-03 | SC-44〜47 `body` | required、maxlength=5000。質問／回答とも同じ属性 | 質問・回答ともに必須、文字列／5000文字以内／全角・半角の空白のみは不可（Q-10／V-03回答） |
| <a id="v-04"></a>V-04 | SC-43・79・83のフィルタ | keywordはmaxlength=100。SC-43のstatusは空文字／unresolved／resolved、マスタのstatusはEnum列挙 | 検索語：任意、文字列、100文字以内（空欄は条件なし）／不正な状態値・ID形式：入力エラー／存在しない有効形式の掲示板資格ID：該当なし／他画面は既存の検証を維持してください。（Q-10／V-04回答） |
| <a id="v-05"></a>V-05 | SC-13・48 `title` | required、maxlength=100 | 必須、文字列、100文字以内／空白のみは不可（Q-10／V-05回答） |
| <a id="v-06"></a>V-06 | SC-13・48 `target_date` | type=date、required指定なし | 任意、有効な日付形式／過去日も設定可能／未来日制約・追加の期限上限は不要／空欄で期日を解除可能（Q-10／V-06回答） |
| <a id="v-07"></a>V-07 | SC-13・48 `description` | 任意の案内、maxlength=1000 | 任意、文字列、1000文字以内／空欄可（Q-10／V-07回答） |
| <a id="v-08"></a>V-08 | SC-13・49 `body` | maxlength=2000。追加フォームはrequired指定なし、編集はrequired | 追加・編集ともに必須、文字列、2000文字以内／空白のみは不可／入力エラーは日本語で表示（Q-10／V-08回答） |
| <a id="v-09"></a>V-09 | SC-52 `name` | required、maxlength=50 | 必須、1〜50文字／空白のみは不可（Q-10／V-09回答） |
| <a id="v-10"></a>V-10 | SC-52 `bio` | maxlength=1000、required指定なし | 任意、文字列、1000文字以内／空欄でクリア可能（Q-10／V-10回答） |
| <a id="v-11"></a>V-11 | SC-52 `meeting_url` | コーチのみ、type=url、required・maxlength指定なし | 更新可能なユーザー：コーチのみ／任意、URL形式、500文字以内／通常のhttp/https面談URLを許容／空欄で解除可能／他ロールから送信されても更新しないでください。（Q-10／V-11回答） |
| <a id="v-12"></a>V-12 | SC-52 `avatar` | file、acceptはPNG/JPEG/WebP。ヒント「PNG / JPG / WebP、2MB 以内」 | 形式：PNG／JPEG／WebPの実画像／容量：2MB（2048KiB）以下／更新しない場合は選択不要、アップロード時は画像必須／既存要件どおり、成功時に旧画像を削除してください。（Q-10／V-12回答） |
| <a id="v-13"></a>V-13 | SC-52 `current_password` | type=password、required | 現在のパスワードは必須／現行の値との一致を確認／不一致時は変更せず、該当タブに日本語エラーを表示してください。（Q-10／V-13回答） |
| <a id="v-14"></a>V-14 | SC-52 `password` | type=password、required、ヒント「8 文字以上」 | 必須、8文字以上／既存の認証側制約を維持／文字種の追加制限・独自の上限・旧パスワードとの一致禁止は、今回の追加要件としません。（Q-10／V-14回答） |
| <a id="v-15"></a>V-15 | SC-52 `password_confirmation` | type=password、required | 新パスワードと確認用入力の一致が必須／不一致時は変更せず、日本語エラーを表示してください。（Q-10／V-15回答） |
| <a id="v-16"></a>V-16 | SC-81・82・85・86 `name` | required、maxlength=100 | 必須、100文字以内／名称の一意性は不要／空白のみは不可／前後の通常の空白処理は既存の共通処理に従ってください。（Q-10／V-16回答） |
| <a id="v-17"></a>V-17 | 同上 `description` | 任意、maxlength=2000 | 任意、文字列、2000文字以内（Q-10／V-17回答） |
| <a id="v-18"></a>V-18 | SC-81・82 `duration_days` | required、number、ヒントは1〜3650の整数 | 必須、整数／1〜3650（Q-10／V-18回答） |
| <a id="v-19"></a>V-19 | SC-81・82 `default_meeting_quota` | required、number、ヒントは0〜1000の整数 | 必須、整数／0〜1000（Q-10／V-19回答） |
| <a id="v-20"></a>V-20 | SC-81・82・85・86 `sort_order` | number、required指定なし。小さい順のヒント（プラン編集にはヒントなし） | 任意、0以上の整数／未入力時は0／同じ並び順の値を許容／負数は不可、上限は保存先の整数型の範囲内（Q-10／V-20回答） |
| <a id="v-21"></a>V-21 | SC-85・86 `meeting_count` | required、number、ヒントは1〜100の整数 | 必須、整数／1〜100（Q-10／V-21回答） |
| <a id="v-22"></a>V-22 | SC-85・86 `price` | required、number、ヒントは0〜1,000,000の整数 | 必須、整数／0〜1,000,000円（Q-10／V-22回答） |
| <a id="v-23"></a>V-23 | SC-85・86 `stripe_price_id` | 任意、長さ・パターン指定なし | 任意、文字列、255文字以内／Stripeへの実在確認や独自の形式制限は今回不要です。（Q-10／V-23回答） |
| <a id="v-24"></a>V-24 | SC-88 `title` | required、maxlength=200 | 必須、文字列、200文字以内（Q-10／V-24回答） |
| <a id="v-25"></a>V-25 | SC-88 `body` | required、maxlength=5000 | 必須、プレーンテキスト、5000文字以内（Q-10／V-25回答） |
| <a id="v-26"></a>V-26 | SC-88 配信対象3項目 | target_typeは3種のラジオ。資格指定なら資格、ユーザー指定なら受講生を選ぶ案内。両セレクトにrequired指定なし | 配信先：全受講生／資格指定／ユーザー指定の3種のみ／該当する選択欄のみ必須／非該当欄は空欄（値があれば入力エラー）／対象IDの存在・対象条件を確認／有効な指定で対象者が0件の場合は、0件の配信履歴を許容します。（Q-10／V-26回答） |
| <a id="v-27"></a>V-27 | SC-71 `certification_id` | select、required。SC-72には入力なし | 作成時：必須、既存の資格ID／選択可能な資格：既存画面・認可に従う／更新時：資格を変更しない（Q-10／V-27回答） |
| <a id="v-28"></a>V-28 | SC-71・72 `title` | required、maxlength指定なし | 必須、文字列、100文字以内／名称の一意性は不要（Q-10／V-28回答） |
| <a id="v-29"></a>V-29 | SC-71・72 `description` | maxlength=2000、required指定なし。作成画面は任意のヒント | 任意、文字列、2000文字以内（Q-10／V-29回答） |
| <a id="v-30"></a>V-30 | SC-71・72 `order` | number、required | 必須、整数、0〜65535／同じ並び順の値を許容（Q-10／V-30回答） |
| <a id="v-31"></a>V-31 | SC-71・72 `passing_score` | number、required。作成ヒントは1〜100の整数 | 必須、整数、1〜100。合否境界と既存計算・丸めの維持は[data](data.md#模試の合否境界)（Q-10／V-31回答） |
| <a id="v-32"></a>V-32 | SC-04 `name` | required、maxlength指定なし | 必須、文字列、50文字以内／空白のみは不可／既存のオンボーディング制約に従ってください。（Q-10／V-32回答） |
| <a id="v-33"></a>V-33 | SC-04 `bio` | 任意の案内、maxlength=1000 | 任意、文字列、1000文字以内（Q-10／V-33回答） |
| <a id="v-34"></a>V-34 | SC-04 `meeting_url` | 招待ロールがコーチのときのみ、url、required | コーチ招待時のみ必須／URL形式、500文字以内／通常のhttp/https面談URLを許容／受講生招待では不要（Q-10／V-34回答） |
| <a id="v-35"></a>V-35 | SC-04 `password` | password、required、ヒント「8 文字以上」 | 必須、8文字以上／既存の認証側制約を維持／文字種の追加制限や独自の上限は今回の追加要件としません。（Q-10／V-35回答） |
| <a id="v-36"></a>V-36 | SC-04 `password_confirmation` | password、required | 新パスワードと確認入力の一致が必須／不一致時は登録を拒否し、自然な日本語の入力エラーを表示してください。（Q-10／V-36回答） |
| <a id="v-37"></a>V-37 | SC-13 `exam_date` | date、required指定なし | 任意、日付形式／明日以降を指定可能（既存の未来日制約を維持）／空欄で解除可能／独自の期限上限は不要（Q-10／V-37回答） |
| <a id="v-38"></a>V-38 | SC-13 `reason` | 任意、maxlength=200 | 任意、文字列、200文字以内（Q-10／V-38回答） |
| <a id="v-39"></a>V-39 | SC-54 `keyword`・`role`・`status` | keywordはmaxlength=100。selectは空文字とEnum列挙 | 検索語：任意、文字列、100文字以内／ロール・状態：既存の定義済み値のみ／不正な値：入力エラー／退会フィルタ指定時のみ退会者を含めてください。（Q-10／V-39回答） |
| <a id="v-40"></a>V-40 | SC-56 `keyword`・`status`・`category_id`・`difficulty` | keywordはmaxlength=100。selectは空文字とEnum／候補列挙 | 検索語：任意、文字列、100文字以内／状態・難易度：既存の定義済み値のみ／分類：存在する有効IDのみ／不正な値：入力エラー（Q-10／V-40回答） |
| <a id="v-41"></a>V-41 | SC-60 `name` | required、maxlength=50 | 必須、文字列、50文字以内／名称の一意性は不要／空白のみは不可／空白処理は既存の共通処理に従ってください。（Q-10／V-41回答） |
| <a id="v-42"></a>V-42 | SC-60 `slug` | required、maxlength=60。ヒント「URL に使われる識別子。半角英数 + ハイフン」 | 必須、文字列、60文字以内、一意／画面案内にある半角英数字とハイフンを使用する方針で可／既存の制約を維持し、大文字・小文字の新規変換や追加規則は不要です。（Q-10／V-42回答） |
| <a id="v-43"></a>V-43 | SC-60 `sort_order` | number、初期値0、required指定なし | 任意、0以上の整数／新規未入力時は0／負数は不可、上限は保存先の整数型の範囲内／同じ値を許容（Q-10／V-43回答） |

各行のBlade根拠は[画面一覧](#画面一覧)の該当SCと[項目定義](#画面項目定義)に示す部品。データ型・NULL制約からWeb必須を逆算しない。上限の根拠がない項目へ255文字等の慣例値を追加しない。

## 入力エラーの表示と文言

### フィールドエラーと再表示

根拠：[input](../../resources/views/components/form/input.blade.php)・[textarea](../../resources/views/components/form/textarea.blade.php)・[select](../../resources/views/components/form/select.blade.php)・[file](../../resources/views/components/form/file.blade.php)・[error](../../resources/views/components/form/error.blade.php)。

- フィールド名に対応する `$errors->first($name)` または明示されたerror値を参照し、入力欄の下へ1件表示する。エラー文言そのものは部品に固定されていない。
- input／textarea／selectはエラー時に赤い枠と `aria-invalid`、fileは `aria-invalid` を付ける。エラー行は `role="alert"`。内容はエスケープする。
- text・textareaの `old()` は再入力値を優先する。パスワード・画像ファイルは入力値を再表示しない。サーバー側が入力値を戻しているかは今回確認していない。
- 対象フォームには `novalidate` が指定されている。required・url・number・ヒントが存在しても、ブラウザの標準エラーダイアログやサーバー検証の実施を保証しない。maxlengthとファイル選択時のacceptも、サーバー検証の代替ではない。
- SC-52のパスワードは `updatePassword` バッグを優先する。SC-88の `target_type` はラジオ群へ明示的なerror表示の指定がなく、当該項目のエラー表示先は要確認。エラー後のモーダル再オープン・タブ選択の保持も未確定。

### 固定のエラー画面文言

以下は既存Bladeに書かれた既定文言であり、クライアント回答として確定した個別入力エラーではない。F-22の確認不一致を下表の文言で代用しない。

| 画面 | 見出し | 説明 |
|---|---|---|
| SC-05 | 招待リンクが無効または期限切れです | お手数ですが、招待者にご連絡のうえ、再発行を依頼してください。／既にアカウントをお持ちの場合はログイン画面からサインインしてください。 |
| SC-93 | アクセス権限がありません | このページを表示する権限がありません。例外のメッセージが空でなければそちらを表示 |
| SC-94 | ページが見つかりません | お探しのページは存在しないか、移動した可能性があります。 |
| SC-95 | セッションが切れました | 再度ログインしてからお試しください。 |
| SC-96 | 入力内容に誤りがあります | 入力フォームに戻って内容をご確認ください。 |
| SC-97 | 一時的なエラーが発生しました | 時間をおいてから再度お試しください。問題が続く場合は管理者にお問い合わせください。 |
| SC-98 | メンテナンス中です | 現在システムメンテナンス中です。しばらくお待ちください。 |

### 成功・業務エラーの表示口

[共通flash部品](../../resources/views/components/flash.blade.php)は `success`・`error`・`info`・`warning` と `status` のセッション値を読み、右上に表示する。`status` は成功表示に分類される。部品内には個別業務の成功文言・失敗文言はない。F-16の分類削除成功メッセージも、存在する表示口と必要性のみ確認し、具体文言は【要確認】とする。

## 表示用丸めと0件表示

表示用の変換をサーバー側の集計・順位計算へ流用しない。以下はBladeの表示観測であり、計算契約の正本は[data.md](data.md#集計ロジックと順位)。

| 対象 | 表示・丸め・未設定の扱い | 根拠・状態 |
|---|---|---|
| SC-43 質問0件 | 「該当する質問はまだありません」 | `qa-thread/index` のempty-state |
| SC-44 回答0件 | 「まだ回答はありません」 | `qa-thread/show` のempty-state |
| SC-13 目標0件 | create許可あり「まだ目標が登録されていません。」／なし「この受講生はまだ目標を登録していません。」 | `enrollment-goal/_form` |
| SC-13 メモ0件 | 「まだメモがありません。」 | `enrollment-note/_list` |
| SC-13 目標受験日未設定 | 「未設定」、設定済みは `Y-m-d` | `enrollment/show` |
| SC-50 通知0件 | 「通知はありません」、未読0件の説明は「未読の通知はありません。」 | `notifications/index` |
| SC-52 アバター未設定 | 氏名のイニシャルを表示する案内 | `settings/_partials/tab-profile` |
| SC-54 一覧0件 | 「該当するユーザーがいません」 | `user/management/index` |
| SC-56 一覧0件 | 「該当する資格マスタがありません」 | `certification/management/index` |
| SC-60 分類0件 | 「分類がまだありません」 | `certification-category/management/index` |
| SC-80 プランの数値 | 受講期間・初期面談回数は `number_format()`。受講期限がなければ「—」 | `plan/management/show` |
| SC-84 パックの数値 | 面談回数・価格に `number_format()`、価格は円表示 | `meeting-pack/management/show` |
| SC-84 購入履歴 | Paymentクラスなし／履歴なしの分岐あり。Q-02によりBasicは購入履歴0件でも正常表示できればよい。既存履歴を常に0件へ固定する要求ではない | Q-02 |
| SC-87 履歴0件 | 「まだ配信履歴がありません」 | `announcement/management/index` |
| SC-89 配信日時・配信者なし | 「—」、日時は `Y/m/d H:i` | `announcement/management/show` |
| 共通ヘッダの通知件数 | 0以下はバッジ非表示、99超は「99+」 | `layouts/_partials/topbar`。ポップオーバーを含むJS通知機能の追加はAdvance対象外 |

Q-13により必須候補がなければ登録せず、既存の空表示または自然な日本語の入力エラーで案内する。有効な配信先指定で対象受講生0名の場合は、配信件数0件の履歴作成を許容する。必須未選択・無効IDと対象者0名を混同しない。

## 資料と完成画面の不一致

2026-12-26の静的照合で確認した差異。下表は完成済みBlade／JSの観測であり、クライアントの回答や仕様変更ではない。resources/は変更しない。既存の明記済み要件を未確定へ戻さず、不一致の解消・受入範囲を確認する。

| 対象 | 元資料と完成画面の差異 | 状態・対応先 |
|---|---|---|
| Basicの通知ベル | S-A-05「背景」は一覧へ遷移する既存ベルを前提とするが、[topbar](../../resources/views/layouts/_partials/topbar.blade.php)のベルはhrefを持たないbutton。対応する通知ポップオーバーJSはresources内に見当たらず、[app.js](../../resources/js/app.js)にも初期化はない。S-B-04で明記される入口はサイドバー | 【回答反映】Q-19によりBasicはサイドバーから一覧へ到達できればよい。既存未読バッジを維持し、ベルの動的表示・件数更新はAdvance。実画面の動作は未検証 |
| 管理者の通知入口 | S-A-05は管理者をポップオーバー対象外とする。[topbar](../../resources/views/layouts/_partials/topbar.blade.php)はnotifications.indexのルート存在だけで表示し、ロール条件がない。[管理者サイドバー](../../resources/views/layouts/_partials/sidebar-admin.blade.php)にも通知項目あり | 【一部回答反映】Q-18・20により管理者は受信対象外、API一覧は0件、表示される既存ベルは開いてもエラーなく通知なし表示。入口の表示条件の差異だけをPM／提供元へ確認継続 |
| AI運用観測情報 | S-A-02「非機能要件」は内部記録を保存し受講生には非表示。一方[message-bubble](../../resources/views/ai-chat/_partials/message-bubble.blade.php)と[message-renderer.js](../../resources/js/ai-chat/message-renderer.js)は値があれば応答秒数・出力トークン数を表示する | 【一部回答反映】Q-21でモデル名・トークン数・応答時間は内部記録のみ、受講生には非表示と再確認。提供画面との差異は確認継続し、現段階では画面修正を追加の必須作業にしない。データ受渡し・出力分離は開発側で調査 |
| 卒業後の目標欄 | S-B-05の受講登録への到達制限とB-B-16の閲覧維持が不一致。[受講登録詳細](../../resources/views/enrollment/show.blade.php)の目標欄はルート存在時に表示し、操作はPolicyで出し分ける | 【回答反映】Q-08で卒業後も受講登録詳細・目標一覧閲覧可、追加・編集・削除・達成マーク操作不可と確定。認可契約はpermissions-api。実動作は未検証 |

Enrollmentの合格・修了とUserの卒業は別の状態。合格済み資格の復習リンクだけを理由に、卒業者のプラン機能制限と矛盾すると判定しない。具体的な利用制限は[認可正本](permissions-api.md#認可マトリクス)に従う。

## 確認待ちの事項

QAの明記回答は担当正本へ反映した。以下は回答だけでは埋まらない残件であり、回答済みの削除・受信・卒業後閲覧まで保留へ戻さない。

| 確認事項 | 影響する設計 | 対応先 |
|---|---|---|
| 入力回答の範囲外の詳細 | V-01〜43の列挙条件は回答済み。HTTP複合失敗・未指定遷移・保存方式は別途整理 | [Q-10の回答対応表](questions.md#入力条件の追加確認) |
| 通知タイトル・本文・差込項目 | 内容固定時点は確定済み。実際の文言は未記載 | [Q-11](questions.md#q-11)・[ルートREADME](../../README.md#要件定義書外の決定事項) |
| 解除後メモの直接URL・管理者過去参照 | 解除時保持・通常一覧除外は確定済み | [Q-09](questions.md#q-09) |
| 送信成功／失敗後の戻り先・タブ／モーダル、削除済み通知リンク先案内 | F-16・17等の明記要求以外を推定しない。お知らせ失敗分専用再試行は対象外 | [behavior](behavior.md#エラー処理と部分失敗)・[Q-07](questions.md#q-07) |
| 複数エラーの優先順・フィールド割当 | エラー文言の自由度と判定順を区別。F-16成功文言も実装時に具体化 | 本書・[behavior](behavior.md#判定順序)・[permissions-api](permissions-api.md#エラーレスポンス) |
| 管理者通知入口・AI内部情報表示の不一致 | 受信対象外・空表示・内部情報非表示は確定。入口表示条件・提供画面との差異は残件 | [Q-20](questions.md#q-20)・[Q-21](questions.md#q-21) |
| メニューのchat監査・運用統計のBlade対応とロール別経路 | 画面一覧の専用画面未特定箇所 | [エンドポイント台帳](permissions-api.md#エンドポイント台帳) |

## 更新と検証

| 項目 | 内容 |
|---|---|
| 更新日・依頼 | 2026-12-26、画面一覧・Mermaid遷移図・代表画面の項目・入力チェック／エラー文言の整理 |
| 配置・対象 | 配置規約に従いscreens.mdを更新。ページ一覧98画面、詳細29画面。画像・ワイヤーフレームなし |
| 根拠 | docs/design/のREADME・features・questions・既存screens・behavior・permissions-apiと、ユーザー指定の既存Blade |
| 契約の状態 | Blade観測とF-14・17・22等の既存要求を区別。未回答Qを確定にせず、個別エラー文言は確認待ち |
| 実装・承認 | 文書作成のみ。仕様回答・実装完了・UAT合格を意味しない。Issue未指定、コミット・push未実施 |
| 静的確認 | 2026-12-26、未コミット作業ツリーの本書と配置規約。SC-01〜98・V-01〜43、全ページBladeの対応、相対リンク330件のパス・Markdownアンカー、表の列数、Mermaid7ブロックの区切り・括弧・SC参照を確認。描画・構文パーサーでの検証は未実施 |
| 保護・差分 | resources/・docs/reference/の303ファイル（.DS_Storeを除く）のSHA-256一致。git diff --checkは問題なし |
| アプリ検証 | 文書変更のみのため自動テスト・ブラウザUATは未実施。Mermaidの描画確認も未実施（ローカルのMermaid／CLIが未導入） |

### 監査結果の反映（2026-12-26）

S-B-07の空入力禁止とB-B-05の合否境界を元資料から訂正し、通知入口・AI表示・卒業後閲覧の不一致を要確認として記録した。今回クライアント回答はなく、Q-01〜21は未回答。元資料・完成済み画面は変更せず、画面動作・アプリテストは未検証。静的確認結果は[設計入口](README.md#整合性監査の反映2026-12-26)へ集約する。

### QA回答の反映（2026-12-29）

削除条件・Basicの購入履歴・卒業後目標閲覧・通知入口・候補0件を更新し、入力エラーの自然な日本語を作成可能とした。Q-10の未指定制限、通知文言、Q-20・21の提供画面差異は残す。画面一覧SC-01〜98・V-01〜43と既存の図の本数は維持。Blade・JS・元資料は変更せず、実装・UATは未実施。

### Q-10入力回答の反映（2026-12-30）

入力条件V-01〜43をPM回答に基づき更新した。SC・Vの既存IDとMermaid図は維持し、入力制限の未回答扱いを該当範囲だけ解消した。未回答の通知文言・提供画面差異・複合失敗は残す。検証と関連Issueの記録は[設計入口](README.md#q-10入力回答の反映2026-12-30)を参照する。
