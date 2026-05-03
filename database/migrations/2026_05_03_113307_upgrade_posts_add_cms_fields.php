<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('image')->nullable()->after('slug');
            $table->boolean('is_published')->default(false)->after('image');
            $table->json('seo_description')->nullable()->after('is_published');
        });
    }
    public function down(): void {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['image', 'is_published', 'seo_description']);
        });
    }
};
