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
       Schema::create('khatmas', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('reciter_id')->nullable();
        $table->integer('start_surah')->default(1);
        $table->integer('end_surah')->default(114);
        $table->integer('current_surah')->default(1);
        $table->integer('daily_reading')->default(1); // عدد السور يومياً
        $table->date('start_date');
        $table->date('expected_end_date');
        $table->time('reminder_time')->nullable();
        $table->string('status')->default('active');
        $table->timestamps();
       });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khatmas');
    }
};
