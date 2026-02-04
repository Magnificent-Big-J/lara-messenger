<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table(config('messengerx.tables.conversations'), function (Blueprint $table) {
            $table->string('direct_key')->nullable()->unique()->after('type');
        });

        Schema::table(config('messengerx.tables.conversation_members'), function (Blueprint $table) {
            $table->foreign('conversation_id')
                ->references('id')
                ->on(config('messengerx.tables.conversations'))
                ->cascadeOnDelete();
        });

        Schema::table(config('messengerx.tables.messages'), function (Blueprint $table) {
            $table->foreign('conversation_id')
                ->references('id')
                ->on(config('messengerx.tables.conversations'))
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table(config('messengerx.tables.messages'), function (Blueprint $table) {
            $table->dropForeign(['conversation_id']);
        });

        Schema::table(config('messengerx.tables.conversation_members'), function (Blueprint $table) {
            $table->dropForeign(['conversation_id']);
        });

        Schema::table(config('messengerx.tables.conversations'), function (Blueprint $table) {
            $table->dropUnique(['direct_key']);
            $table->dropColumn('direct_key');
        });
    }
};
