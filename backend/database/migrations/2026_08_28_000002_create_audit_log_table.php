<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Structured audit trail (§31).
 *
 * The legacy `delpart` table already records *that* something was edited or cancelled,
 * but only as a free-text sentence — it has no before/after values. `delpart` keeps
 * working exactly as it does today; this table sits alongside it and adds the old and
 * new values, so nothing in the existing reporting changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('audit_log')) {
            return;
        }

        Schema::create('audit_log', function (Blueprint $table): void {
            $table->bigIncrements('id');

            $table->string('module', 60);              // e.g. "Item Group", "Sales Bill"
            $table->string('action', 20);              // create | update | delete | cancel | approve | post
            $table->string('table_name', 64)->nullable();
            $table->string('record_key', 64)->nullable();   // primary key of the affected row
            $table->decimal('slno', 12, 0)->nullable();     // transaction serial, when applicable
            $table->string('document_no', 40)->nullable();

            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('note')->nullable();

            $table->string('user_code', 32)->nullable();
            $table->string('user_name', 60)->nullable();
            $table->string('company_db', 64)->nullable();
            $table->unsignedTinyInteger('control_level')->default(1);
            $table->string('ip', 45)->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(['table_name', 'record_key']);
            $table->index(['module', 'action']);
            $table->index('slno');
            $table->index('created_at');
            $table->index('user_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_log');
    }
};
