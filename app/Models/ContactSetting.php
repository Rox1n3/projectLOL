<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'telegram',
        'whatsapp',
        'telegram_link',
        'email_description',
        'telegram_description',
        'whatsapp_description',
    ];

    // Получаем единственную запись с контактами
    public static function getContacts()
    {
        return self::first() ?? new self();
    }

    // Генерируем WhatsApp ссылку правильно
    public function getWhatsAppLinkAttribute()
    {
        if (!$this->whatsapp) {
            return '#';
        }
        
        // Убираем все нецифровые символы
        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp);
        
        // Если номер начинается с 8 (для Казахстана/России), меняем на +7
        if (str_starts_with($phone, '8')) {
            $phone = '7' . substr($phone, 1);
        }
        
        // Если номер начинается с 7, добавляем +
        if (str_starts_with($phone, '7')) {
            $phone = '+' . $phone;
        }
        
        return 'https://wa.me/' . $phone;
    }
}