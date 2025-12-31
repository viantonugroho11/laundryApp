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
		Schema::create('session_activities', function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->string('session_id', 255)->index();
			$table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
			$table->string('method', 10);
			$table->text('url');
			$table->string('route_name', 255)->nullable();
			$table->string('action', 255)->nullable();
			$table->unsignedSmallInteger('status')->nullable();
			$table->string('ip', 45)->nullable();
			$table->string('user_agent', 255)->nullable();
			$table->json('params')->nullable();
			$table->timestamps();
			$table->index(['user_id', 'created_at']);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('session_activities');
	}
};


