<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lottery_game_matches', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'start_time']);

            $table->timestamp('finished_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lottery_game_matches', function (Blueprint $table) {
            $table->dropColumn('finished_at');

            $table->date('start_date')->nullable();
            $table->time('start_time')->nullable();
        });
    }
};
