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
        Schema::dropIfExists('team_member_titles');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('team_member_titles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->integer('hierarchy_level')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
};
