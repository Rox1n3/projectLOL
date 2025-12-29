<?php

namespace App\Http\Controllers;

use App\Models\Model3D;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\ContactSetting;

class AdminController extends Controller
{
    /**
     * Страница информации о системе
     */
    public function info()
    {
        // Проверка на администратора
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Доступ запрещен');
        }
        
        // Функция форматирования байтов
        $formatBytes = function ($bytes, $precision = 2) {
            if ($bytes <= 0) return '0 B';
            
            $units = ['B', 'KB', 'MB', 'GB', 'TB'];
            $base = log($bytes, 1024);
            $floor = floor($base);
            
            return round(pow(1024, $base - $floor), $precision) . ' ' . $units[$floor];
        };
        
        // Основные PHP настройки
        $phpSettings = [
            'PHP Version' => PHP_VERSION,
            'Memory Limit' => ini_get('memory_limit'),
            'Post Max Size' => ini_get('post_max_size'),
            'Upload Max Filesize' => ini_get('upload_max_filesize'),
            'Max Execution Time' => ini_get('max_execution_time') . ' сек',
            'Max Input Time' => ini_get('max_input_time') . ' сек',
            'Max Input Vars' => ini_get('max_input_vars'),
            'File Uploads' => ini_get('file_uploads') ? '✓ Включено' : '✗ Выключено',
            'Upload TMP Dir' => ini_get('upload_tmp_dir') ?: 'Системная',
            'Display Errors' => ini_get('display_errors') ? '✓ Включено' : '✗ Выключено',
        ];
        
        // Laravel информация
        $laravelInfo = [
            'Laravel Version' => app()->version(),
            'Environment' => app()->environment(),
            'Debug Mode' => config('app.debug') ? '✓ Включен' : '✗ Выключен',
            'Timezone' => config('app.timezone'),
            'Locale' => config('app.locale'),
            'URL' => config('app.url'),
            'Maintenance Mode' => app()->isDownForMaintenance() ? '✓ Включен' : '✗ Выключен',
        ];
        
        // Серверная информация
        $serverInfo = [
            'Server Software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
            'Server Name' => $_SERVER['SERVER_NAME'] ?? 'N/A',
            'Server Address' => $_SERVER['SERVER_ADDR'] ?? 'N/A',
            'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'N/A',
            'Remote Address' => $_SERVER['REMOTE_ADDR'] ?? 'N/A',
            'PHP SAPI' => PHP_SAPI,
        ];
        
        // Память
        $memoryInfo = [];
        if (function_exists('memory_get_usage')) {
            $memoryInfo['Current Usage'] = $formatBytes(memory_get_usage(true));
            $memoryInfo['Peak Usage'] = $formatBytes(memory_get_peak_usage(true));
        }
        
        // Дисковое пространство
        $diskInfo = [];
        if (function_exists('disk_free_space')) {
            $root = '/';
            if (disk_free_space($root)) {
                $free = $formatBytes(disk_free_space($root));
                $total = $formatBytes(disk_total_space($root));
                $used = $formatBytes(disk_total_space($root) - disk_free_space($root));
                $percent = round((disk_total_space($root) - disk_free_space($root)) / disk_total_space($root) * 100, 2);
                
                $diskInfo[$root] = [
                    'total' => $total,
                    'used' => $used,
                    'free' => $free,
                    'percent' => $percent,
                ];
            }
        }
        
        return view('models.info', [
            'phpSettings' => $phpSettings,
            'laravelInfo' => $laravelInfo,
            'serverInfo' => $serverInfo,
            'memoryInfo' => $memoryInfo,
            'diskInfo' => $diskInfo,
        ]);
    }

     public function editContact()
    {
        $contacts = ContactSetting::getContacts();
        return view('admin.editcontact', compact('contacts'));
    }
    
    public function updateContact(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
            'telegram' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'telegram_link' => 'nullable|url',
            'email_description' => 'nullable|string|max:500',
            'telegram_description' => 'nullable|string|max:500',
            'whatsapp_description' => 'nullable|string|max:500',
        ]);
        
        $contacts = ContactSetting::first();
        
        if ($contacts) {
            $contacts->update($request->all());
        } else {
            ContactSetting::create($request->all());
        }
        
        return redirect()->route('admin.editcontact')
            ->with('success', 'Контактные данные успешно обновлены!');
    }
}