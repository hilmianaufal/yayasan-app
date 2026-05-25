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
            Schema::create('foundation_profiles', function (Blueprint $table) {
                $table->id();
                $table->longText('history')->nullable();
                $table->text('vision')->nullable();
                $table->longText('mission')->nullable();
                $table->longText('organization_structure')->nullable();
                $table->longText('legality')->nullable();
                $table->longText('work_program')->nullable();
                $table->longText('leader_greeting')->nullable();
                $table->string('leader_name')->nullable();
                $table->string('leader_position')->nullable();
                $table->string('leader_photo')->nullable();
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foundation_profiles');
    }
};
