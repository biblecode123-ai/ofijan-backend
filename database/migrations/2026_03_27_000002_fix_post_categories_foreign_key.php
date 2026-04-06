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
        // Drop the existing foreign key that references the old categories table
        Schema::table('post_categories', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        // Add the new foreign key that references the blog_categories table
        Schema::table('post_categories', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('blog_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the foreign key that references blog_categories
        Schema::table('post_categories', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        // Restore the original foreign key that references categories
        Schema::table('post_categories', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }
};
