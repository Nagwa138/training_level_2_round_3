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
        Schema::table('products', function (Blueprint $table) {
            // description_ar, description_en
            // title_ar, title_en

            $table->renameColumn('description', 'description_ar');
            $table->longText('description_en')->nullable()->after('description_ar');

            $table->renameColumn('title', 'title_ar');
            $table->string('title_en')->after('title_ar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('description_ar', 'description');

            $table->dropColumn('description_en');

            $table->renameColumn('title_ar', 'title');

            $table->dropColumn('title_en');
        });
    }
};
