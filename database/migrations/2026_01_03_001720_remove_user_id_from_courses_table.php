<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // First: drop the foreign key constraint
            $table->dropForeign(['user_id']);

            // Then: drop the column
            $table->dropColumn('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Re-add the column
            $table->unsignedBigInteger('user_id')->nullable();

            // Re-add the foreign key (optional, but recommended if needed)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }
};
