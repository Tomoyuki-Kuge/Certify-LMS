<?php

/** 掲示板の認可・保存範囲・検索・削除・初期データをHTTPとDBで検証する。 */

declare(strict_types=1);

namespace Tests\Feature\Http\QaBoard;

use App\Enums\QaThreadStatus;
use App\Enums\UserStatus;
use App\Models\Certification;
use App\Models\CertificationCoachAssignment;
use App\Models\QaReply;
use App\Models\QaThread;
use App\Models\User;
use App\UseCases\QaThread\IndexAction;
use Database\Seeders\QaBoardSeeder;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class QaBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_post_without_enrollment_and_cannot_spoof_owner_or_status(): void
    {
        $student = User::factory()->create();
        $other = User::factory()->create();
        $certification = Certification::factory()->published()->create();
        $this->actingAs($student)->post(route('qa-board.store'), [
            'certification_id' => $certification->id,
            'title' => '質問タイトル',
            'body' => '質問本文',
            'user_id' => $other->id,
            'status' => 'resolved',
        ])->assertRedirect();

        $thread = QaThread::sole();
        $this->assertSame($student->id, $thread->user_id);
        $this->assertSame(QaThreadStatus::Open, $thread->status);
        $this->assertSame(0, $student->enrollments()->count());
        $this->get(route('qa-board.show', $thread))->assertOk()->assertSee('質問本文');
        $this->get(route('qa-board.create'))->assertOk();
        $this->get(route('qa-board.edit', $thread))->assertOk();
    }

    /** 編集による保存内容と詳細表示を、解決切替とは独立して確認する。 */
    public function test_owner_edit_persists_content_without_changing_owner_or_certification(): void
    {
        $thread = QaThread::factory()->create();
        $other = QaThread::factory()->create();
        $otherBefore = $other->fresh()->getRawOriginal();
        $this->actingAs($thread->user)->patch(route('qa-board.update', $thread), [
            'title' => '保存を検証する新しいタイトル',
            'body' => "保存を検証する新しい本文\n二行目も保持します。",
            'user_id' => $other->user_id,
            'certification_id' => $other->certification_id,
        ])->assertRedirect(route('qa-board.show', $thread));

        $saved = $thread->fresh();
        $this->assertSame('保存を検証する新しいタイトル', $saved->title);
        $this->assertSame("保存を検証する新しい本文\n二行目も保持します。", $saved->body);
        $this->assertSame($thread->user_id, $saved->user_id);
        $this->assertSame($thread->certification_id, $saved->certification_id);
        $this->assertSame($otherBefore, $other->fresh()->getRawOriginal());
        $this->get(route('qa-board.show', $thread))->assertOk()
            ->assertSee('保存を検証する新しいタイトル')
            ->assertSee('保存を検証する新しい本文')->assertSee('二行目も保持します。');
    }

    public function test_owner_can_edit_and_resolve_but_cannot_change_certification(): void
    {
        $thread = QaThread::factory()->create();
        $otherCertification = Certification::factory()->published()->create();
        $this->actingAs($thread->user)->patch(route('qa-board.update', $thread), [
            'title' => '更新後', 'body' => '変更した本文', 'certification_id' => $otherCertification->id,
        ])->assertRedirect(route('qa-board.show', $thread));
        $this->assertSame($thread->certification_id, $thread->fresh()->certification_id);
        $this->post(route('qa-board.resolve', $thread))->assertRedirect();
        $this->assertSame(QaThreadStatus::Resolved, $thread->fresh()->status);
        $resolvedAt = $thread->fresh()->resolved_at;
        $this->travel(1)->hours();
        $this->post(route('qa-board.resolve', $thread))->assertRedirect();
        $this->assertTrue($resolvedAt->equalTo($thread->fresh()->resolved_at));
        $this->post(route('qa-board.unresolve', $thread))->assertRedirect();
        $this->assertNull($thread->fresh()->resolved_at);
        $this->assertSame(QaThreadStatus::Open, $thread->fresh()->status);
    }

    public function test_other_student_is_denied_all_owner_operations_without_changing_data(): void
    {
        $thread = QaThread::factory()->create();
        // 操作前後ともDB再取得値を比較し、モデル生成時の属性順に依存しない。
        $before = $thread->fresh()->getRawOriginal();
        $this->actingAs(User::factory()->create());
        $this->patch(route('qa-board.update', $thread), ['title' => '変更', 'body' => '有効な本文'])->assertForbidden();
        $this->assertSame($before, $thread->fresh()->getRawOriginal());
        $this->post(route('qa-board.resolve', $thread))->assertForbidden();
        $this->assertSame($before, $thread->fresh()->getRawOriginal());
        $this->post(route('qa-board.unresolve', $thread))->assertForbidden();
        $this->assertSame($before, $thread->fresh()->getRawOriginal());
        $this->delete(route('qa-board.destroy', $thread))->assertForbidden();
        $this->assertSame($before, $thread->fresh()->getRawOriginal());
    }

    public function test_owner_cannot_delete_answered_question_and_data_is_unchanged(): void
    {
        $thread = QaThread::factory()->create();
        $reply = QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $before = $thread->fresh()->getRawOriginal();
        $replyBefore = $reply->fresh()->getRawOriginal();
        $this->actingAs($thread->user)->delete(route('qa-board.destroy', $thread))->assertForbidden();
        $this->assertSame($before, $thread->fresh()->getRawOriginal());
        $this->assertSame($replyBefore, $reply->fresh()->getRawOriginal());
    }

    /** 本人削除拒否の検証結果に依存せず、管理者の連動削除を確認する。 */
    public function test_admin_can_delete_answered_question_and_cascade_replies(): void
    {
        $thread = QaThread::factory()->create();
        $replies = QaReply::factory()->count(2)->create(['qa_thread_id' => $thread->id]);
        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.qa-board.destroy', $thread))->assertRedirect(route('admin.qa-board.index'));
        $this->assertDatabaseMissing('qa_threads', ['id' => $thread->id]);
        foreach ($replies as $reply) {
            $this->assertDatabaseMissing('qa_replies', ['id' => $reply->id]);
        }
        $this->delete(route('admin.qa-board.destroy', $thread))->assertNotFound();
    }

    public function test_owner_can_delete_unanswered_question_and_later_reply_is_not_created(): void
    {
        $thread = QaThread::factory()->create();
        $this->actingAs($thread->user)->delete(route('qa-board.destroy', $thread))->assertRedirect(route('qa-board.index'));
        $this->post(route('qa-board.replies.store', $thread), ['body' => '回答'])->assertNotFound();
        $this->assertDatabaseCount('qa_replies', 0);
    }

    public function test_coach_can_only_view_and_answer_assigned_public_certification(): void
    {
        $coach = User::factory()->coach()->create();
        $thread = QaThread::factory()->create();
        CertificationCoachAssignment::factory()->create(['user_id' => $coach->id, 'certification_id' => $thread->certification_id]);
        $other = QaThread::factory()->create();
        $this->actingAs($coach)->get(route('qa-board.show', $thread))->assertOk();
        $this->get(route('qa-board.show', $other))->assertForbidden();
        $this->post(route('qa-board.replies.store', $other), ['body' => '回答'])->assertForbidden();
        $this->get(route('qa-board.create'))->assertForbidden();
        $this->post(route('qa-board.store'), ['title' => '質問', 'body' => '本文', 'certification_id' => $thread->certification_id])->assertForbidden();
        $this->post(route('qa-board.replies.store', $thread), ['body' => '担当コーチの回答'])->assertRedirect();
        $reply = QaReply::sole();
        $this->get(route('qa-board.replies.edit', [$thread, $reply]))->assertOk();
        $this->patch(route('qa-board.replies.update', [$thread, $reply]), ['body' => '更新回答'])->assertRedirect();
        $this->assertSame('更新回答', $reply->fresh()->body);
        $this->delete(route('qa-board.replies.destroy', [$thread, $reply]))->assertRedirect();
        $this->assertDatabaseMissing('qa_replies', ['id' => $reply->id]);
    }

    public function test_reply_parent_and_owner_are_checked_before_input_validation(): void
    {
        $thread = QaThread::factory()->create();
        $other = QaThread::factory()->create();
        $reply = QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $before = $this->boardSnapshot();
        $this->actingAs($reply->user);
        $this->patch(route('qa-board.replies.update', [$other, $reply]), [])->assertNotFound();
        $this->assertSame($before, $this->boardSnapshot());
        $this->delete(route('qa-board.replies.destroy', [$other, $reply]))->assertNotFound();
        $this->assertSame($before, $this->boardSnapshot());
        $this->actingAs($thread->user)->patch(route('qa-board.replies.update', [$thread, $reply]), [])->assertForbidden();
        $this->assertSame($before, $this->boardSnapshot());
        $this->delete(route('qa-board.replies.destroy', [$thread, $reply]))->assertForbidden();
        $this->assertSame($before, $this->boardSnapshot());
    }

    public function test_non_active_students_and_coaches_cannot_access_board(): void
    {
        foreach (['student', 'coach'] as $role) {
            foreach ([UserStatus::Invited, UserStatus::Graduated, UserStatus::Withdrawn] as $state) {
                $user = User::factory()->{$role}()->inProgress()->create();
                $thread = QaThread::factory()->create(['user_id' => $role === 'student' ? $user->id : User::factory()]);
                $reply = QaReply::factory()->create(['qa_thread_id' => $thread->id, 'user_id' => $user->id]);
                $unanswered = QaThread::factory()->create(['user_id' => $user->id, 'certification_id' => $thread->certification_id]);

                if ($role === 'coach') {
                    CertificationCoachAssignment::factory()->create(['user_id' => $user->id, 'certification_id' => $thread->certification_id]);
                }

                // 同じ担当関係で在籍中は閲覧できることを先に確認し、状態だけを変える。
                $this->actingAs($user)->get(route('qa-board.show', $thread))->assertOk();
                $user->update(['status' => $state]);
                $before = $this->boardSnapshot();
                $this->actingAs($user)->get(route('qa-board.index'))->assertForbidden();
                $this->assertSame($before, $this->boardSnapshot());
                $this->get(route('qa-board.show', $thread))->assertForbidden();
                $this->assertSame($before, $this->boardSnapshot());
                $this->post(route('qa-board.replies.store', $thread), ['body' => '回答'])->assertForbidden();
                $this->assertSame($before, $this->boardSnapshot());
                $this->patch(route('qa-board.replies.update', [$thread, $reply]), ['body' => '有効な更新本文'])->assertForbidden();
                $this->assertSame($before, $this->boardSnapshot());
                $this->delete(route('qa-board.replies.destroy', [$thread, $reply]))->assertForbidden();
                $this->assertSame($before, $this->boardSnapshot());

                if ($role === 'student') {
                    $this->patch(route('qa-board.update', $thread), ['title' => '有効なタイトル', 'body' => '有効な本文'])->assertForbidden();
                    $this->assertSame($before, $this->boardSnapshot());
                    $this->post(route('qa-board.resolve', $thread))->assertForbidden();
                    $this->assertSame($before, $this->boardSnapshot());
                    $this->post(route('qa-board.unresolve', $thread))->assertForbidden();
                    $this->assertSame($before, $this->boardSnapshot());
                    $this->delete(route('qa-board.destroy', $unanswered))->assertForbidden();
                    $this->assertSame($before, $this->boardSnapshot());
                }
            }
        }
    }

    /** 対象不存在は入力検証より先に404となり、既存行には影響しない。 */
    public function test_missing_question_precedes_invalid_input_with_404(): void
    {
        $thread = QaThread::factory()->create();
        QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $before = $this->boardSnapshot();
        $this->actingAs($thread->user)->patch(route('qa-board.update', (string) Str::ulid()), [])->assertNotFound();
        $this->assertSame($before, $this->boardSnapshot());
    }

    /** 存在する他人の質問は、本文が不正でも403を優先する。 */
    public function test_other_owner_precedes_invalid_input_with_403(): void
    {
        $thread = QaThread::factory()->create();
        QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $other = User::factory()->create();
        $before = $this->boardSnapshot();
        $this->actingAs($other)->patch(route('qa-board.update', $thread), [])->assertForbidden();
        $this->assertSame($before, $this->boardSnapshot());
    }

    /** 本人のWeb入力不正は編集画面へ戻し、親子・関連行を変えない。 */
    public function test_owner_invalid_web_input_returns_errors_without_changes(): void
    {
        $thread = QaThread::factory()->create();
        QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $before = $this->boardSnapshot();
        $form = route('qa-board.edit', $thread);
        $this->actingAs($thread->user)->from($form)->patch(route('qa-board.update', $thread), [])
            ->assertRedirect($form)->assertSessionHasErrors(['title', 'body']);
        $this->assertSame($before, $this->boardSnapshot());
    }

    /** 本人のJSON入力不正は403や404ではなく422となる。 */
    public function test_owner_invalid_json_input_returns_422_without_changes(): void
    {
        $thread = QaThread::factory()->create();
        QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $before = $this->boardSnapshot();
        $this->actingAs($thread->user)->patchJson(route('qa-board.update', $thread), [])
            ->assertStatus(422)->assertJsonValidationErrors(['title', 'body']);
        $this->assertSame($before, $this->boardSnapshot());
    }

    public function test_admin_can_view_unpublished_questions_and_delete_replies_but_not_post(): void
    {
        $thread = QaThread::factory()->create(['certification_id' => Certification::factory()->archived()]);
        $reply = QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $this->actingAs(User::factory()->create())->get(route('qa-board.show', $thread))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.qa-board.index'))->assertOk()->assertSee($thread->title);
        $this->get(route('admin.qa-board.show', $thread))->assertOk();
        $this->post(route('qa-board.replies.store', $thread), ['body' => '回答'])->assertForbidden();
        $this->patch(route('qa-board.update', $thread), ['title' => '変更', 'body' => '本文'])->assertForbidden();
        $this->post(route('qa-board.resolve', $thread))->assertForbidden();
        $this->delete(route('admin.qa-board.replies.destroy', [$thread, $reply]))->assertRedirect(route('admin.qa-board.show', $thread));
        $this->assertDatabaseMissing('qa_replies', ['id' => $reply->id]);
    }

    public function test_index_scopes_before_pagination_and_preserves_filters_and_ties(): void
    {
        $student = User::factory()->create();
        $certification = Certification::factory()->published()->create();
        // 新しい日時の行を先に生成し、IDだけの並べ替えでは期待順にならなくする。
        $newer = QaThread::factory()->count(20)->create([
            'certification_id' => $certification->id, 'user_id' => $student->id,
            'created_at' => now()->subHour(), 'body' => '検索対象100%の本文',
        ]);
        $older = QaThread::factory()->count(3)->create([
            'certification_id' => $certification->id, 'user_id' => $student->id,
            'created_at' => now()->subDay(), 'body' => '検索対象100%の本文',
        ]);
        QaThread::factory()->count(21)->create(['certification_id' => $certification->id, 'body' => '検索対象100Xの本文']);
        QaThread::factory()->create(['certification_id' => $certification->id, 'title' => '100%を含むタイトルだけ', 'body' => '本文は対象外']);
        $resolved = QaThread::factory()->count(2)->create([
            'certification_id' => $certification->id, 'body' => '検索対象100%の本文',
            'status' => QaThreadStatus::Resolved, 'resolved_at' => now(),
        ]);
        QaThread::factory()->create(['body' => '別資格の100%の本文']);
        $expected = $newer->pluck('id')->sortDesc()->values()->merge($older->pluck('id')->sortDesc()->values())->all();
        $filters = ['certification_id' => $certification->id, 'status' => 'unresolved', 'keyword' => '100%'];
        $first = $this->actingAs($student)->get(route('qa-board.index', $filters))->assertOk();
        $this->assertQuestionPage($first, array_slice($expected, 0, 20), 23);
        $next = $this->nextPageUrl($first);
        parse_str((string) parse_url($next, PHP_URL_QUERY), $query);
        foreach ($filters as $key => $value) {
            $this->assertSame($value, $query[$key] ?? null);
        }
        // テスト側で条件を付け直さず、実際のHTMLのリンクだけを辿る。
        $this->assertQuestionPage($this->get($next)->assertOk(), array_slice($expected, 20), 23);
        $resolvedPage = $this->get(route('qa-board.index', array_replace($filters, ['status' => 'resolved'])))->assertOk();
        $this->assertSame($resolved->pluck('id')->sort()->values()->all(), $resolvedPage->viewData('threads')->pluck('id')->sort()->values()->all());
        $this->assertSame(2, $resolvedPage->viewData('threads')->total());
    }

    /** 資格指定なしでも学生には全公開資格だけをページ分割前に残す。 */
    public function test_student_unfiltered_index_excludes_draft_and_archived_certifications(): void
    {
        $student = User::factory()->create();
        $publicA = Certification::factory()->published()->create();
        $publicB = Certification::factory()->published()->create();
        $emptyPublic = Certification::factory()->published()->create();
        $draft = Certification::factory()->draft()->create();
        $archived = Certification::factory()->archived()->create();
        $time = now()->startOfDay();
        $allowed = QaThread::factory()->count(12)->create(['certification_id' => $publicA->id, 'created_at' => $time])
            ->merge(QaThread::factory()->count(11)->create(['certification_id' => $publicB->id, 'created_at' => $time]));
        foreach ([$draft, $archived] as $hidden) {
            QaThread::factory()->count(21)->create(['certification_id' => $hidden->id, 'created_at' => now()]);
        }
        $expected = $allowed->pluck('id')->sortDesc()->values()->all();
        $first = $this->actingAs($student)->get(route('qa-board.index'))->assertOk();
        $this->assertQuestionPage($first, array_slice($expected, 0, 20), 23);
        $this->assertCertificationCandidates($first, [$publicA->id, $publicB->id, $emptyPublic->id]);
        $second = $this->get($this->nextPageUrl($first))->assertOk();
        $this->assertQuestionPage($second, array_slice($expected, 20), 23);
        $this->assertCertificationCandidates($second, [$publicA->id, $publicB->id, $emptyPublic->id]);
    }

    /** コーチの一覧では担当外・解除済み・非公開の資格を混入させない。 */
    public function test_coach_unfiltered_index_only_contains_active_public_assignments(): void
    {
        $coach = User::factory()->coach()->create();
        $publicA = Certification::factory()->published()->create();
        $publicB = Certification::factory()->published()->create();
        $emptyAssigned = Certification::factory()->published()->create();
        $outside = Certification::factory()->published()->create();
        $revoked = Certification::factory()->published()->create();
        $archived = Certification::factory()->archived()->create();
        $draft = Certification::factory()->draft()->create();
        foreach ([$publicA, $publicB, $emptyAssigned, $archived, $draft] as $certification) {
            CertificationCoachAssignment::factory()->create(['user_id' => $coach->id, 'certification_id' => $certification->id]);
        }
        CertificationCoachAssignment::factory()->unassigned()->create(['user_id' => $coach->id, 'certification_id' => $revoked->id]);
        $time = now()->startOfDay();
        $allowed = QaThread::factory()->count(12)->create(['certification_id' => $publicA->id, 'created_at' => $time])
            ->merge(QaThread::factory()->count(11)->create(['certification_id' => $publicB->id, 'created_at' => $time]));
        foreach ([$outside, $revoked, $archived, $draft] as $hidden) {
            QaThread::factory()->count(21)->create(['certification_id' => $hidden->id, 'created_at' => now()]);
        }
        $expected = $allowed->pluck('id')->sortDesc()->values()->all();
        $first = $this->actingAs($coach)->get(route('qa-board.index'))->assertOk();
        $this->assertQuestionPage($first, array_slice($expected, 0, 20), 23);
        $this->assertCertificationCandidates($first, [$publicA->id, $publicB->id, $emptyAssigned->id]);
        $second = $this->get($this->nextPageUrl($first))->assertOk();
        $this->assertQuestionPage($second, array_slice($expected, 20), 23);
        $this->assertCertificationCandidates($second, [$publicA->id, $publicB->id, $emptyAssigned->id]);
    }

    public function test_invalid_filter_is_safe_and_unicode_whitespace_search_is_empty(): void
    {
        $this->actingAs(User::factory()->create());
        foreach ([['status' => 'bad'], ['keyword' => ['bad']], ['keyword' => str_repeat('語', 101)], ['certification_id' => 'bad']] as $filter) {
            $this->get(route('qa-board.index', $filter))->assertRedirect(route('qa-board.index'))->assertSessionHas('error');
        }
        $this->get(route('qa-board.index', ['keyword' => '　 ']))->assertOk()->assertViewHas('filters', fn ($filters) => $filters['keyword'] === '');
    }

    public function test_required_unicode_whitespace_and_length_boundaries_are_validated(): void
    {
        $student = User::factory()->create();
        $certification = Certification::factory()->published()->create();
        $this->actingAs($student);
        $valid = ['certification_id' => $certification->id, 'title' => 'タイトル', 'body' => '本文'];
        foreach (['', ' ', '　', "\t\n　"] as $empty) {
            $this->post(route('qa-board.store'), array_replace($valid, ['title' => $empty, 'body' => $empty]))->assertSessionHasErrors(['title', 'body']);
        }
        $this->post(route('qa-board.store'), array_replace($valid, ['title' => str_repeat('題', 201), 'body' => str_repeat('文', 5001)]))->assertSessionHasErrors(['title', 'body']);
        $this->post(route('qa-board.store'), array_replace($valid, ['title' => str_repeat('題', 200), 'body' => str_repeat('文', 5000)]))->assertRedirect();
        $this->assertDatabaseCount('qa_threads', 1);
        $thread = QaThread::sole();
        $this->post(route('qa-board.replies.store', $thread), ['body' => '　'])->assertSessionHasErrors('body');
        $this->post(route('qa-board.replies.store', $thread), ['body' => str_repeat('文', 5001)])->assertSessionHasErrors('body');
        $this->post(route('qa-board.replies.store', $thread), ['body' => str_repeat('文', 5000)])->assertRedirect();
    }

    /** 作成エラー後の画面でも、不正な配列を文字列欄へ渡さない。 */
    public function test_array_inputs_are_safe_when_redisplaying_question_create(): void
    {
        $this->actingAs(User::factory()->create());
        $certification = Certification::factory()->published()->create();
        $form = route('qa-board.create');
        $valid = ['certification_id' => $certification->id, 'title' => '保持するタイトル', 'body' => '保持する本文'];

        foreach (['title', 'body', 'certification_id'] as $field) {
            $payload = array_replace($valid, [$field => ['不正な配列']]);
            $response = $this->from($form)->post(route('qa-board.store'), $payload)
                ->assertRedirect($form)->assertSessionHasErrors($field)
                ->assertSessionHasInput($field, '');

            foreach ($valid as $key => $value) {
                if ($key !== $field) {
                    $response->assertSessionHasInput($key, $value);
                }
            }

            $message = session('errors')->first($field);
            $this->assertMatchesRegularExpression('/[ぁ-んァ-ヶ一-龠]/u', $message);
            $rendered = $this->get($form)->assertOk()->assertSee($message);
            foreach ($valid as $key => $value) {
                $this->assertFormValue($rendered, $key, $key === $field ? '' : $value);
            }
            $this->assertDatabaseCount('qa_threads', 0);
        }
    }

    /** 質問編集の不正本文は空欄で再表示し、DBの本文は変更しない。 */
    public function test_array_body_is_safe_when_redisplaying_question_edit(): void
    {
        $thread = QaThread::factory()->create();
        $before = $thread->fresh()->getRawOriginal();
        $form = route('qa-board.edit', $thread);
        $this->actingAs($thread->user)->from($form)
            ->patch(route('qa-board.update', $thread), ['title' => '再表示するタイトル', 'body' => ['不正な配列']])
            ->assertRedirect($form)->assertSessionHasErrors('body')
            ->assertSessionHasInput('title', '再表示するタイトル')->assertSessionHasInput('body', '');
        $message = session('errors')->first('body');
        $rendered = $this->get($form)->assertOk()->assertSee($message);
        $this->assertMatchesRegularExpression('/[ぁ-んァ-ヶ一-龠]/u', $message);
        $this->assertFormValue($rendered, 'title', '再表示するタイトル');
        $this->assertFormValue($rendered, 'body', '');
        $this->assertSame($before, $thread->fresh()->getRawOriginal());
    }

    /** 回答投稿エラー後も質問詳細を表示でき、回答を作らない。 */
    public function test_array_body_is_safe_when_redisplaying_reply_create(): void
    {
        $thread = QaThread::factory()->create();
        $form = route('qa-board.show', $thread);
        $this->actingAs($thread->user)->from($form)
            ->post(route('qa-board.replies.store', $thread), ['body' => ['不正な配列']])
            ->assertRedirect($form)->assertSessionHasErrors('body')->assertSessionHasInput('body', '');
        $message = session('errors')->first('body');
        $rendered = $this->get($form)->assertOk()->assertSee($message);
        $this->assertMatchesRegularExpression('/[ぁ-んァ-ヶ一-龠]/u', $message);
        $this->assertFormValue($rendered, 'body', '');
        $this->assertDatabaseCount('qa_replies', 0);
    }

    /** 回答編集エラー後も画面を表示でき、保存値を変更しない。 */
    public function test_array_body_is_safe_when_redisplaying_reply_edit(): void
    {
        $thread = QaThread::factory()->create();
        $reply = QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $before = $reply->fresh()->getRawOriginal();
        $form = route('qa-board.replies.edit', [$thread, $reply]);
        $this->actingAs($reply->user)->from($form)
            ->patch(route('qa-board.replies.update', [$thread, $reply]), ['body' => ['不正な配列']])
            ->assertRedirect($form)->assertSessionHasErrors('body')->assertSessionHasInput('body', '');
        $message = session('errors')->first('body');
        $rendered = $this->get($form)->assertOk()->assertSee($message);
        $this->assertMatchesRegularExpression('/[ぁ-んァ-ヶ一-龠]/u', $message);
        $this->assertFormValue($rendered, 'body', '');
        $this->assertSame($before, $reply->fresh()->getRawOriginal());
    }

    /** Web経路のJSON入力エラーは標準の422応答を維持する。 */
    public function test_array_json_input_keeps_standard_validation_response(): void
    {
        $certification = Certification::factory()->published()->create();
        $this->actingAs(User::factory()->create())->postJson(route('qa-board.store'), [
            'certification_id' => $certification->id, 'title' => 'タイトル', 'body' => ['不正な配列'],
        ])->assertStatus(422)->assertJsonValidationErrors('body');
        $this->assertDatabaseCount('qa_threads', 0);
    }

    public function test_empty_candidates_display_guidance_and_do_not_save(): void
    {
        $this->actingAs(User::factory()->create());
        // 現在のレスポンス内の案内を検証し、now()の次リクエストへの保持を要求しない。
        $this->get(route('qa-board.create'))->assertOk()
            ->assertViewHas('certifications', fn ($certifications) => $certifications->isEmpty())
            ->assertSee('現在質問を投稿できる公開中の資格はありません。');
        $this->post(route('qa-board.store'), ['title' => '質問', 'body' => '本文'])
            ->assertSessionHasErrors('certification_id');
        $this->assertDatabaseCount('qa_threads', 0);
    }

    /** 案内表示とは独立して、不正・非公開の資格への保存を拒否する。 */
    public function test_missing_or_unpublished_certification_does_not_save(): void
    {
        $this->actingAs(User::factory()->create());
        foreach ([null, 'bad', (string) Str::ulid(), Certification::factory()->draft()->create()->id, Certification::factory()->archived()->create()->id] as $id) {
            $this->post(route('qa-board.store'), ['certification_id' => $id, 'title' => '質問', 'body' => '本文'])->assertSessionHasErrors('certification_id');
            $this->assertDatabaseCount('qa_threads', 0);
        }
        $this->assertDatabaseCount('qa_threads', 0);
    }

    public function test_list_relation_queries_do_not_grow_with_question_count(): void
    {
        $student = User::factory()->create();
        $certification = Certification::factory()->published()->create();
        QaThread::factory()->create(['user_id' => $student->id, 'certification_id' => $certification->id]);
        $measure = function () use ($student): int {
            DB::enableQueryLog();
            DB::flushQueryLog();
            $data = app(IndexAction::class)($student, []);
            foreach ($data['threads'] as $thread) {
                $thread->user?->name;
                $thread->certification?->name;
                $thread->replies_count;
            }
            $count = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $count;
        };
        $one = $measure();
        QaThread::factory()->count(15)->create(['user_id' => $student->id, 'certification_id' => $certification->id]);
        $this->assertSame($one, $measure());
    }

    public function test_seeder_repeat_preserves_edited_questions_and_deleted_answers(): void
    {
        $student = User::factory()->create(['email' => 'student@certify-lms.test']);
        $public = Certification::factory()->published()->count(2)->create();
        $hidden = Certification::factory()->archived()->create();
        $this->seed(QaBoardSeeder::class);
        $initialCount = QaThread::count();
        $this->assertGreaterThan(0, $initialCount);
        $this->assertSame(0, QaThread::where('certification_id', $hidden->id)->count());
        foreach ($public as $certification) {
            $threads = QaThread::where('certification_id', $certification->id)->withCount('replies')->get();
            $this->assertNotEmpty($threads);
            $this->assertSame([$student->id], $threads->pluck('user_id')->unique()->values()->all());
            $this->assertSame(['resolved', 'unresolved'], $threads->map(fn ($thread) => $thread->status->value)->unique()->sort()->values()->all());
            $this->assertTrue($threads->contains(fn ($thread) => $thread->replies_count === 0));
            $this->assertTrue($threads->contains(fn ($thread) => $thread->replies_count > 1));
            $this->assertGreaterThan(1, $threads->pluck('created_at')->unique()->count());
        }
        $thread = QaThread::whereHas('replies')->firstOrFail();
        $thread->update(['title' => '利用者が変更したタイトル']);
        $replyCount = QaReply::count();
        $deleted = $thread->replies()->firstOrFail();
        $deleted->delete();
        $userReply = QaReply::factory()->create(['qa_thread_id' => $thread->id, 'user_id' => $student->id]);
        $before = $this->boardSnapshot();
        $this->seed(QaBoardSeeder::class);
        $this->assertSame($initialCount, QaThread::count());
        $this->assertSame($before, $this->boardSnapshot());
        $this->assertSame('利用者が変更したタイトル', $thread->fresh()->title);
        $this->assertSame($replyCount, QaReply::count());
        $this->assertDatabaseMissing('qa_replies', ['id' => $deleted->id]);
        $this->assertDatabaseHas('qa_replies', ['id' => $userReply->id]);
        $this->assertTrue(QaThread::where('status', QaThreadStatus::Open)->exists());
        $this->assertTrue(QaThread::where('status', QaThreadStatus::Resolved)->exists());
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('qa-board.index'))->assertRedirect(route('login'));
    }

    /** 回答作成の主体と親質問は、偽装入力ではなく認証とURLから決める。 */
    public function test_reply_create_ignores_spoofed_user_and_parent(): void
    {
        $thread = QaThread::factory()->create();
        $other = QaThread::factory()->create();
        $student = User::factory()->create();
        $parentBefore = $thread->fresh()->getRawOriginal();
        $otherBefore = $other->fresh()->getRawOriginal();
        $this->actingAs($student)->post(route('qa-board.replies.store', $thread), [
            'body' => '主体を検証する回答', 'user_id' => $other->user_id, 'qa_thread_id' => $other->id,
        ])->assertRedirect(route('qa-board.show', $thread));
        $reply = QaReply::sole();
        $this->assertSame($student->id, $reply->user_id);
        $this->assertSame($thread->id, $reply->qa_thread_id);
        $this->assertSame('主体を検証する回答', $reply->body);
        $this->assertSame($parentBefore, $thread->fresh()->getRawOriginal());
        $this->assertSame($otherBefore, $other->fresh()->getRawOriginal());
        $this->get(route('qa-board.show', $thread))->assertOk()->assertSee('主体を検証する回答');
    }

    /** 回答更新で投稿者・親質問を差し替えられないことを確認する。 */
    public function test_reply_update_ignores_spoofed_user_and_parent(): void
    {
        $thread = QaThread::factory()->create();
        $other = QaThread::factory()->create();
        $reply = QaReply::factory()->create(['qa_thread_id' => $thread->id]);
        $parentBefore = $thread->fresh()->getRawOriginal();
        $otherBefore = $other->fresh()->getRawOriginal();
        $this->actingAs($reply->user)->patch(route('qa-board.replies.update', [$thread, $reply]), [
            'body' => '更新の主体を検証する回答', 'user_id' => $other->user_id, 'qa_thread_id' => $other->id,
        ])->assertRedirect(route('qa-board.show', $thread));
        $saved = $reply->fresh();
        $this->assertSame($reply->user_id, $saved->user_id);
        $this->assertSame($thread->id, $saved->qa_thread_id);
        $this->assertSame('更新の主体を検証する回答', $saved->body);
        $this->assertSame($parentBefore, $thread->fresh()->getRawOriginal());
        $this->assertSame($otherBefore, $other->fresh()->getRawOriginal());
        $this->get(route('qa-board.show', $thread))->assertOk()->assertSee('更新の主体を検証する回答');
    }

    /** 一覧の回答数を実数で比較し、0件・複数件・別資格の集計を区別する。 */
    public function test_index_reply_counts_match_each_question(): void
    {
        $student = User::factory()->create();
        $certification = Certification::factory()->published()->create();
        $expected = [];
        foreach ([0, 2, 5] as $count) {
            $thread = QaThread::factory()->create(['certification_id' => $certification->id]);
            QaReply::factory()->count($count)->create(['qa_thread_id' => $thread->id]);
            $expected[$thread->id] = $count;
        }
        $unrelated = QaThread::factory()->create();
        QaReply::factory()->count(8)->create(['qa_thread_id' => $unrelated->id]);
        $response = $this->actingAs($student)->get(route('qa-board.index', ['certification_id' => $certification->id]))->assertOk();
        $page = $response->viewData('threads');
        $this->assertSame(3, $page->total());
        $actual = $page->getCollection()->keyBy('id');
        foreach ($expected as $id => $count) {
            $this->assertSame($count, $actual->get($id)->replies_count);
        }
    }

    /** CASCADE実行後の実SQL例外でも、親質問と配下回答がrollbackされる。 */
    public function test_database_failure_rolls_back_question_and_cascaded_replies(): void
    {
        $thread = QaThread::factory()->create();
        QaReply::factory()->count(2)->create(['qa_thread_id' => $thread->id]);
        $admin = User::factory()->admin()->create();
        $before = $this->boardSnapshot();
        $dispatcher = QaThread::getEventDispatcher();
        QaThread::setEventDispatcher(clone $dispatcher);

        try {
            QaThread::deleted(function (QaThread $deleted) use ($thread): void {
                if ($deleted->id === $thread->id) {
                    $this->assertFalse(DB::table('qa_threads')->where('id', $thread->id)->exists());
                    $this->assertSame(0, DB::table('qa_replies')->where('qa_thread_id', $thread->id)->count());
                    DB::statement("SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'QA rollback injection'");
                }
            });
            $this->withoutExceptionHandling();
            try {
                $this->actingAs($admin)->delete(route('admin.qa-board.destroy', $thread));
                $this->fail('意図したSQL例外が発生していません。');
            } catch (QueryException $exception) {
                $this->assertStringContainsString('QA rollback injection', $exception->getMessage());
            }
            $this->assertSame($before, $this->boardSnapshot());
        } finally {
            QaThread::setEventDispatcher($dispatcher);
            $this->withExceptionHandling();
        }
    }

    /** INSERT後の実SQL例外で回答が残らず、親・関連行も変わらない。 */
    public function test_database_failure_rolls_back_inserted_reply(): void
    {
        $thread = QaThread::factory()->create();
        $before = $this->boardSnapshot();
        $dispatcher = QaReply::getEventDispatcher();
        QaReply::setEventDispatcher(clone $dispatcher);

        try {
            QaReply::created(function (QaReply $reply) use ($thread): void {
                if ($reply->qa_thread_id === $thread->id) {
                    $this->assertTrue(DB::table('qa_replies')->where('id', $reply->id)->exists());
                    DB::statement("SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'QA rollback injection'");
                }
            });
            $this->withoutExceptionHandling();
            try {
                $this->actingAs($thread->user)->post(route('qa-board.replies.store', $thread), ['body' => 'rollbackを確認する回答']);
                $this->fail('意図したSQL例外が発生していません。');
            } catch (QueryException $exception) {
                $this->assertStringContainsString('QA rollback injection', $exception->getMessage());
            }
            $this->assertSame($before, $this->boardSnapshot());
        } finally {
            QaReply::setEventDispatcher($dispatcher);
            $this->withExceptionHandling();
        }
    }

    /** 変更拒否後の親子・資格・担当・利用者状態を、DBの同じ取得条件で比較する。 */
    private function boardSnapshot(): array
    {
        $snapshot = [];
        foreach (['qa_threads', 'qa_replies', 'certifications', 'certification_coach_assignments'] as $table) {
            $snapshot[$table] = DB::table($table)->orderBy('id')->get()->map(fn ($row) => (array) $row)->all();
        }
        $snapshot['users'] = DB::table('users')->select(['id', 'role', 'status'])->orderBy('id')->get()->map(fn ($row) => (array) $row)->all();

        return $snapshot;
    }

    /** レスポンスに含まれる総件数と表示IDを厳密に照合する。 */
    private function assertQuestionPage(TestResponse $response, array $expectedIds, int $total): void
    {
        $page = $response->viewData('threads');
        $this->assertSame($total, $page->total());
        $this->assertSame($expectedIds, $page->getCollection()->modelKeys());
    }

    /** 資格候補の順序ではなく、許可対象の過不足を検証する。 */
    private function assertCertificationCandidates(TestResponse $response, array $expected): void
    {
        $actual = $response->viewData('certifications')->modelKeys();
        sort($expected, SORT_STRING);
        sort($actual, SORT_STRING);
        $this->assertSame($expected, $actual);
    }

    /** 保護対象ファイルを参照せず、実際のレスポンスHTMLを解析する。 */
    private function responseXpath(TestResponse $response): DOMXPath
    {
        $document = new DOMDocument;
        $loaded = $document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent(), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $this->assertTrue($loaded);

        return new DOMXPath($document);
    }

    /** 次ページURLは生成せず、実際のHTMLに存在するリンクを取得する。 */
    private function nextPageUrl(TestResponse $response): string
    {
        foreach ($this->responseXpath($response)->query('//a[@href]') as $anchor) {
            $url = $anchor->getAttribute('href');
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            if (parse_url($url, PHP_URL_PATH) === parse_url(route('qa-board.index'), PHP_URL_PATH) && ($query['page'] ?? null) === '2') {
                return $url;
            }
        }
        $this->fail('レスポンスに2ページ目へのリンクがありません。');
    }

    /** セッションだけでなく、再表示HTMLの実入力値を確認する。 */
    private function assertFormValue(TestResponse $response, string $name, string $expected): void
    {
        $xpath = $this->responseXpath($response);
        $fields = $xpath->query('//*[@name="'.$name.'"]');
        $this->assertCount(1, $fields);
        $field = $fields->item(0);
        $this->assertInstanceOf(DOMElement::class, $field);

        if ($field->tagName === 'textarea') {
            $actual = $field->textContent;
        } elseif ($field->tagName === 'select') {
            $selected = $xpath->query('.//option[@selected]', $field)->item(0) ?? $field->getElementsByTagName('option')->item(0);
            $actual = $selected?->getAttribute('value') ?? '';
        } else {
            $actual = $field->getAttribute('value');
        }
        $this->assertSame($expected, $actual);
    }
}
