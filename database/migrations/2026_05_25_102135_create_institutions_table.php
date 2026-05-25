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
    Schema::create('institutions', function (Blueprint $table) {
        $table->id();

        $table->string('name');
        $table->string('slug')->unique();
        $table->string('type')->nullable();

        $table->text('short_description')->nullable();
        $table->longText('profile')->nullable();
        $table->text('vision')->nullable();
        $table->longText('mission')->nullable();

        $table->longText('featured_programs')->nullable();
        $table->longText('achievements')->nullable();
        $table->longText('activity_schedule')->nullable();

        $table->string('email')->nullable();
        $table->string('phone')->nullable();
        $table->string('whatsapp')->nullable();
        $table->text('address')->nullable();

        $table->string('logo')->nullable();
        $table->string('cover_image')->nullable();

        $table->boolean('is_active')->default(true);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
