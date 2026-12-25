# 画面とWeb入力

## 管理する情報

画面・UI要素・Web入力・画面表示文言・表示用丸め・0件表示を管理する。通知内容そのものはルートREADMEへ委譲する。

## 他文書へ委譲する項目

- 機能目的・指定初期データ：[features.md](features.md)
- DB型・集計値・順位：[data.md](data.md)
- 実行時の認可・API入力・エラー応答：[permissions-api.md](permissions-api.md)
- 保存順・失敗後の遷移挙動：[behavior.md](behavior.md)
- 通知文言・候補0件の要件外決定：[ルートREADME](../../README.md#要件定義書外の決定事項)
- 確認状況：[questions.md](questions.md)、ブラウザAC：[acceptance.md](acceptance.md)

## 文書状態と目次

2026-12-26作成。Basic優先の雛形。資料から確認した事実と未記入欄を区別し、雛形の作成を仕様確定・実装完了・検証完了とは扱わない。根拠資料の所在は[資料台帳](questions.md#資料台帳)、更新方法は[管理規約](README.md)を参照する。

- [Basicの画面対応](#basicの画面対応)
- [Web入力の観測値](#web入力の観測値)
- [画面詳細の記入欄](#画面詳細の記入欄)
- [表示用丸めと0件表示](#表示用丸めと0件表示)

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

## Web入力の観測値

以下はBlade属性の観測値。サーバー側の契約として採用するかは[Q-12](questions.md#q-12)へ記録する。APIへ自動転用しない。

| 対象 | 観測値 | 根拠 |
|---|---|---|
| Q&Aタイトル・本文 | 200文字・5,000文字 | [create](../../resources/views/qa-thread/create.blade.php)の `maxlength` |
| 個人目標タイトル・詳細 | 100文字・1,000文字 | [フォーム](../../resources/views/enrollment-goal/_form.blade.php)の `maxlength` |
| 内部メモ本文 | 2,000文字 | [一覧内フォーム](../../resources/views/enrollment-note/_list.blade.php)の `maxlength` |
| プロフィール氏名・自己紹介 | 50文字・1,000文字 | [プロフィールタブ](../../resources/views/settings/_partials/tab-profile.blade.php)の `maxlength` |
| アバター形式 | PNG・JPEG・WebP | 同上の `accept`。容量上限はこの属性から確定できない |

## 画面詳細の記入欄

| F・画面 | UI要素・入力名 | 入力必須・上限・相関 | 表示文言・0件表示 | 送信先の正本 | 根拠・Q・状態 |
|---|---|---|---|---|---|
| 未記入 | 未記入 | 未記入 | 未記入 | [エンドポイント](permissions-api.md#エンドポイント台帳) | 未記入 |

入力必須とDBのNULL許容は別契約。認可ボタンの表示条件はここへ記載し、サーバー側の実行許可はpermissions-api.mdへリンクする。リダイレクトの保存成否による分岐はbehavior.mdへ委譲する。

## 表示用丸めと0件表示

| F・表示項目 | 元集計の正本 | 桁・丸め・単位 | 0件・未設定・候補なしの表示 | 根拠・状態 |
|---|---|---|---|---|
| 未記入 | [集計定義](data.md#集計ロジックと順位) | 要確認 | 要確認 | 未記入 |

表示前の値を順位計算へ流用しない。候補0件時に保存を許すかは[Q-15](questions.md#q-15)で確認し、通知文言は[ルートREADME](../../README.md#要件定義書外の決定事項)だけで定義する。
