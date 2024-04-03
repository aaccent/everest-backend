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
        Schema::create('notification.sms', function (Blueprint $table) {
            $table->id();
            $table->string('phone');
            $table->text('message');
            $table->foreignId('user_id')->nullable()->constrained('account.users')->nullOnDelete();
            $table->string('sms_system');
            $table->integer('code');
            $table->string('response_message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::dropIfExists('notification.sms');
        }
    }
};
