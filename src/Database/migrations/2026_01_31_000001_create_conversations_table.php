<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create(config('messengerx.tables.conversations'), function (Blueprint $table) {
            $table->id();
            $table->string('type'); // direct | group
            $table->string('name')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['type']);
            $table->index(['created_by']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('messengerx.tables.conversations'));
    }
};
