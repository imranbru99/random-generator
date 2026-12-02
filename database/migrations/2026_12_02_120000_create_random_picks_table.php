<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('random_picks', function (Blueprint $table) {
            $table->id();
            $table->string('list_name');
            $table->text('options')->nullable();
            $table->string('picked');
            $table->date('on_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('random_picks');
    }
};
