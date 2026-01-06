<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // авторизованный
            $table->string('session_id')->nullable()->index(); // гость (для web)
            $table->timestamps();

            $table->unique(['user_id']); // 1 корзина на 1 юзера
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};

