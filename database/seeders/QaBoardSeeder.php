<?php

/** 公開資格ごとに状態・回答数を網羅し、既存入力を上書きせず初期質問を投入する。 */

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CertificationStatus;
use App\Enums\QaThreadStatus;
use App\Models\Certification;
use App\Models\QaReply;
use App\Models\QaThread;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Uid\Ulid;

final class QaBoardSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::query()->where('email', 'student@certify-lms.test')->first();
        $certifications = Certification::query()->where('status', CertificationStatus::Published)->with('coaches')->get();

        if ($student === null || $certifications->isEmpty()) {
            $this->command?->warn('QaBoardSeeder: 固定受講生と公開資格を先に投入してください。');

            return;
        }

        Model::withoutEvents(function () use ($student, $certifications): void {
            Model::unguarded(function () use ($student, $certifications): void {
                foreach ($certifications as $certification) {
                    for ($index = 0; $index < 24; $index++) {
                        DB::transaction(function () use ($student, $certification, $index): void {
                            $id = $this->seedId('question:'.$certification->id.':'.$index);

                            if (QaThread::query()->whereKey($id)->exists()) {
                                return;
                            }

                            $createdAt = now()->subHours(48 - $index);
                            $resolved = $index % 2 === 0;
                            $thread = QaThread::create([
                                'id' => $id,
                                'certification_id' => $certification->id,
                                'user_id' => $student->id,
                                'title' => $certification->name.'の学習相談 '.($index + 1),
                                'body' => '教材の考え方について質問です。具体例を使って理解を深めたいです。',
                                'status' => $resolved ? QaThreadStatus::Resolved : QaThreadStatus::Open,
                                'resolved_at' => $resolved ? $createdAt->copy()->addMinutes(30) : null,
                                'created_at' => $createdAt,
                                'updated_at' => $createdAt,
                            ]);

                            for ($replyIndex = 0; $replyIndex < $index % 3; $replyIndex++) {
                                QaReply::create([
                                    'id' => $this->seedId('reply:'.$id.':'.$replyIndex),
                                    'qa_thread_id' => $id,
                                    'user_id' => $certification->coaches->first()?->id ?? $student->id,
                                    'body' => '具体例を一つずつ確認し、条件と結果の対応を整理しましょう。',
                                    'created_at' => $createdAt->copy()->addMinutes($replyIndex + 1),
                                    'updated_at' => $createdAt->copy()->addMinutes($replyIndex + 1),
                                ]);
                            }
                        });
                    }
                }
            });
        });
    }

    /** 初期データ専用の決定的IDを使い、タイトル変更後も同じ行を識別する。 */
    private function seedId(string $key): string
    {
        return Ulid::fromBinary(substr(hash('sha256', 'certify-lms:qa-board:'.$key, true), 0, 16))->toBase32();
    }
}
