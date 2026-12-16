
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('account_status')
                ->default('Aktif')
                ->after('role');
        });

        Schema::table('event_committees', function (Blueprint $table) {
            $table->date('assigned_at')->nullable()->after('position');
            $table->text('description')->nullable()->after('assigned_at');
        });
    }

    public function down(): void
    {
        Schema::table('event_committees', function (Blueprint $table) {
            $table->dropColumn(['assigned_at', 'description']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('account_status');
        });
    }
};
