<?php

/** 質問と回答の永続化および参照整合性を定義する。 */

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qa_threads', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('certification_id')->constrained()->restrictOnDelete();
            $table->foreignUlid('user_id')->constrained()->restrictOnDelete();
            $table->string('title', 200);
            $table->text('body');
            $table->string('status', 20)->default('unresolved');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index(['created_at', 'id']);
            $table->index(['certification_id', 'status', 'created_at', 'id'], 'qa_threads_cert_status_created_idx');
            $table->index('user_id');
        });

        Schema::create('qa_replies', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('qa_thread_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('user_id')->constrained()->restrictOnDelete();
            $table->text('body');
            $table->timestamps();
            $table->index(['qa_thread_id', 'created_at', 'id']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qa_replies');
        Schema::dropIfExists('qa_threads');
    }
};
