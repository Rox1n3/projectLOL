<?php
// app/Http\Controllers/ArtisanController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ArtisanController extends Controller
{
     private function checkAccess()
    {
        if (!Auth::check()) {
            abort(403, 'Требуется авторизация');
        }
        
        // Проверяем, является ли пользователь админом
        $user = Auth::user();
        if (!$user->is_admin) {
            abort(403, 'Недостаточно прав. Требуется роль администратора');
        }
        
        return true;
    }


    public function index()
    {
        $this->checkAccess();
        return view('models/fastcmd');
    }

    // Очистка кэша
    public function clearCache(Request $request)
    {
        $this->checkAccess();
        
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            
            $output = "✅ Кэш очищен\n" . Artisan::output();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $output]);
            }
            
            return back()->with('success', $output);
            
        } catch (\Exception $e) {
            $error = '❌ Ошибка: ' . $e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $error], 500);
            }
            return back()->with('error', $error);
        }
    }

    // Оптимизация (адаптировано для Laravel 8+)
    public function optimize(Request $request)
    {
        $this->checkAccess();
        
        try {
            $output = "";
            
            // Для Laravel 8+ команда optimize устарела, используем отдельные команды
            if (version_compare(app()->version(), '8.0.0', '>=')) {
                // Laravel 8+
                Artisan::call('config:cache');
                $output .= "✅ Конфиг закэширован\n";
                
                Artisan::call('route:cache');
                $output .= "✅ Роуты закэшированы\n";
                
                Artisan::call('event:cache');
                $output .= "✅ События закэшированы\n";
                
                Artisan::call('view:cache');
                $output .= "✅ Шаблоны закэшированы\n";
            } else {
                // Laravel 7 и ниже
                Artisan::call('optimize');
                $output .= "✅ Приложение оптимизировано\n";
            }
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $output]);
            }
            
            return back()->with('success', $output);
            
        } catch (\Exception $e) {
            $error = '❌ Ошибка оптимизации: ' . $e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $error], 500);
            }
            return back()->with('error', $error);
        }
    }

    // Полная перезагрузка (исправленная)
    public function reload(Request $request)
    {
        $this->checkAccess();
        
        try {
            $output = "🔄 Начинаем полную перезагрузку...\n";
            
            // 1. Очистка
            $output .= "🧹 Очищаем кэш...\n";
            Artisan::call('cache:clear');
            $output .= Artisan::output();
            
            Artisan::call('config:clear');
            $output .= Artisan::output();
            
            Artisan::call('route:clear');
            $output .= Artisan::output();
            
            Artisan::call('view:clear');
            $output .= Artisan::output();
            
            // 2. Очистка кэша композера (опционально)
            if (function_exists('shell_exec')) {
                shell_exec('composer dump-autoload 2>&1');
                $output .= "✅ Autoload обновлен\n";
            }
            
            // 3. Кэширование (адаптивно для версии Laravel)
            $output .= "⚙️ Кэшируем конфигурацию...\n";
            Artisan::call('config:cache');
            $output .= Artisan::output();
            
            $output .= "🛣️ Кэшируем роуты...\n";
            Artisan::call('route:cache');
            $output .= Artisan::output();
            
            // Только для Laravel 8+
            if (version_compare(app()->version(), '8.0.0', '>=')) {
                $output .= "🎫 Кэшируем события...\n";
                Artisan::call('event:cache');
                $output .= Artisan::output();
                
                $output .= "👁️ Кэшируем шаблоны...\n";
                Artisan::call('view:cache');
                $output .= Artisan::output();
            }
            
            // 4. Перезапуск очередей (если используются)
            try {
                Artisan::call('queue:restart');
                $output .= "🔄 Очереди перезапущены\n";
            } catch (\Exception $e) {
                $output .= "⚠️ Очереди не перезапущены (возможно не настроены)\n";
            }
            
            // 5. Очистка логов (опционально)
            $logPath = storage_path('logs/laravel.log');
            if (file_exists($logPath) && is_writable($logPath)) {
                file_put_contents($logPath, '');
                $output .= "📝 Логи очищены\n";
            }
            
            $output .= "✅ Полная перезагрузка завершена!\n";
            
            Log::info('Полная перезагрузка выполнена', ['user' => Auth::id()]);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $output]);
            }
            
            return back()->with('success', nl2br($output));
            
        } catch (\Exception $e) {
            $error = '❌ Ошибка перезагрузки: ' . $e->getMessage();
            Log::error('Ошибка перезагрузки', ['error' => $e->getMessage(), 'user' => Auth::id()]);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $error], 500);
            }
            
            return back()->with('error', $error);
        }
    }

    // Миграции
    public function migrate(Request $request)
    {
        $this->checkAccess();
        
        try {
            Artisan::call('migrate', ['--force' => true]);
            $output = "✅ Миграции выполнены\n" . Artisan::output();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $output]);
            }
            
            return back()->with('success', $output);
            
        } catch (\Exception $e) {
            $error = '❌ Ошибка миграций: ' . $e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $error], 500);
            }
            return back()->with('error', $error);
        }
    }

    // Storage link
    public function storageLink(Request $request)
    {
        $this->checkAccess();
        
        try {
            // Сначала удаляем старую ссылку если есть
            $linkPath = public_path('storage');
            if (is_link($linkPath)) {
                unlink($linkPath);
            }
            
            Artisan::call('storage:link');
            $output = "✅ Storage link создан\n" . Artisan::output();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $output]);
            }
            
            return back()->with('success', $output);
            
        } catch (\Exception $e) {
            $error = '❌ Ошибка создания storage link: ' . $e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $error], 500);
            }
            return back()->with('error', $error);
        }
    }

    // Сиды
    public function seed(Request $request)
    {
        $this->checkAccess();
        
        try {
            Artisan::call('db:seed', ['--force' => true]);
            $output = "✅ Сиды выполнены\n" . Artisan::output();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $output]);
            }
            
            return back()->with('success', $output);
            
        } catch (\Exception $e) {
            $error = '❌ Ошибка выполнения сидов: ' . $e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $error], 500);
            }
            return back()->with('error', $error);
        }
    }
}