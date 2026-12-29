# 応用Issueの順序と担当範囲

## 管理する情報

Advance Issueの順序・依存関係・担当範囲・Basicとの境界だけを管理する。今回の実装対象には含めない。

## 他文書へ委譲する項目

- 機能目的・今回の対象外一覧：[features.md](features.md#advance全14件)
- 仕様本文：各担当正本へのリンク
- AC本文・確認状態：[acceptance.md](acceptance.md)
- T本文・検証データ：[test_case.md](test_case.md)
- QA・残件：[questions.md](questions.md)

## 文書状態と目次

2026-12-29更新。Basic優先の計画を維持し、QAによるAdvanceの参照設計更新を記録する。資料から確認した事実と未記入欄を区別し、雛形の作成を仕様確定・実装完了・検証完了とは扱わない。根拠資料の所在は[資料台帳](questions.md#資料台帳)、更新方法は[管理規約](README.md)を参照する。

- [資料で指定された依存](#資料で指定された依存)
- [Issue計画の記入欄](#issue計画の記入欄)

## 資料で指定された依存

下表はシート2の列挙順であり、同一フェーズ内の実装順序を採用したものではない。Basic完了後にAdvanceへ進む。各依存を満たした後の順序、Issue番号、担当者は未決定。根拠：要件シート シート2・2行と依存列、今回依頼「Basic優先」。

| チケット | 領域 | 先に完了するチケット | 担当範囲・契約の参照先 | Issue・担当・順序・状態 |
|---|---|---|---|---|
| S-A-01 | Google Calendar 連携（面談予約） | （なし） | [behavior.md](behavior.md)、[S-A-01「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Story（機能開発、14 件）/Advance/S-A-01 Google Calendar 連携（面談予約）.docx>)、シート2 15行 | 未指定・未着手。今回対象外 |
| S-A-02 | Gemini AI チャットボット | （なし） | [behavior.md](behavior.md)、[S-A-02「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Story（機能開発、14 件）/Advance/S-A-02 Gemini AI チャットボット.docx>)、シート2 16行 | 未指定・未着手。今回対象外 |
| S-A-03 | Stripe 連携（追加面談購入） | S-B-02 | [behavior.md](behavior.md)、[S-A-03「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Story（機能開発、14 件）/Advance/S-A-03 Stripe 連携（追加面談購入）.docx>)、シート2 17行 | 未指定・未着手。今回対象外 |
| S-A-04 | 修了証 PDF 出力 | （なし） | [behavior.md](behavior.md)、[S-A-04「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Story（機能開発、14 件）/Advance/S-A-04 修了証 PDF 出力.docx>)、シート2 18行 | 未指定・未着手。今回対象外 |
| S-A-05 | Sanctum Cookie 認証 + JS フロント通知表示 | S-B-04 / S-B-08 | [permissions-api.md](permissions-api.md)、[S-A-05「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Story（機能開発、14 件）/Advance/S-A-05 Sanctum Cookie 認証 + JS フロント通知表示.docx>)、シート2 19行 | 未指定・未着手。今回対象外 |
| B-A-01 | 面談予約で同一コーチ・同一時刻枠が二重予約される | （なし） | [behavior.md](behavior.md)、[B-A-01「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Bug（バグ修正、19 件）/Advance/B-A-01 面談予約で同一コーチ・同一時刻枠が二重予約される.docx>)、シート2 39行 | 未指定・未着手。今回対象外 |
| B-A-02 | 模試の採点結果が常に不合格になる | （なし） | [data.md](data.md)、[B-A-02「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Bug（バグ修正、19 件）/Advance/B-A-02 模試の採点結果が常に不合格になる.docx>)、シート2 40行 | 未指定・未着手。今回対象外 |
| B-A-03 | 模試をキャンセルしても学習タームが基礎タームに戻らない | （なし） | [behavior.md](behavior.md)、[B-A-03「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Bug（バグ修正、19 件）/Advance/B-A-03 模試をキャンセルしても学習タームが基礎タームに戻らない.docx>)、シート2 41行 | 未指定・未着手。今回対象外 |
| T-A-01 | 模試マスタ一覧のクエリ最適化 | （なし） | [behavior.md](behavior.md)、[T-A-01「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Task（リファクタリング・パフォーマンス改善、8 件）/Advance/T-A-01 模試マスタ一覧のクエリ最適化.docx>)、シート2 47行 | 未指定・未着手。今回対象外 |
| T-A-02 | 面談機能のロジックを Action へ分離 | （なし） | [behavior.md](behavior.md)、[T-A-02「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Task（リファクタリング・パフォーマンス改善、8 件）/Advance/T-A-02 面談機能のロジックを Action へ分離.docx>)、シート2 48行 | 未指定・未着手。今回対象外 |
| T-A-03 | 学習進捗の集計ロジックを専用 Service へ集約するリファクタリング | （なし） | [behavior.md](behavior.md)、[T-A-03「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Task（リファクタリング・パフォーマンス改善、8 件）/Advance/T-A-03 学習進捗の集計ロジックを専用 Service へ集約するリファクタリング.docx>)、シート2 49行 | 未指定・未着手。今回対象外 |
| T-A-04 | 外部 API 連携のモックを使ったテスト追加 | S-A-01 / S-A-02 / S-A-03 | [test_case.md](test_case.md)、[T-A-04「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Task（リファクタリング・パフォーマンス改善、8 件）/Advance/T-A-04 外部 API 連携のモックを使ったテスト追加.docx>)、シート2 50行 | 未指定・未着手。今回対象外 |
| T-A-05 | 通知・メール配信の非同期化（キュー） | S-B-04 / S-B-08 / S-B-09 | [behavior.md](behavior.md)、[T-A-05「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Task（リファクタリング・パフォーマンス改善、8 件）/Advance/T-A-05 通知・メール配信の非同期化（キュー）.docx>)、シート2 51行 | 未指定・未着手。今回対象外 |
| T-A-06 | 管理者ダッシュボード集計のキャッシュ化 | （なし） | [data.md](data.md)、[T-A-06「メタ情報」](<../reference/CertifyLMS_Tickets_Export/Task（リファクタリング・パフォーマンス改善、8 件）/Advance/T-A-06 管理者ダッシュボード集計のキャッシュ化.docx>)、シート2 52行 | 未指定・未着手。今回対象外 |

## Issue計画の記入欄

| Issue・チケット | 依存と着手条件 | 担当範囲・担当者 | 担当正本と節 | AC・Tへのリンク | 未回答Q・残件 | 状態・根拠 |
|---|---|---|---|---|---|---|
| 未指定 | 未記入 | 未指定 | 未記入 | 未定義 | 未記入 | 未着手 |

AC／Tの本文は複写しない。応用の方式が決まった場合は担当正本を更新し、本書は依存・範囲・着手状態だけを更新する。資料の依存が「なし」でもBasic完了前に着手してよい意味ではない。

## QA回答による参照設計の更新

2026-12-29確認のQA Q-18〜21により、通知APIの業務条件と管理者空表示・AI内部情報非表示を担当正本へ反映した。詳細は[permissions-api](permissions-api.md#認証付き通知json-apiの資料要求)・[screens](screens.md#資料と完成画面の不一致)を参照する。Basicの受入範囲やAdvanceの依存・実装着手状態を変更しない。Q-20・21の提供画面差異は確認継続とし、現段階で画面修正を追加必須作業にしない。
