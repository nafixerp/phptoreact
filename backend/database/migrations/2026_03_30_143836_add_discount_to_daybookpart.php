<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // `daybookpart` belongs to the legacy schema, not to any migration here, so it is
        // absent on a database that has not had the company dump imported yet. Without
        // this guard `php artisan migrate` fails on a fresh install and in the test suite.
        if (!Schema::hasTable('daybookpart')) {
            return;
        }

        Schema::table('daybookpart', function (Blueprint $table) {
            if (!Schema::hasColumn('daybookpart', 'discount')) {
                $table->decimal('discount', 12, 2)->default(0)->after('taxamt');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('daybookpart')) {
            return;
        }

        Schema::table('daybookpart', function (Blueprint $table) {
            if (Schema::hasColumn('daybookpart', 'discount')) {
                $table->dropColumn('discount');
            }
        });
    }
};
