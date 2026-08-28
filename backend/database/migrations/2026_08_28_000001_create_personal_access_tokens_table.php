<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sanctum's personal access tokens, adapted for the legacy schema.
 *
 * The stock Sanctum migration declares `tokenable_id` as an unsigned BIGINT.
 * This application's user table (`userm`) has a CHAR primary key (`code`), so the
 * column is declared as a string instead. Two extra columns carry the session
 * context that the legacy app kept in the PHP session: the selected company
 * database and the control level (`gilevel`).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('personal_access_tokens')) {
            return;
        }

        Schema::create('personal_access_tokens', function (Blueprint $table): void {
            $table->id();
            $table->string('tokenable_type');
            $table->string('tokenable_id', 64);
            $table->string('name')->nullable();
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();

            // Session context carried by the token instead of a PHP session.
            $table->string('company_db', 64)->nullable();
            $table->unsignedTinyInteger('control_level')->default(1);
            $table->boolean('readonly')->default(false);
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 512)->nullable();

            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['tokenable_type', 'tokenable_id']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
