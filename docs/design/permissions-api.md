# エンドポイントと認可とAPI

## 管理する情報

権限マトリクス、Webルーティング、公開インターフェースの入出力、JSON APIの型とHTTPエラー、認証・トークン運用の正本とする。

## 他文書へ委譲する項目

- 機能IDとチケット対応・対象外：[features.md](features.md)
- Web入力条件・表示文言・画面項目：[screens.md](screens.md)
- DB型・関連・削除制約：[data.md](data.md)
- メッセージ状態・代表シーケンス・例外時の処理：[behavior.md](behavior.md)
- 回答状態：[questions.md](questions.md)、検証観点：[test_case.md](test_case.md)

## 文書状態と目次

2026-12-29更新。要件シート QA Q-01〜21の明記回答を反映した。2026-12-26のチケット・完成画面照合を維持し、回答で確定した業務条件と残る型・方式案を分ける。回答者・回答日は資料に未記載。元資料は変更していない。

業務要件の根拠は上記2ディレクトリとし、今回の監査反映では完成済みresources/を画面・通信の観測根拠として参照する。今回追加した既存通信はBlade／JS側の要求の記録であり、ルート・認可・Controller応答の全件照合や実行検証は未実施。実装済みエンドポイント一覧とは扱わない。資料の明記は「要求」、具体化の案は「【要確認・案】」、未定義は「【要確認】」で区別する。未回答の案を実装・テストの期待値へ固定しない。資料リンクはローカル控えでありGitHubでは閲覧できないため、チケットID・節名も併記する。

- [認可マトリクス](#認可マトリクス)
- [マスタ削除条件の照合](#マスタ削除条件の照合)
- [エンドポイント台帳](#エンドポイント台帳)
- [API入力とJSON型](#api入力とjson型)
- [エラーレスポンス](#エラーレスポンス)
- [認証とトークン運用](#認証とトークン運用)
- [食い違いと実装前の確認](#食い違いと実装前の確認)

## 認可マトリクス

○は行に記した操作を許可、△は下記の条件付き、×は当該操作を許可しない。利用状態は受講中・在籍中を基本とする。本人・他受講生は対象データの所有関係、担当・担当外は対象資格との関係。行を閲覧・更新等の操作単位で読む。×はアカウント全体の利用不可を意味しない。定期処理は人の権限を付与せず、受信・参照の可否を記す。

| F・操作 | 未認証 | 本人受講生 | 他受講生 | 卒業受講生 | 招待中・退会済 | 担当コーチ | 担当外コーチ | 管理者 |
|---|---|---|---|---|---|---|---|---|
| F-01 掲示板 | × | △ | △ | × | × | △ | × | △ |
| F-02 面談パック管理 | × | × | × | × | × | × | × | △ |
| F-03 プラン管理 | × | × | × | × | × | × | × | △ |
| F-04 通知閲覧・既読 | × | △ | × | △ | △ | △ | △ | △ |
| F-05 個人目標 | × | △ | × | △ | × | △ | × | △ |
| F-06 本人設定 | × | ○ | × | ○ | △ | △ | △ | ○ |
| F-07 内部メモ | × | × | × | × | × | △ | × | ○ |
| F-08 お知らせ配信・履歴／受信 | × | △ | × | △ | △ | × | × | ○ |
| F-09 リマインダー受信 | × | △ | × | × | × | △ | × | × |
| F-10 教材管理 | × | × | × | × | × | △ | × | ○ |
| F-11 教材管理一覧の順序 | × | × | × | × | × | △ | × | ○ |
| F-12 教材詳細閲覧 | × | △ | △ | × | × | △ | △ | △ |
| F-13 ユーザー管理一覧 | × | × | × | × | × | × | × | ○ |
| F-14 模試合格点の登録更新 | × | × | × | × | × | △ | △ | ○ |
| F-15 招待URL利用 | △ | × | × | × | △ | × | × | × |
| F-16 資格分類削除 | × | × | × | × | × | × | × | △ |
| F-17 目標受験日更新 | × | △ | × | × | × | △ | △ | △ |
| F-18 教材詳細の受講制限 | × | △ | △ | × | × | △ | △ | △ |
| F-19 面談キャンセル | × | △ | × | × | × | △ | × | △ |
| F-20 資格マスタ一覧 | × | × | × | × | × | △ | △ | ○ |
| F-21 初回登録完了 | △ | × | × | × | △ | × | × | × |
| F-22 初回登録パスワード確認 | △ | × | × | × | △ | × | × | × |
| F-23 チャット未読参照 | × | △ | × | × | × | △ | △ | △ |
| F-24 受講登録管理一覧 | × | × | × | × | × | △ | × | △ |
| F-25 プラン機能／対象外閲覧 | × | △ | × | △ | △ | △ | △ | △ |
| F-26 コーチ担当受講生一覧 | × | × | × | × | × | △ | × | × |
| F-27 定期処理の起動 | × | × | × | × | × | × | × | × |

### △の条件と根拠

- F-01：受講中の受講生は公開資格すべてを閲覧・質問投稿・回答可能（受講登録不要）。質問の編集・解決切替は本人。本人の質問削除は回答0件のみ、管理者は回答の有無にかかわらず削除可能で配下回答も削除（Q-01・17）。回答編集・削除は回答者本人。コーチは在籍中かつ公開中の担当資格で閲覧・回答のみ。管理者は公開停止資格を含む閲覧・任意削除のみで、投稿・内容編集・解決代行は不可。S-B-01「要件」「インターフェース」。
- F-02・03：管理者でも削除・公開操作は業務条件付き。削除条件はQ-03で確定し、[マスタ削除条件](#マスタ削除条件の照合)へ集約する。S-B-02・03「要件」。
- F-04：受講生・コーチとも自分宛のみ。コーチの担当資格の内外により他人の通知を見せない。卒業後も既存通知を閲覧可能。新規通知は卒業済み・招待中・退会済み・操作本人・管理者を対象外とする。面談予約は担当コーチ、キャンセルは相手方へ通知（Q-04）。招待中・退会済みの認証到達条件は本回答では未指定。管理者の既存ベルは空表示、通知API一覧は0件であり、受信は許可しない（Q-18・20）。
- F-05：受講生本人のみ追加・編集・削除・達成切替。担当コーチ・管理者は閲覧のみ。卒業後も受講登録詳細・目標一覧の閲覧は可能、追加・編集・削除・達成マーク操作は拒否する（Q-08）。
- F-06：コーチの固定面談URLは本人のみ変更可。他ロールはその項目の操作不可。招待中・退会済の設定到達可否は資料に明記がなく要確認。S-B-06「要件」「インターフェース」。
- F-07：コーチは担当資格の受講登録のみ。担当内では他作成者のメモも閲覧可、編集・削除は自作のみ。担当変更後も所有者という理由だけで許可しない。S-B-07「アクセス制御」。
- F-08：受講生は受信した本人通知の閲覧のみ。資格指定はその資格を学習中の受講生のみ。合格済み・学習中止・削除済み受講登録は対象外（Q-05）。この条件を全体・ユーザー指定へ無条件に転用しない。新規受信の除外と卒業後の既存通知閲覧はF-04と同様に分ける。管理者は配信・履歴閲覧で、編集・削除・再配信不可。S-B-08「要件」。
- F-09：予約済み面談の当事者のみ受信。新規受信の除外はF-04の条件に従い、判定時点で予約済みかつ配信対象の面談のみ通知する（Q-04・16）。時刻・検出幅はbehaviorへ委譲する。コマンド起動権限はWebロールとは別。S-B-09「要件」。
- F-10・11：担当資格配下のみ。Part・Chapter・Section・演習問題・教材内画像・出題分野の全管理操作を含む。B-B-01・02「期待する結果」。
- F-12・18：受講生は公開中かつ本人が受講登録（受講中／合格）を持つ資格の教材のみ。本人・他受講生列とも自分の登録で判定し、教材の所有者を意味しない。コーチ・管理者の学習用URLへのアクセスは資料で未定義のため要確認、管理URLの許可を流用しない。B-B-03・09「期待する結果」。
- F-14：管理者の作成編集は要求。コーチのUI文脈はscreensのSC-71・72にあるがサーバー権限は未確定、許可を意味しない。B-B-05「再現手順」。
- F-15・21・22：有効な未使用招待の本人による初回登録のみ。未認証列は招待による入口であり一般公開登録ではない。退会済・使用済招待は対象外。再利用拒否・登録完了・入力検証を別責務として判定する。B-B-06・12・13。
- F-16：削除可能な分類のみ（参照なしの前提）。参照がある場合の応答は要確認。B-B-07「前提」。
- F-17：受講中本人の更新成功後は対象受講登録詳細へ戻る。他者更新は不可。コーチの更新可否は未確定、管理者用操作参照はscreensにあるが範囲は要確認。B-B-08とscreens SC-13。
- F-19：受講生本人／当該面談コーチによる予約済み面談キャンセル。期限等の詳細と管理者の権限は未定義、要確認。B-B-10「概要」「前提」。
- F-20：管理者の状態フィルタ一致が要求。コーチUIはSC-56にあるが担当スコープと権限は要確認。B-B-11。
- F-23：本人の未読のみ。受講生・コーチの参加ルーム範囲、管理者監査と通常未読の関係は未定義。担当外コーチに他ルームを開放する意味ではない。B-B-14とscreens SC-42。
- F-24・26：コーチは担当資格に属する受講生のみ。F-24の管理者用一覧はscreens SC-12の文脈に限り、詳細な絞り込みは要確認。B-B-15、T-B-01。
- F-25：卒業受講生の教材・演習・模試・面談・チャット・掲示板・AI相談は拒否。プロフィール・修了証DL・通知・ダッシュボード・受講登録閲覧は維持（PDF生成追加はAdvance）。その他利用状態・ロールの個々の権限は各Fに従い、不明な範囲は許可を確定しない。B-B-16「期待する結果」。

F-27はスケジューラー／運用コマンドの内部実行であり、HTTP起動APIを追加しない。T-B-02「要件」。

### サーバー側の適用方針

本人・ロール・利用状態・担当資格・公開状態・親子の所属関係をリクエストごとに検証する。本人を送信されたuser_idで選び替えず、認証主体から決める（既存設計の方針を維持）。一覧のスコープ制限と個別Policyの検証を両方満たす。返信IDは指定thread配下、goal・noteはそのenrollment配下で扱い、別親への差し替えを許可する設計にしない。親子不一致の403／404と複合条件の優先順は[例外方針](behavior.md#エラー処理と部分失敗)で確認待ちとして管理する。

### B-B-01の認可方式

2026-12-30、Issue #10の実装依頼を受け、開発担当が既存`MockExamPolicy`と同じ担当割当判定を採用する。Part・Chapter・Section・SectionQuestion・SectionImage・QuestionCategoryの各Policyは、対象モデルまたは作成先の親から資格を取得し、`Certification::coaches()->where('users.id', 認証ユーザーID)->exists()`で担当を確認する。既存のController・FormRequestからPolicyへの委譲を維持する。

各リクエストで対象の所属資格を確認でき、既存のレイヤー構成を維持できるため、この方式とする。コーチというロールだけでの一律許可、Controllerへの判定の複製、大規模な認可共通化は採用しない。管理者の既存権限、受講生用の別Gate、公開・削除等の既存業務制約は維持する。入力された別親IDや`user_id`で認可対象を切り替えない。

方式の採用は未指定のJSON・複合失敗順序の確定を意味しない。操作別の調査・検証計画と実施状態は[Issue #10の記録](../issue/b-b-01.md)で管理する。方式採用と実装・検証完了を区別する。

### マスタ削除条件の照合

F-02・03の削除可否は別契約として管理する。元資料の明記・完成画面の案内・QA確定範囲を分け、画面の文言だけをPolicyの確定仕様にしない。

| 対象 | 元資料の要求 | 完成画面の観測 | 未確定・確認先 |
|---|---|---|---|
| F-02 面談パック | S-B-02「要件」は物理削除、公開中は削除不可 | [パック詳細](../../resources/views/meeting-pack/management/show.blade.php)は公開中以外かつdelete許可時にボタンを表示。確認文も公開中不可と案内 | [Q-03](questions.md#q-03)により下書き・アーカイブのみ削除可能。ただし購入履歴がある場合は削除不可 |
| F-03 プラン | S-B-03「要件」は削除条件による参照整合性保護 | [プラン詳細](../../resources/views/plan/management/show.blade.php)の確認文は「下書きかつ受講者未紐づきの場合のみ削除可能」。ボタン表示はdelete許可に委譲 | [Q-03](questions.md#q-03)により下書きかつ受講者の紐づきがない場合のみ削除可能。招待中ユーザー・過去履歴に参照がある場合も削除不可 |

DBの参照保護方式は[data.md](data.md#キーとリレーションと削除制約)へ委譲する。両マスタを同一の削除条件にまとめず、QAの業務結果を満たすFK・排他方式を開発側で具体化する。

## エンドポイント台帳

F-01の応答について、2026-12-30のユーザー依頼「仮採用して実装」により、不存在・削除済み・別親回答は404、権限不足・回答ありの本人質問削除は403を仮採用する。複合失敗は認証とロール入口制限の後、対象解決→Policy認可→入力検証の順で判定する。通常フォームの入力エラーは既存Laravelの再入力表示へ戻し、一覧フィルタの失敗はscreensの仮採用遷移に従う。管理者の投稿・内容編集・解決代行はルートとPolicyで拒否する。PM回答とは別のユーザー決定。

S-B-01の「公開エンドポイント」は受講生・コーチ向けWeb経路で、未認証APIの意味ではない。以下は各DOCX「インターフェース」の要求。ルート名と実装有無は未確認。フォーム項目・レスポンス画面は[画面項目定義](screens.md#画面項目定義)を参照する。

| F | HTTP・パス | 用途・認可 |
|---|---|---|
| F-01 | GET /qa-board | 一覧。受講生／担当コーチ |
| F-01 | GET /qa-board/create、POST /qa-board | 作成フォーム／質問作成。受講生のみ |
| F-01 | GET /qa-board/{thread} | 詳細。受講生／担当コーチ |
| F-01 | GET /qa-board/{thread}/edit、PATCH /qa-board/{thread} | 質問編集。本人 |
| F-01 | DELETE /qa-board/{thread} | 質問削除。本人、追加条件Q-01 |
| F-01 | POST /qa-board/{thread}/resolve、POST /qa-board/{thread}/unresolve | 本人の解決切替 |
| F-01 | POST /qa-board/{thread}/replies | 回答。受講生／担当コーチ |
| F-01 | GET /qa-board/{thread}/replies/{reply}/edit、PATCH /qa-board/{thread}/replies/{reply}、DELETE /qa-board/{thread}/replies/{reply} | 回答者本人の編集／削除 |
| F-01 | GET /admin/qa-board、GET /admin/qa-board/{thread} | 管理者の横断閲覧 |
| F-01 | DELETE /admin/qa-board/{thread}、DELETE /admin/qa-board/{thread}/replies/{reply} | 管理者モデレーション削除 |
| F-02 | GET /admin/meeting-packs、GET /admin/meeting-packs/create、POST /admin/meeting-packs | 管理者の一覧／作成 |
| F-02 | GET /admin/meeting-packs/{plan}、GET /admin/meeting-packs/{plan}/edit、PATCH /admin/meeting-packs/{plan}、DELETE /admin/meeting-packs/{plan} | 管理者の詳細／編集／削除。{plan}は原文表記、パックを指すか要確認 |
| F-02 | POST /admin/meeting-packs/{plan}/publish、POST /admin/meeting-packs/{plan}/archive、POST /admin/meeting-packs/{plan}/unarchive | 管理者の公開操作。遷移図は今回作らない |
| F-03 | GET /admin/plans、GET /admin/plans/create、POST /admin/plans | 管理者の一覧／作成 |
| F-03 | GET /admin/plans/{plan}、GET /admin/plans/{plan}/edit、PUT /admin/plans/{plan}、DELETE /admin/plans/{plan} | 管理者の詳細／編集／削除。更新はPUT |
| F-03 | POST /admin/plans/{plan}/publish、POST /admin/plans/{plan}/archive、POST /admin/plans/{plan}/unarchive | 管理者の公開操作 |
| F-04 | GET /notifications | 本人通知一覧 |
| F-04 | POST /notifications/{notification}/read、POST /notifications/read-all | 本人通知の単一／全件既読化 |
| F-05 | POST /enrollments/{enrollment}/goals | 本人目標の追加 |
| F-05 | GET /enrollment-goals/{goal}/edit、PATCH /enrollment-goals/{goal}、DELETE /enrollment-goals/{goal} | 本人目標の編集／削除 |
| F-05 | POST /enrollment-goals/{goal}/achieve、DELETE /enrollment-goals/{goal}/achieve | 本人の達成／解除 |
| F-06 | GET /settings/profile、PATCH /settings/profile | 本人プロフィール閲覧／更新 |
| F-06 | POST /settings/avatar、DELETE /settings/avatar、PUT /settings/password | 本人画像／パスワード |
| F-07 | POST /enrollments/{enrollment}/notes | 担当コーチ／管理者の内部メモ追加 |
| F-07 | GET /enrollment-notes/{note}/edit、PATCH /enrollment-notes/{note}、DELETE /enrollment-notes/{note} | 担当内の作成コーチ／管理者 |
| F-08 | GET /admin/announcements、GET /admin/announcements/create、POST /admin/announcements、GET /admin/announcements/{announcement} | 管理者の履歴・新規配信・詳細 |
| F-08 | GET /notifications/{notification} | 受信者本人の全文閲覧 |
| F-09 | HTTPなし | コマンドの署名・周期はbehaviorへ委譲 |

Bug・Task資料は上記以外の具体パスを列挙していない。推測のURLを追加せず、以下を照合待ちとする。

| F | 入口の資料上の特定範囲 | 設計上の参照 |
|---|---|---|
| F-10・11 | 教材管理各階層 | screens SC-61〜66 |
| F-12・18 | 学習用Part／Chapter／Section詳細 | screens SC-16〜18 |
| F-13・20 | ユーザー／資格管理一覧 | screens SC-54・56 |
| F-14・16・17・19 | 模試登録更新／分類削除／受験日更新／面談キャンセル | screens SC-71・72・60・13・40の送信先名 |
| F-15・21・22 | 招待URLの表示・登録、ログイン | screens SC-04のPOST先は変数、固定パス未記載 |
| F-23・24・25・26 | チャット／受講登録一覧／各プラン機能／コーチダッシュボード | screensの対応SC。具体パスとミドルウェアは未確認 |
| F-27 | 内部の定期処理3件 | behaviorの定期処理節 |

## API入力とJSON型

### 公開範囲とWeb入出力

2026-12-30、Q-10 Validation確認／各対象チケット／V-01〜43のPM回答をWeb入力へ反映した。入力条件の正本は[screensのV台帳](screens.md#web入力の観測値)。F-01一覧はID形式と存在有無を区別するV-04、F-06の更新可能ロールはV-11、F-08の条件付き必須・非該当欄はV-26、一覧フィルタはV-39・40に従う。これを通知JSON API（Advance）の新たな契約へ転用しない。入力エラーの分類は回答済みだが、全経路のHTTPコード・複合失敗の優先順位まで一律に確定しない。

Basicには第三者向けの未認証JSON公開APIの提供要件は確認できない。AdvanceのS-A-03にはPOST /webhooks/stripe（認証なし・署名検証必須）があるが、決済連携は今回のBasic対象外であり、通知APIとは別の外部サービス用窓口として扱う。BasicはHTML画面・フォームに加え、既存画面内でJSONを送受信する経路を持つ。通知JSON APIの新設と既存JSON通信を区別し、Web入力の契約をJSONへ自動転用しない。S-B-04が対象外とするのは同チケットの通知JSON APIで、S-A-05は認証付き通知JSON APIを新規構築する。今回の依頼に合わせ、その資料上の入口と未確定のスキーマ案を後段へ記載するが、Advance実装の着手・Basicへの追加を意味しない。

| 対象 | リクエストの構造 | 出力 |
|---|---|---|
| F-01 | 一覧の資格・status・keyword、質問の資格・title・body、回答のbody | HTMLの一覧／詳細／編集。更新後の戻り先は未確定 |
| F-02・03 | マスタ基本項目。状態は編集フォームから変更しない | HTMLの一覧／詳細／作成／編集。保存後の戻り先は未確定 |
| F-04・08 | 通知識別子、全件既読は本人の集合。お知らせtitle・body・配信対象 | HTML通知／履歴。通常通知は既読化して関連画面へ、お知らせは通知詳細で全文 |
| F-05・07 | 目標title・description・target_date、内部メモbody | 受講登録詳細内の一覧と編集画面。返却情報へ内部メモを混ぜる認可にしない |
| F-06 | name・bio・コーチのmeeting_url、画像はmultipart、パスワードは現値・新値・確認 | HTML設定画面。パスワード・ファイルは再表示しない |
| Bug各件 | screensの該当SC・V番号を参照 | F-16は分類一覧＋成功表示、F-17は対象受講詳細＋成功表示。他の応答は次節 |

Webフォームは文字列／ファイルを送る構造であり、整数・日付への解釈、空文字からNULLへの変換、文字数等は[screensの入力契約](screens.md#web入力の観測値)へ集約する。DB型からJSON型やフォーム必須を逆算しない。

### 既存画面内のJSON通信

以下は完成済みBladeとJSから観測したクライアント側の要求。入力のstringはDOMのdataset・textareaから送る値に基づく。出力型はクライアントが必要とする形であり、サーバー側の型保証を検証した結果ではない。実URL・パラメーター名・認可実装・応答コード・NULL許容・エラーJSONを、開発側で既存実装と照合する。第三者向けのAPI新設やSanctumの追加ではない。

| 対象・用途 | HTTP・Bladeでのルート名 | 観測した入力 | JSが利用する出力・未確定部分 |
|---|---|---|---|
| F-10・11 教材階層の並べ替え | PATCH。admin.certifications.parts.reorder／admin.parts.chapters.reorder／admin.chapters.sections.reorder | JSON object、ids: string[]。DOM表示順のdata-reorder-idを送る | 応答内容は画面で利用しない。成功コード・空本文可否・ID重複／別親IDの拒否・件数制限は未確認 |
| F-10 教材内画像アップロード | POST。admin.sections.images.store | multipart/form-data、file: File | JSON objectのurlを画像記法へ挿入（stringを必要とする）。alt_placeholderは任意の表示文字列として使用、欠落／null時は「画像」。保存先・サーバー検証・応答の型保証は未確認 |
| F-10 Sectionプレビュー | POST。admin.sections.preview | JSON object、body: string | JSON objectのhtmlをプレビューへ反映（stringを必要とする、欠落／null時は空文字）。HTMLの生成・安全性検証・入力上限・失敗応答は未確認 |
| 面談予約の空き枠取得（F-19の既存周辺動線） | GET。meetings.availability | query.date: string、YYYY-MM-DDを送信 | JSON objectのslots: arrayを使用。各要素のslot_start・slot_endを日時として解釈し、available_coach_countを0と比較・表示する。日時表現・TZ・件数のJSON数値型保証は未確認。slots欠落／null時はJSが空配列扱い |
| 模試解答自動保存（F-14の既存周辺動線） | PATCH。mock-exam-sessions.answers.update | JSON object、mock_exam_question_id: string、selected_option_id: string。DOM datasetから送信 | JSON objectのanswered_atを日時として表示。欠落／null等の偽値ならJS側の現在時刻を表示。日時形式・サーバー側必須キー・成功コード・二重送信時の結果は未確認 |

根拠：並べ替えは[reorder.js](../../resources/js/content-management/reorder.js)と[Part一覧](../../resources/views/part/management/index.blade.php)・[Part詳細](../../resources/views/part/management/show.blade.php)・[Chapter詳細](../../resources/views/chapter/management/show.blade.php)、画像は[image-uploader.js](../../resources/js/content-management/image-uploader.js)と[画像部品](../../resources/views/section/management/_partials/image-uploader.blade.php)、プレビューは[section-editor.js](../../resources/js/content-management/section-editor.js)と[本文部品](../../resources/views/section/management/_partials/markdown-editor.blade.php)、空き枠は[slot-picker.js](../../resources/js/mentoring/slot-picker.js)と[面談予約](../../resources/views/meeting/create.blade.php)、自動保存は[answer-autosave.js](../../resources/js/mock-exam/answer-autosave.js)と[受験画面](../../resources/views/mock-exam-session/take.blade.php)。

各通信はJSON応答を期待し、変更系JSはCSRFヘッダーを送る。これはサーバーで認証・CSRF検証済みという証明ではない。教材管理の権限は[マトリクス](#認可マトリクス)、既存面談・模試の本人制限は開発側で照合する。他資格・他受講生のIDを送信値だけで許可しない。画面から観測できない制限値・エラーを新しい合意事項として追加しない。照合作業は[開発側の残件](questions.md#開発側で調査する事項)、業務上の未決事項はQ-10・18へ分ける。

### 認証付き通知JSON APIの資料要求

根拠：S-A-05「要件」「インターフェース」「スコープ外」。Basic対象外の参照設計。Q-18・20により、一覧は最新20件を既定とし、指定件数は1〜50件。取得・既読化は本人宛のみ。未認証は401、他人宛の既読化は403。管理者の一覧は0件とし、既存ベルを開いてもエラーにせず通知なしを表示する。管理者への通知送信を許可する意味ではない。

| HTTP・エンドポイント | 認証・認可 | 入力 | 出力の要求 |
|---|---|---|---|
| GET /sanctum/csrf-cookie | 認証不要、CSRF初期化 | JSON業務入力なし | Cookieの取得。成功コード・Cookie設定詳細は要確認 |
| GET /api/v1/notifications | auth:sanctum、本人通知のみ | 既定20件・指定1〜50件。件数パラメーター名と不正値の応答は未確定 | 本人の最新通知とUI表示用の情報。管理者は0件。フィルタ・検索・ポップオーバー内ページングは対象外 |
| POST /api/v1/notifications/{notification}/read | auth:sanctum、本人通知のみ、CSRF | pathの通知識別子 | 他人宛は403。既読の再操作で未読件数を不正に減らさない。出力形式は未記載 |
| POST /api/v1/notifications/read-all | auth:sanctum、本人の通知のみ、CSRF | 他者のuser_idは受け付ける契約にしない | 全件既読化。形式未記載 |

### スキーマの具体化案

**Q-18で件数・本人限定・401／403・管理者一覧0件・再既読の業務結果は確定。以下のJSONキー・型・NULL・日時形式・成功コードは【要確認・案】。確定JSONの指定はない。** 要件が求めるタイトル／プレビュー／経過時間と既読化・遷移を表現する最小案として示す。Resource等の実装方式・件数パラメーター名・並びの同時刻処理は未採用。文字列のサンプル値は仕様文言ではない。

| スキーマ | 項目と型の案 | 必須・NULLの案 |
|---|---|---|
| Notification | id: string、title: string、preview: string、url: string、created_at: string、read_at: string または null | 全キー必須。read_atのみnull可。IDは不透明な文字列として扱う案でUUID保証はしない |
| 日時 | RFC3339形式のstring（例：2026-12-26T09:00:00+09:00） | created_atは非null。配信のTZをこの例から確定しない |
| 一覧要求 | 件数指定は既定20件・1〜50件。名前・型は未採用、bodyなしの案 | user_id・通知内容を入力にしない。未知queryと不正件数の応答は要確認 |
| 単一既読要求 | path.notification: string、bodyなし | CSRF情報は本文スキーマ外。他人宛の既読化は403確定。未知IDの返し方は要確認 |
| 全件既読要求 | bodyなし | 更新対象は認証主体から決める |
| 一覧応答 | data: Notification[]、unread_count: integer（0以上） | 両キー必須。0件はdata=[]、unread_count=0。件数は本人通知全体の未読数の案 |
| 単一既読応答 | data: Notification、unread_count: integer（0以上） | 200 JSONとする案。既読済み再操作で未読件数を不正に減らさないことは確定 |
| 全件既読応答 | unread_count: integer（0以上） | 200 JSONの案。同時新規通知の有無による件数の観測時点は要確認 |

一覧成功200の具体例（架空データ、採用前の形状確認用）：

```json
{
  "data": [
    {
      "id": "notification-example-1",
      "title": "表示用サンプル",
      "preview": "本文の抜粋サンプル",
      "url": "/notifications/notification-example-1",
      "created_at": "2026-12-26T09:00:00+09:00",
      "read_at": null
    }
  ],
  "unread_count": 1
}
```

単一既読成功200の例：上記data配列の要素をdataオブジェクトとして返し、read_atを日時文字列へ変更する案。urlは通知種別に応じた認可済みの遷移先であり、全通知を通知詳細へ固定する契約ではない。全件既読成功200の例（競合なし）：

```json
{"unread_count": 0}
```

## エラーレスポンス

### 資料で要求されたHTTP結果

| 条件 | 要求される応答 | JSONの確定状況・根拠 |
|---|---|---|
| 担当外教材管理 | 403 | JSON未定義。B-B-01 |
| アーカイブ資格の教材詳細 | 404 | JSON未定義。B-B-03 |
| 未受講資格の教材詳細 | 403 | JSON未定義。B-B-09 |
| 卒業者のプラン機能アクセス | 403 | JSON未定義。B-B-16 |
| 初回登録パスワード不一致 | 422、登録不成立 | JSON・フィールド名・文言は未定義。B-B-13 |
| 模試合格点の範囲外 | 検証拒否、保存しない | コードは未指定。B-B-05。422は案としてのみ扱う |
| 使用済み招待 | 無効案内画面、登録不可 | HTTPコードは未指定。B-B-06。APIトークンの401へ読み替えない |
| 回答ありの質問を本人削除 | 削除不可。本文・回答を削除しない | Q-01・17。HTTPコード・文言は未指定で409を確定しない |
| 通知APIの未認証 | 401 | Q-18。JSON形状・文言は未指定 |
| 通知APIで他人宛の既読化 | 403 | Q-18。未知IDの応答と分ける |

HTML入力エラーでリダイレクトするか422画面を返すかは未確定。JSONを期待するリクエストとHTMLフォームを区別し、資料指定422を通常のフォームリダイレクトで満たしたことにしない。画面の既定文言はscreensを参照する。

### JSONエラーの具体例と型の案

**以下はJSONを返すAPIに限定した【要確認・案】（Q-18）。401の未認証・403の他人宛既読化はQ-18で確定。その他の対応・具体文言・キーは採用前。** S-A-05には認証・CSRF・他人通知拒否の要求があるが、JSON形式の指定はない。BasicのWeb応答を下記へ置き換えない。

共通形状の案はobject、message: string必須。422のみerrors: object<string, string[]>を追加し、内部例外やSQLをクライアントへ返さない案とする。業務エラーの識別code導入は資料根拠がなく未採用。

| HTTP案 | 条件案 | レスポンスJSONの具体例（全て文言未確定） |
|---|---|---|
| 401 | 未認証・セッション失効 | `{"message":"認証が必要です。"}` |
| 403 | 認証済みだが操作権限なし | `{"message":"この操作は許可されていません。"}` |
| 404 | 対象なし、または存在を隠すと合意した他者ID | `{"message":"対象が見つかりません。"}` |
| 419 | CSRF不一致 | `{"message":"セッションを確認し、再度操作してください。"}` |
| 422 | JSON入力検証失敗 | `{"message":"入力内容を確認してください。","errors":{"notification":["通知の指定を確認してください。"]}}` |
| 409 | 合意済みの業務競合（将来採用する場合） | `{"message":"現在の状態では操作できません。"}` |
| 500 | 予期しない内部失敗 | `{"message":"一時的なエラーが発生しました。"}` |
| 503 | 一時停止・メンテナンス | `{"message":"現在サービスを利用できません。"}` |

422例は共通形式を示す架空の検証例で、通知APIにnotification本文を必須追加する意味ではない。429のレート制限・回数・Retry-After、外部障害用コード等は資料指定がなく追加しない。通知APIの他人宛既読化403以外の秘匿方針、認証・CSRF・所有権・入力・業務条件の複合失敗時の優先順位は[behavior](behavior.md#エラー処理と部分失敗)へ委譲する。

## 認証とトークン運用

| 用途 | 資料要求 | 未確定 |
|---|---|---|
| Basic Web | 認証ユーザーの本人制限、役割・利用状態・担当資格の制限 | ミドルウェア名・適用順、Cookie属性、セッション期限 |
| 招待 | B-B-06の使用済み再利用拒否、B-B-12の登録後再ログイン、B-B-13の確認一致 | 発行形式・ハッシュ保存・期限・再発行による旧URL失効。トークン実値を文書に残さない |
| 通知API（Advance参照） | S-A-05のSanctum SPA Cookie＋CSRF、同一オリジン、本人通知限定 | セッション設定・CSRF失敗JSONは未確定。管理者一覧0件はQ-18で確定。PATはS-A-05対象外 |
| 外部連携 | 今回のBasic設計対象外 | Google OAuth・Stripe・Geminiの資格情報を通知／招待トークンと共通化しない |

## 食い違いと実装前の確認

| 論点 | 現在の扱い・確認先 |
|---|---|
| メッセージ削除の対象 | [Q-17](questions.md#q-17)でF-01の質問スレッド本文と確定。既存チャットは変更不要 |
| JSON APIの公開範囲・具体スキーマ | 通知APIの具体JSONは未確定。既存画面内JSONは上記の観測台帳で分離し、S-A-05参照設計と本書の案を業務結果は[Q-18](questions.md#q-18)で回答済み。JSONキー・型・日時等の案は未採用 |
| 質問投稿のコーチUI文脈 | screens SC-45は受講生・コーチ表記だがS-B-01の新規質問は受講生のみ。認可は本書へ集約し、UI表示から拡張しない |
| パックの{plan}表記 | S-B-02原文を保持。{meeting_pack}等への修正・バインド名は実装前照合が必要 |
| 卒業後の受講登録と目標 | Q-08で卒業後の詳細・目標一覧閲覧可、目標操作不可と確定 |
| 通知の管理者 | S-B-04の表は認証ユーザー、本文は受講生・コーチかつ管理者通知対象外。UIリンクから管理者受信を追加しない。表示条件の差異は[Q-20](questions.md#q-20)で残件。API一覧0件とベル空表示はQ-18・20で確定 |
| Basicの通知ベル | [Q-19](questions.md#q-19)でBasicはサイドバー遷移・既存未読バッジ維持と確定。詳細は[screensの照合](screens.md#資料と完成画面の不一致) |
| 削除条件・配信対象・入力範囲 | Q-01・03・04・05・08は反映済み。Q-10の未指定入力条件は項目別に確認継続 |

## 更新と検証

文書設計のみ。実装・方式案の採用・PM回答・API公開・アプリ検証完了を意味しない。リンク・表・JSON例・機能番号・保護対象・差分の静的確認を行う。実行結果は設計入口の今回更新記録へ集約する。

### 監査結果の反映（2026-12-26）

既存画面内のJSON通信を通知API新設と分けて追記し、マスタ削除条件の要求・画面案内・確認待ちを照合した。クライアント回答やスキーマ採用は今回行っていない。保存・認可・HTTPの実行検証は未実施。静的確認結果は[設計入口](README.md#整合性監査の反映2026-12-26)へ集約する。

### QA回答の反映（2026-12-29）

要件シート QAの回答を認可・削除条件・通知APIへ反映した。API参照設計はAdvanceのまま、JSON形状・方式案・HTTP複合失敗の未決部分は維持する。実装・実行検証は行っていない。
