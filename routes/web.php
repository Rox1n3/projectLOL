<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Model3DController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArtisanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('models.about');
});

Route::get('/create3d', [Model3DController::class, 'create3d'])->name('create3d');

Route::get('/about', function () {
    return view('models.about');
})->name('about');

Route::get('/convertor', function () {
    return view('models.convert');
})->name('convertor');

// ПУБЛИЧНЫЕ МАРШРУТЫ (доступны всем)
Route::get('/allmodels', [Model3DController::class, 'allModels'])->name('models.all');
Route::get('/allmodels/{model:slug}', [Model3DController::class, 'allShow'])->name('models.all.show');

// МАРШРУТЫ ДЛЯ ВСЕХ АВТОРИЗОВАННЫХ И ПОДТВЕРЖДЕННЫХ ПОЛЬЗОВАТЕЛЕЙ
Route::middleware(['auth', 'verified'])->group(function () {
    // Маршруты моделей
    Route::get('/models', [Model3DController::class, 'index'])->name('models.index');
    Route::get('/models/create', [Model3DController::class, 'create'])->name('models.create');
    Route::post('/models', [Model3DController::class, 'store'])->name('models.store');
    Route::get('/models/create3d', [Model3DController::class, 'create3d'])->name('models.create3d');
    
    // Просмотр моделей
    Route::get('/models/{model:slug}', [Model3DController::class, 'show'])->name('models.show');
    
    // Редактирование моделей
    Route::get('/models/{model:slug}/edit', [Model3DController::class, 'edit'])
        ->name('models.edit');
    
    Route::put('/models/{model:slug}', [Model3DController::class, 'update'])
        ->name('models.update');
    
    Route::delete('/models/{model:slug}', [Model3DController::class, 'destroy'])
        ->name('models.destroy');
    //for optimize server
   Route::get('/fastcmd', [ArtisanController::class, 'index'])->name('fastcmd.index');
    
    // Команды (можно использовать POST для безопасности)
    Route::post('/fastcmd/clear-cache', [ArtisanController::class, 'clearCache'])->name('fastcmd.clear-cache');
    Route::post('/fastcmd/optimize', [ArtisanController::class, 'optimize'])->name('fastcmd.optimize');
    Route::post('/fastcmd/migrate', [ArtisanController::class, 'migrate'])->name('fastcmd.migrate');
    Route::post('/fastcmd/storage-link', [ArtisanController::class, 'storageLink'])->name('fastcmd.storage-link');
    Route::post('/fastcmd/seed', [ArtisanController::class, 'seed'])->name('fastcmd.seed');
    Route::post('/fastcmd/reload', [ArtisanController::class, 'reload'])->name('fastcmd.reload');
});

// МАРШРУТЫ АДМИНА (только для подтвержденных админов)
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Дашборд
    Route::get('/', [Model3DController::class, 'admin'])->name('dashboard');
    Route::get('/dashboard', [Model3DController::class, 'admin'])->name('dashboard');
    
    // Страница информации о системе
    Route::get('/info', [AdminController::class, 'info'])->name('info');
    
    // Управление админами
    Route::get('/add-admin', [Model3DController::class, 'addAdmin'])->name('addadmin');
    Route::post('/make-admin', [Model3DController::class, 'makeAdmin'])->name('make');
    Route::delete('/remove-admin/{id}', [Model3DController::class, 'removeAdmin'])->name('remove');
    
    // Управление пользователями
    Route::get('/users', [Model3DController::class, 'userManagement'])->name('users');
    Route::get('/users/{userId}', [Model3DController::class, 'userDetail'])->name('user.detail');
    
    // Админский список моделей
    Route::get('/models', [Model3DController::class, 'adminModels'])->name('models.index');
    
    // Управление контактами
    Route::get('/editcontact', [AdminController::class, 'editContact'])->name('editcontact');
    Route::post('/updatecontact', [AdminController::class, 'updateContact'])->name('updatecontact');
});

// ПРОФИЛЬ (доступно после авторизации, но можно до верификации)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Маршруты аутентификации (Breeze)
require __DIR__.'/auth.php';