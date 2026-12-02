<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('yom_tov_watches', function (Blueprint $table) {
            $table->id();
            $table->string('festival_name');
            $table->date('starts_on')->nullable();
            $table->string('city_name');
            $table->unsignedInteger('days_left')->default(0);
            $table->boolean('ready')->default(false);
            $table->string('menu_gap');
            $table->text('prep')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yom_tov_watches');
    }
};
