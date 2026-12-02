<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('care_notes', function (Blueprint $table) {
            $table->id();
            $table->string('theme_word');
            $table->date('met_on')->nullable();
            $table->date('next_on')->nullable();
            $table->string('counselor');
            $table->boolean('confidential')->default(false);
            $table->unsignedInteger('session_no')->default(0);
            $table->text('care_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('care_notes');
    }
};
