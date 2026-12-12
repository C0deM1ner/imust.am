<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tags', function (Blueprint $table) {
            $table->text('summary')->nullable()->after('name');
            $table->longText('body')->nullable()->after('summary');
            $table->text('cta_label')->nullable()->after('body');
            $table->metaFields();
        });
    }

    public function down(): void
    {
        Schema::table('tags', function (Blueprint $table) {
            $table->dropColumn(['summary', 'body', 'cta_label', 'is_indexable', 'meta_title', 'meta_description', 'meta_keywords', 'meta_image']);
        });
    }
};
