# Spotter

筋トレ記録アプリ（個人用・認証なし）。git worktree を使った並列開発の練習用。
機能ごとに worktree を分け、それぞれで Claude Code を1つずつ動かして同時に開発する。

回答は日本語で。

## Tech Stack
- PHP 8.2+ / Laravel 12
- Blade（サーバーサイドレンダリングのみ。JavaScript は原則書かない。必要になったら TypeScript + Vite を提案してから導入する）
- CSS: Pico CSS（classless）を CDN で読み込み済み。class はなるべく付けず、素の HTML 要素で書く
- MySQL 8.4（Docker Compose で MySQL だけを起動する。PHP はホストで実行する）
- テスト: PHPUnit（Feature 中心）。テスト時の DB は SQLite in-memory
- 整形: Laravel Pint

## Commands
PHP はホストで直接実行する。Docker は MySQL のためだけに使う。

- MySQL 起動: `docker compose up -d`（**main の作業フォルダ spotter/ でだけ実行する。worktree では実行しない**）
- 開発サーバー: `php artisan serve`（ポートが使用中なら自動で 8001, 8002… にずれる）
- テスト: `php artisan test`
- 整形: `./vendor/bin/pint`（確認だけなら `./vendor/bin/pint --test`）
- マイグレーション: `php artisan migrate`
- DB作り直し: `php artisan migrate:fresh --seed`（破壊的。実行前に必ず確認を取ること）

## Worktree（並列開発）
- main の作業フォルダ `spotter/` の隣に、機能ごとの worktree を置く（`spotter-a/` `spotter-b/` …）
- worktree と DB の記号 a〜d は**作業場所の番号**として使い回す。機能の記号（A〜H）とは結びつけない（DB は spotter_a〜spotter_d の4つだけ作成済みのため）
- worktree は同時に最大4つ（a〜d）。空いている記号を使う
- worktree の作成・削除は人間が行う
  - 作成例: `git worktree add ../spotter-a -b feat/8-workouts`（spotter/ で main を最新にしてから）
  - ブランチ名は `<prefix>/<issue番号>-<名前>`（例: `feat/8-workouts`、`chore/7-claude-md`）
- DB は worktree ごとに分ける。DB 名は worktree の記号に合わせる（例: spotter-b なら spotter_b。spotter / spotter_a〜spotter_d は MySQL 初回起動時に作成済み）
- 新しい worktree での初回準備（Claude が実行してよい）:
  1. `composer install`
  2. `cp ../spotter/.env .env`
  3. `sed -i '' 's/^DB_DATABASE=.*/DB_DATABASE=spotter_a/' .env`（記号は worktree に合わせる）
  4. `php artisan migrate`
- 使い回した DB に、main と食い違う migration（マージされなかった前の機能のものなど）が残っていたら作り直しが必要。`migrate:fresh` は人間に確認してから実行する
- worktree 内では `git switch main` をしない（main は spotter/ で使用中のため、git が拒否する）

## 機能一覧と並列の単位
1機能 = 1 issue = 1 worktree = 1 PR。

| 記号 | 機能 | 画面・操作 | テーブル | 依存 |
|---|---|---|---|---|
| ─ | 土台 | 共通レイアウト・ナビ・ホーム | なし | ─ |
| A | 種目マスタ | 一覧・登録・編集・削除 | exercises | なし |
| C | 体重記録 | 一覧（新しい順）・登録・編集・削除 | body_weights | なし |
| B | ワークアウト記録 | 一覧・作成・詳細。詳細画面でセットの追加・編集・削除 | workouts, workout_sets | A |
| D | 自己ベスト | 種目ごとの最大重量と、それを達成した日の一覧（1画面） | なし（集計のみ） | B |
| H | ホームのダッシュボード | ホームに最新の体重・直近のワークアウト3件・今週のトレーニング回数を表示 | なし（集計のみ） | B・C |

- A と C は並列で進めてよい。B は A のマージ後、D と H は B のマージ後に着手する
- D と H は B のマージ後に並列で進めてよい

## Conventions
- テーブルは snake_case 複数形。PK は `$table->id()`、FK は `$table->foreignId()->constrained()` で型を揃える
- 機能ごとに Resource Controller（`Route::resource`）を使う。使わないアクションは `->only()` / `->except()` で外す
- バリデーションは FormRequest（app/Http/Requests/）に置く。Controller には書かない
- 固定値（部位など）は app/Enums/ の Backed Enum にし、Model の `casts()` で使う
- データ取得は Eloquent 経由。生SQLは書かない。一覧は N+1 を潰す（`with()`）
- ビューは resources/views/{テーブル名の複数形}/ に index / create / edit / show を置き、`@extends('layouts.app')` を使う
- 保存・更新・削除のあとはリダイレクトし、`->with('status', 'メッセージ')` で完了メッセージを渡す（表示はレイアウトで実装済み）
- 削除は `<form>` + `@csrf` + `@method('DELETE')`。確認ダイアログ（JavaScript）は付けない
- 重量・体重は decimal。float は使わない

## 共有ファイル（コンフリクト対策）
複数の worktree が同時に触るファイル。**追記だけにし、既存の行は書き換えない**。

- `routes/web.php`: 自分の機能のルートを、末尾のコメントの下に追記する
- `resources/views/layouts/app.blade.php`: ナビのコメント位置に、自分の機能のリンクを1行追記する
- `database/seeders/DatabaseSeeder.php`: 自分の Seeder の呼び出しを1行追記する

このルール（および「担当外の機能のファイルに触らない」）の例外は、issue 本文で明示したときだけ認める。

コンフリクトの解決は人間が行う（練習のため）。発生したら解決せずに、状況を報告して止まる。

## Testing
- Feature テスト（tests/Feature/）を基本にする。`RefreshDatabase` を使う
- テストは SQLite in-memory で動く（phpunit.xml で設定済み）。並列で動く他の worktree とぶつからない
- 新しいルートを追加したら、対応するテストも追加する
- テストが緑になるまでタスク完了としない

## Workflow（issue 駆動）
作業は GitHub issue 単位で進める。issue 作成〜PR 作成は Claude。worktree の作成、レビュー、マージ、コンフリクトの解決は人間が担当する。

0. 詰める: 仕様に未決定が残る機能は、起票前に人間が `/grill-me` で詰める
1. 起票: 合意した内容を `gh issue create` で issue にする
   - 本文は「目的 / やること / 受け入れ条件」の3見出し
   - 1機能につき1 issue。担当の記号（A〜H）をタイトルに入れる（例: `[A] 種目マスタ`）。機能以外の作業は種別を入れる（例: `[chore]`、`[CI]`）
2. 着手: worktree 内で `gh issue view <番号>` を読む。ブランチは worktree 作成時に作られているので、新しく切らない
   - 初回なら「Worktree」の初回準備をする
3. 計画: 大きめの変更は Plan Mode で計画を出し、合意してから実装する
4. 実装: 1タスク=1コミット（migration / model・enum / request・controller / view / test など）
   - コミットメッセージは日本語可。prefix は feat / fix / refactor / test / chore
5. 完了確認: 以下がすべて通るまで完了としない
   - `php artisan test`
   - `./vendor/bin/pint --test`（落ちたら `./vendor/bin/pint` で整形してコミット）
6. main の取り込み: `git fetch` → `git merge origin/main`
   - コンフリクトしたら解決せず、どのファイルがぶつかったかを報告して止まる
7. PR: `git push -u origin <ブランチ名>` → `gh pr create`
   - 本文は「概要 / 変更点 / 確認結果（5 のコマンドと結果）」、最終行に `Closes #<番号>`
   - PR を作成したら URL を報告して止まる
8. レビュー対応: 指摘を受けたら `gh pr view <番号> --comments` で読み、同じブランチに追加コミットして push する

## Do NOT
- vendor/ を編集しない
- .env をコミットしない。認証情報をコードに埋め込まない
- 既存の migration を書き換えない。変更は必ず新しい migration を追加する
- `migrate:fresh` 等の破壊的コマンドを勝手に実行しない。必ず確認を取る
- compose.yaml を勝手に変更しない。worktree 内で `docker compose up` しない
- 外部パッケージ（composer / npm）を勝手に追加しない。必要なら理由を添えて提案してから
- JavaScript や CSS フレームワークを勝手に導入しない
- 担当外の機能のファイルに触らない。共有ファイルは追記だけにする
- コンフリクトを勝手に解決しない
- 過剰な抽象化をしない。Action クラス・Service 層・Repository は作らない（Controller + FormRequest + Model で足りる）
- worktree を作成・削除しない（人間が行う）
- main に直接コミット・push しない。PR のマージ（`gh pr merge`）はしない（人間が行う）

## Review Policy
コードレビューを依頼された時は、正しさ・要件・セキュリティに影響する問題だけを報告すること。
好みの問題や些細なスタイル指摘は「任意」と明示するか、報告しない。
指摘を増やすことが目的ではなく、過剰な防御コードや不要な抽象化を招かないことを優先する。

## Domain Notes
テーブル定義（確定版）。全テーブルに `created_at` / `updated_at`（`$table->timestamps()`）を持つ。

**exercises**（A）
- `name` varchar(50) unique
- `body_part` varchar(20)。`App\Enums\BodyPart`（chest / back / legs / shoulders / arms / abs）で cast する。画面表示は「胸 / 背中 / 脚 / 肩 / 腕 / 腹」

**body_weights**（C）
- `measured_on` date unique（1日1件）
- `weight_kg` decimal(4,1)

**workouts**（B）
- `performed_on` date（1日に複数回も可）
- `memo` varchar(255) nullable

**workout_sets**（B）
- `workout_id` FK → workouts。`cascadeOnDelete()`（ワークアウトを消すとセットも消える）
- `exercise_id` FK → exercises。restrict（`constrained()` の既定。使用中の種目は削除できない）
- `weight_kg` decimal(5,2)（自重トレーニングは 0）
- `reps` unsigned smallint

補足:
- セットの並び順カラムは持たない（id 順で表示する）
- 使用中の種目の削除（B で実装）: `ExerciseController::destroy` で `$exercise->workoutSets()->exists()` を確かめる。使用中なら種目一覧へリダイレクトし、`status`「使用中のため削除できません」を表示する
- D の達成日: `WorkoutSet` を Eloquent で取得し、Collection で種目ごとに最大重量の行を選ぶ（生SQLは書かない）。同じ重量が複数ある場合は、最初に達成した日（`performed_on` が最も早い日。同じ日なら id が小さい方）を採用する
