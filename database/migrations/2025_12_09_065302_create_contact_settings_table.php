<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->string('telegram')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('telegram_link')->nullable();
            $table->text('email_description')->nullable();
            $table->text('telegram_description')->nullable();
            $table->text('whatsapp_description')->nullable();
            $table->timestamps();
        });

        // Добавляем начальные данные
        DB::table('contact_settings')->insert([
            'email' => 'support@kit3d.com',
            'telegram' => '@kit3d_support',
            'whatsapp' => '87772933877',
            'telegram_link' => 'https://t.me/kit3d_support',
            'email_description' => 'Для официальных запросов',
            'telegram_description' => 'Быстрые ответы и помощь',
            'whatsapp_description' => 'Контактная связь',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('contact_settings');
    }
};