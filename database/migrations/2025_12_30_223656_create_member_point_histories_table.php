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
        Schema::create('member_point_histories', function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->foreignUuid('member_point_id')->constrained('member_points');
            $table->integer('points');
            $table->string('type'); // expire, redeem, add
            $table->string('description');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_point_histories');
    }
};
