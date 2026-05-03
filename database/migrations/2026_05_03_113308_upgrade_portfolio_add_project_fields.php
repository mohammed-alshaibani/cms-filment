<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->json('sector')->nullable()->after('client_name');
            $table->json('result_summary')->nullable()->after('sector');
            $table->json('full_content')->nullable()->after('result_summary');
            $table->string('featured_image')->nullable()->after('full_content');
            $table->json('gallery')->nullable()->after('featured_image');
        });
    }
    public function down(): void {
        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->dropColumn(['sector', 'result_summary', 'full_content', 'featured_image', 'gallery']);
        });
    }
};
