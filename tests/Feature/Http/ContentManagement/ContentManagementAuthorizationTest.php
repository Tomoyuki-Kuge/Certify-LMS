<?php

declare(strict_types=1);

/**
 * B-B-01の全教材管理経路で担当資格・ロール別の認可と拒否後の保存値を検証する。
 */

namespace Tests\Feature\Http\ContentManagement;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\Certification;
use App\Models\Chapter;
use App\Models\Part;
use App\Models\Section;
use App\Models\SectionImage;
use App\Models\SectionQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\Support\ContentTestHelpers;
use Tests\TestCase;

/**
 * T-10-01〜03に対応し、実際のHTTP入口からPolicyと保存範囲を確認する。
 */
class ContentManagementAuthorizationTest extends TestCase
{
    use ContentTestHelpers, RefreshDatabase;

    /**
     * 既存の全管理ルートを、許可される利用者と拒否される利用者で独立して検証する。
     *
     * @dataProvider managementRoutes
     */
    public function test_management_routes_respect_assignment(string $route, string $method, string $parent, string $actor): void
    {
        Storage::fake('public');
        $context = $this->makeContext($route);
        $coach = User::factory()->coach()->create();
        $this->assignCoach($coach, $actor === 'outside' ? Certification::factory()->create() : $context['certification']);

        if ($actor !== 'guest') {
            $user = match ($actor) {
                'admin' => User::factory()->admin()->create(),
                'student' => User::factory()->student()->create(),
                default => $coach,
            };
            $this->actingAs($user);
        }

        $before = $this->snapshot();
        $response = $this->json($method, route('admin.'.$route, $context[$parent]), $this->payload($route, $context));

        if (in_array($actor, ['outside', 'student', 'guest'], true)) {
            $response->assertStatus($actor === 'guest' ? 401 : 403);
            $this->assertSame($before, $this->snapshot(), '拒否後も教材と画像ファイルを変更しない');

            return;
        }

        $this->assertSuccessfulOperation($response, $route, $context);
    }

    /**
     * 37経路それぞれで、担当・担当外・管理者・受講生・未認証を確認する。
     */
    public static function managementRoutes(): iterable
    {
        $routes = [
            'certifications.parts.index' => ['GET', 'certification'],
            'certifications.parts.store' => ['POST', 'certification'],
            'certifications.parts.reorder' => ['PATCH', 'certification'],
            'parts.show' => ['GET', 'part'],
            'parts.update' => ['PATCH', 'part'],
            'parts.destroy' => ['DELETE', 'part'],
            'parts.publish' => ['POST', 'part'],
            'parts.unpublish' => ['POST', 'part'],
            'parts.chapters.store' => ['POST', 'part'],
            'parts.chapters.reorder' => ['PATCH', 'part'],
            'chapters.show' => ['GET', 'chapter'],
            'chapters.update' => ['PATCH', 'chapter'],
            'chapters.destroy' => ['DELETE', 'chapter'],
            'chapters.publish' => ['POST', 'chapter'],
            'chapters.unpublish' => ['POST', 'chapter'],
            'chapters.sections.store' => ['POST', 'chapter'],
            'chapters.sections.reorder' => ['PATCH', 'chapter'],
            'sections.show' => ['GET', 'section'],
            'sections.update' => ['PATCH', 'section'],
            'sections.destroy' => ['DELETE', 'section'],
            'sections.publish' => ['POST', 'section'],
            'sections.unpublish' => ['POST', 'section'],
            'sections.preview' => ['POST', 'section'],
            'sections.images.store' => ['POST', 'section'],
            'section-images.destroy' => ['DELETE', 'image'],
            'certifications.question-categories.index' => ['GET', 'certification'],
            'certifications.question-categories.store' => ['POST', 'certification'],
            'question-categories.update' => ['PATCH', 'category'],
            'question-categories.destroy' => ['DELETE', 'unusedCategory'],
            'sections.questions.index' => ['GET', 'section'],
            'sections.questions.create' => ['GET', 'section'],
            'sections.questions.store' => ['POST', 'section'],
            'section-questions.show' => ['GET', 'question'],
            'section-questions.update' => ['PATCH', 'question'],
            'section-questions.destroy' => ['DELETE', 'question'],
            'section-questions.publish' => ['POST', 'question'],
            'section-questions.unpublish' => ['POST', 'question'],
        ];

        foreach ($routes as $route => [$method, $parent]) {
            foreach (['assigned', 'outside', 'admin', 'student', 'guest'] as $actor) {
                yield $route.' '.$actor => [$route, $method, $parent, $actor];
            }
        }
    }

    /**
     * テスト時のCSRF省略だけを外し、実際の既存JSON経路でトークン検証を通す。
     *
     * @dataProvider jsonRoutes
     */
    public function test_json_routes_require_csrf(string $route, string $method, string $parent): void
    {
        Storage::fake('public');
        $context = $this->makeContext($route);
        $coach = User::factory()->coach()->create();
        $this->assignCoach($coach, $context['certification']);
        $this->actingAs($coach)->withSession(['_token' => 'content-csrf-token']);
        $this->app->bind(VerifyCsrfToken::class, function ($app) {
            return new class($app, $app['encrypter']) extends VerifyCsrfToken
            {
                /** テスト環境でもトークン照合を実行する。 */
                protected function runningUnitTests(): bool
                {
                    return false;
                }
            };
        });

        $before = $this->snapshot();
        $url = route('admin.'.$route, $context[$parent]);
        $this->json($method, $url, $this->payload($route, $context))->assertStatus(419);
        $this->assertSame($before, $this->snapshot());
        $this->json($method, $url, $this->payload($route, $context), ['X-CSRF-TOKEN' => 'invalid'])->assertStatus(419);
        $this->assertSame($before, $this->snapshot());
        $response = $this->json($method, $url, $this->payload($route, $context), ['X-CSRF-TOKEN' => 'content-csrf-token']);
        $this->assertSuccessfulOperation($response, $route, $context);
    }

    /** 既存の並べ替え・プレビュー・画像アップロード経路を列挙する。 */
    public static function jsonRoutes(): iterable
    {
        yield ['certifications.parts.reorder', 'PATCH', 'certification'];
        yield ['parts.chapters.reorder', 'PATCH', 'part'];
        yield ['chapters.sections.reorder', 'PATCH', 'chapter'];
        yield ['sections.preview', 'POST', 'section'];
        yield ['sections.images.store', 'POST', 'section'];
    }

    /** 別資格の配下IDを送っても、担当資格側も担当外資格側も更新しない。 */
    public function test_foreign_child_ids_and_categories_are_rejected_without_writes(): void
    {
        Storage::fake('public');
        $context = $this->makeContext('sections.show');
        $foreign = $this->makeContext('sections.show');
        $coach = User::factory()->coach()->create();
        $this->assignCoach($coach, $context['certification']);
        $this->actingAs($coach);
        $before = $this->snapshot();

        foreach ([
            ['certifications.parts.reorder', 'certification', 'part'],
            ['parts.chapters.reorder', 'part', 'chapter'],
            ['chapters.sections.reorder', 'chapter', 'section'],
        ] as [$route, $parent, $child]) {
            foreach ([[$foreign[$child]->id], [$context[$child]->id, $context[$child]->id]] as $ids) {
                $this->patchJson(route('admin.'.$route, $context[$parent]), ['ids' => $ids])->assertStatus(422);
                $this->assertSame($before, $this->snapshot());
            }
        }

        $payload = $this->payload('sections.questions.store', $context);
        $payload['category_id'] = $foreign['category']->id;
        $this->postJson(route('admin.sections.questions.store', $context['section']), $payload)->assertStatus(422);
        $this->assertSame($before, $this->snapshot());
        $this->patchJson(route('admin.section-questions.update', $context['question']), $payload)->assertStatus(422);
        $this->assertSame($before, $this->snapshot());
    }

    /** URLの作成先と認証利用者を、送信された別親ID・管理者IDで変更しない。 */
    public function test_submitted_parent_and_user_ids_do_not_change_creation_scope(): void
    {
        Storage::fake('public');
        $context = $this->makeContext('sections.show');
        $foreign = $this->makeContext('sections.show');
        $coach = User::factory()->coach()->create();
        $admin = User::factory()->admin()->create();
        $this->assignCoach($coach, $context['certification'], $admin);
        $this->actingAs($coach);

        foreach ([
            ['certifications.parts.store', 'certification', 'parts', 'certification_id'],
            ['parts.chapters.store', 'part', 'chapters', 'part_id'],
            ['chapters.sections.store', 'chapter', 'sections', 'chapter_id'],
            ['sections.questions.store', 'section', 'section_questions', 'section_id'],
            ['certifications.question-categories.store', 'certification', 'question_categories', 'certification_id'],
        ] as [$route, $parent, $table, $key]) {
            $payload = $this->payload($route, $context) + [$key => $foreign[$parent]->id, 'user_id' => $admin->id];
            $this->postJson(route('admin.'.$route, $context[$parent]), $payload)->assertRedirect();
            $identity = $table === 'section_questions' ? ['body' => '更新する本文'] : ($table === 'question_categories' ? ['slug' => 'new-category'] : ['title' => '更新する教材']);
            $this->assertDatabaseHas($table, $identity + [$key => $context[$parent]->id]);
            $this->assertDatabaseMissing($table, $identity + [$key => $foreign[$parent]->id]);
        }

        $before = $this->snapshot();
        $this->patchJson(route('admin.sections.update', $foreign['section']), [
            'title' => '更新する教材', 'body' => '更新する本文', 'user_id' => $admin->id,
        ])->assertForbidden();
        $this->assertSame($before, $this->snapshot());
    }

    /** 担当権限を得ても、既存の公開済み削除・参照中マスタ削除の制約を維持する。 */
    public function test_assignment_does_not_bypass_business_guards(): void
    {
        Storage::fake('public');
        $context = $this->makeContext('sections.show');
        $coach = User::factory()->coach()->create();
        $this->assignCoach($coach, $context['certification']);
        $this->actingAs($coach);
        foreach (['part' => 'parts', 'chapter' => 'chapters', 'section' => 'sections'] as $key => $route) {
            $context[$key]->update(['status' => 'published']);
            $before = $this->snapshot();
            $this->deleteJson(route('admin.'.$route.'.destroy', $context[$key]))->assertStatus(409);
            $this->assertSame($before, $this->snapshot());
        }
        $before = $this->snapshot();
        $this->deleteJson(route('admin.question-categories.destroy', $context['category']))->assertStatus(409);
        $this->assertSame($before, $this->snapshot());
    }

    /** 未認証の通常Web画面では既存のログイン導線を維持する。 */
    public function test_guest_html_request_redirects_to_login(): void
    {
        $certification = Certification::factory()->create();
        $this->get(route('admin.certifications.parts.index', $certification))->assertRedirect(route('login'));
    }

    /** 操作可能な状態と親資格が明確な教材階層・画像・演習を用意する。 */
    private function makeContext(string $route): array
    {
        $certification = Certification::factory()->published()->create();
        [$part, $chapter, $section] = $this->makePartChain($certification, 'draft');
        $category = $this->makeCategory($certification);
        $unusedCategory = $this->makeCategory($certification);
        $question = SectionQuestion::factory()->forSection($section)->forCategory($category)->withOptions(2)->create();
        $image = SectionImage::factory()->forSection($section)->create();
        Storage::disk('public')->put($image->path, 'existing-image');

        // 外部キーの削除制約を認可の成否と混同しないよう、階層削除には子のない対象を使う。
        if ($route === 'parts.destroy') {
            $part = Part::factory()->forCertification($certification)->draft()->create();
        } elseif ($route === 'chapters.destroy') {
            $chapter = Chapter::factory()->forPart($part)->draft()->create();
        } elseif ($route === 'sections.destroy') {
            $section = Section::factory()->forChapter($chapter)->draft()->create();
        }

        $context = compact('certification', 'part', 'chapter', 'section', 'category', 'unusedCategory', 'question', 'image');
        if (str_ends_with($route, '.unpublish')) {
            $key = match ($route) {
                'parts.unpublish' => 'part',
                'chapters.unpublish' => 'chapter',
                'sections.unpublish' => 'section',
                default => 'question',
            };
            $context[$key]->update(['status' => 'published', 'published_at' => now()]);
        }

        return $context;
    }

    /** 正常な更新入力を使い、入力エラーによる拒否で認可漏れを隠さない。 */
    private function payload(string $route, array $context): array
    {
        if ($route === 'sections.images.store') {
            return ['file' => UploadedFile::fake()->image('new-image.png')];
        }
        if (str_ends_with($route, '.reorder')) {
            $key = match ($route) {
                'certifications.parts.reorder' => 'part',
                'parts.chapters.reorder' => 'chapter',
                default => 'section',
            };

            return ['ids' => [$context[$key]->id]];
        }
        if (str_contains($route, 'question-categories')) {
            return ['name' => '更新する分野', 'slug' => 'new-category', 'sort_order' => 3];
        }

        return [
            'title' => '更新する教材',
            'body' => '更新する本文',
            'category_id' => $context['category']->id,
            'options' => [
                ['body' => '正答', 'is_correct' => true, 'order' => 0],
                ['body' => '誤答', 'is_correct' => false, 'order' => 1],
            ],
        ];
    }

    /** HTTP成功だけでなく、対象の親・内容・状態の保存結果を確認する。 */
    private function assertSuccessfulOperation(TestResponse $response, string $route, array $context): void
    {
        if ($route === 'sections.images.store') {
            $response->assertCreated()->assertJsonStructure(['url', 'alt_placeholder']);
            $image = SectionImage::where('original_filename', 'new-image.png')->firstOrFail();
            $this->assertSame($context['section']->id, $image->section_id);
            Storage::disk('public')->assertExists($image->path);

            return;
        }
        if ($route === 'section-images.destroy') {
            $response->assertNoContent();
            $this->assertDatabaseMissing('section_images', ['id' => $context['image']->id]);

            return;
        }
        if ($route === 'sections.preview') {
            $response->assertOk();
            $this->assertStringContainsString('更新する本文', $response->json('html'));

            return;
        }
        if (str_ends_with($route, '.show') || str_ends_with($route, '.index') || str_ends_with($route, '.create')) {
            $response->assertOk();

            return;
        }
        $response->assertRedirect()->assertSessionHasNoErrors();
        [$table, $key, $parentColumn, $parentKey] = match (true) {
            str_contains($route, 'question-categories') => ['question_categories', 'category', 'certification_id', 'certification'],
            str_contains($route, 'questions') => ['section_questions', 'question', 'section_id', 'section'],
            str_contains($route, 'sections') => ['sections', 'section', 'chapter_id', 'chapter'],
            str_contains($route, 'chapters') => ['chapters', 'chapter', 'part_id', 'part'],
            default => ['parts', 'part', 'certification_id', 'certification'],
        };

        if (str_ends_with($route, '.store')) {
            $identity = match ($table) {
                'question_categories' => ['slug' => 'new-category'],
                'section_questions' => ['body' => '更新する本文'],
                default => ['title' => '更新する教材'],
            };
            $this->assertDatabaseHas($table, $identity + [$parentColumn => $context[$parentKey]->id]);
        } elseif (str_ends_with($route, '.destroy')) {
            $target = $table === 'question_categories' ? $context['unusedCategory'] : $context[$key];
            $this->assertDatabaseMissing($table, ['id' => $target->id]);
        } else {
            $values = match (true) {
                str_ends_with($route, '.unpublish') => ['status' => 'draft', 'published_at' => $context[$key]->getRawOriginal('published_at')],
                str_ends_with($route, '.publish') => ['status' => 'published'],
                str_ends_with($route, '.reorder') => ['order' => 1],
                $table === 'question_categories' => ['name' => '更新する分野', 'slug' => 'new-category'],
                $table === 'section_questions' => ['body' => '更新する本文'],
                default => ['title' => '更新する教材'],
            };
            $this->assertDatabaseHas($table, ['id' => $context[$key]->id] + $values);
        }
    }

    /** 関連行と日時を含めた保存値・画像内容を拒否前後で比較する。 */
    private function snapshot(): array
    {
        $snapshot = [];
        foreach (['parts', 'chapters', 'sections', 'section_questions', 'section_question_options', 'question_categories', 'section_images'] as $table) {
            $snapshot[$table] = DB::table($table)->orderBy('id')->get()->toJson();
        }
        foreach (Storage::disk('public')->allFiles() as $path) {
            $snapshot['files'][$path] = Storage::disk('public')->get($path);
        }

        return $snapshot;
    }
}
