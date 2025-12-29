<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function index()
    {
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
        ];
        
        // Laravel информация
        $laravelInfo = [
            'Laravel Version' => app()->version(),
            'Environment' => app()->environment(),
            'Debug Mode' => config('app.debug') ? '✓ Включен' : '✗ Выключен',
            'Timezone' => config('app.timezone'),
            'Locale' => config('app.locale'),
            'URL' => config('app.url'),
        ];
        
        // Серверная информация
        $serverInfo = [
            'Server Software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
            'Server Name' => $_SERVER['SERVER_NAME'] ?? 'N/A',
            'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'N/A',
            'PHP SAPI' => PHP_SAPI,
        ];
        
        // Память
        $memoryInfo = [];
        if (function_exists('memory_get_usage')) {
            $memoryInfo['Current Usage'] = $this->formatBytes(memory_get_usage(true));
            $memoryInfo['Peak Usage'] = $this->formatBytes(memory_get_peak_usage(true));
        }
        
        return view('models.info', compact(
            'phpSettings', 
            'laravelInfo', 
            'serverInfo', 
            'memoryInfo'
        ));
    }
    
    private function formatBytes($bytes, $precision = 2)
    {
        if ($bytes <= 0) return '0 B';
        
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $base = log($bytes, 1024);
        $floor = floor($base);
        
        return round(pow(1024, $base - $floor), $precision) . ' ' . $units[$floor];
    }
}