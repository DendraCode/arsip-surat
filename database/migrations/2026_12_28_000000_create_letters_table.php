<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $t) {
            $t->id();
            $t->string('type', 10);
            $t->string('number', 100)->unique();
            $t->date('date');
            $t->string('subject', 200);
            $t->string('party', 150);
            $t->string('category', 30);
            $t->string('file')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
