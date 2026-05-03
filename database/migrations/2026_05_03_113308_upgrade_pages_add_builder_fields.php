<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('pages', function (Blueprint $table) {
            $table->json('content_blocks')->nullable()->after('content');
            $table->json('seo_keywords')->nullable()->after('content_blocks');
            $table->boolean('is_published')->default(true)->after('seo_keywords');
        });
    }
    public function down(): void {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['content_blocks', 'seo_keywords', 'is_published']);
        });
    }
};
