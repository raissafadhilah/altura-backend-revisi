<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('gunungs', function (Blueprint $table) {
            $table->string('foto_view1')->nullable();
            $table->string('foto_view2')->nullable();
            $table->string('foto_view3')->nullable();
            $table->string('foto_view4')->nullable();
            $table->string('foto_view5')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gunungs', function (Blueprint $table) {
            $table->dropColumn([
                'foto_view1', 'foto_view2', 'foto_view3', 'foto_view4', 'foto_view5'
            ]);
        });
    }
};
