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
        Schema::table('hero_slides', function (Blueprint $table) {
            if (!Schema::hasColumn('hero_slides', 'title')) {
                $table->string('title')->after('id');
            }

            if (!Schema::hasColumn('hero_slides', 'subtitle')) {
                $table->text('subtitle')->nullable()->after('title');
            }

            if (!Schema::hasColumn('hero_slides', 'button_text')) {
                $table->string('button_text')->nullable()->after('subtitle');
            }

            if (!Schema::hasColumn('hero_slides', 'button_link')) {
                $table->string('button_link')->nullable()->after('button_text');
            }

            if (!Schema::hasColumn('hero_slides', 'image')) {
                $table->string('image')->after('button_link');
            }

            if (!Schema::hasColumn('hero_slides', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            //
        });
    }
};
