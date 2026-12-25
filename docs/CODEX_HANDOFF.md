# 作業引き継ぎ（2026-12-26）

## 完了事項

- Basic初期設計の正本9件と管理規約・ルートREADMEを整備。F-01〜27、Advance対象外14件、Seeder指定初期データ、画面対応、想定付きの確認事項を整理した。現在の確認事項はQ-01〜16。業務仕様の未回答事項は未確定のまま保持。
- コミット `37c3dea`（`docs: Basic初期設計の正本と確認事項を整備`、12ファイル）をユーザー指定で `origin/main` へプッシュ済み。作業ブランチ上でコミット後、mainへ早送りで反映。対象Issueは未指定、PRは作成していない。
- 現在は `main`。読み取り確認時点で取得済みの `origin/main` とのコミット差分は0件。ローカルの `docs/basic-design-docs` は残存。
- 実施済み静的確認：相対リンク436件、保護対象308ファイルの変更なし、コミット対象差分のチェックを確認。自動テスト・画面確認・UAT・カバレッジ計測は文書整備のみのため未実施。

## 変更ファイル

- [ルートREADME](../README.md)：設計書の入口と「要件定義書外の決定事項」の記入欄。
- [設計書の読み方と管理規約](design/README.md)：正本一覧・責務分担・更新規約。[features.md](design/features.md)と[screens.md](design/screens.md)にBasicの機能・対象外・画面対応、[questions.md](design/questions.md)にQA・未回答事項を集約。
- `docs/design/` の data・permissions-api・behavior・acceptance・test_case・advanced-issue-plan：各領域の雛形・目次。詳細仕様・AC・Tの確定や検証完了を意味しない。
- [CODEX_HANDOFF.md](CODEX_HANDOFF.md)：今回更新した引き継ぎ記録。今回の更新は未コミット・未push。

## 未解決問題

- [Q-01〜16](design/questions.md#確認事項)は未回答。確定QA控えの所在・版は[資料台帳](design/questions.md#資料台帳)、テスト専用環境の運用は[Q-14](design/questions.md#q-14)を参照。質問の想定を確定仕様・テスト期待値にしない。
- 初期設計は資料で確認できる範囲と雛形まで。未回答事項に依存する詳細仕様・実装、AC・Tの具体化は未完了。
- 未コミット変更は本引き継ぎファイル。既存の未追跡 `.DS_Store`・`docs/.DS_Store` は成果に含めず残している。

## 次に行う作業

- 次のIssue・実装対象は未指定。再開時はmainの同期・作業ツリーと現行Q番号を確認する。
- 初期設計を進める際は未回答Qについてユーザー／PMへ想定付きで確認し、回答の根拠・日付・状態をquestions.mdへ記録して担当正本へ反映する。
- 提案：まずQA控えの有無とBasicの業務条件を確認する。resources/・元資料は参照のみとし、Advance14件は今回の実装対象外を維持する。
