@extends('layouts.app')

@section('title', 'Информационная панель - KIT3D')

@section('content')
<div class="container-fluid py-4">
    <!-- Кнопка Назад -->
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Назад в админ-панель
        </a>
    </div>

    <!-- Заголовок -->
    <div class="admin-header">
        <h1 class="admin-title">
            <i class="fas fa-server"></i>
            Системная информация
        </h1>
        <p class="admin-subtitle">Полный обзор производительности, конфигурации и состояния вашего Laravel приложения</p>
    </div>
    
    <!-- Информация о пользователе -->
    <div class="user-info-card">
        <div class="user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="user-details">
            <h3><i class="fas fa-user-circle"></i> {{ auth()->user()->name }}</h3>
            <p><i class="fas fa-clock"></i> {{ now()->format('d.m.Y H:i:s') }}</p>
        </div>
    </div>
    
    <!-- Основная информация -->
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-tachometer-alt"></i>
            Основные показатели
        </h2>
    </div>
    
    <div class="info-cards-grid">
        @isset($phpSettings)
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fab fa-php"></i>
                </div>
                <h3 class="card-title">PHP Конфигурация</h3>
            </div>
            @foreach($phpSettings as $key => $value)
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-cog"></i>
                    {{ $key }}
                </span>
                <span class="info-value">
                    @if(strpos($value, '✓') !== false)
                        <span class="status-badge status-success">{{ $value }}</span>
                    @elseif(strpos($value, '✗') !== false)
                        <span class="status-badge status-danger">{{ $value }}</span>
                    @else
                        {{ $value }}
                    @endif
                </span>
            </div>
            @endforeach
        </div>
        @endisset
        
        @isset($laravelInfo)
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3 class="card-title">Laravel Окружение</h3>
            </div>
            @foreach($laravelInfo as $key => $value)
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-cog"></i>
                    {{ $key }}
                </span>
                <span class="info-value">
                    @if(strpos($value, '✓') !== false)
                        <span class="status-badge status-success">{{ $value }}</span>
                    @elseif(strpos($value, '✗') !== false)
                        <span class="status-badge status-danger">{{ $value }}</span>
                    @else
                        {{ $value }}
                    @endif
                </span>
            </div>
            @endforeach
        </div>
        @endisset
        
        @isset($serverInfo)
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-server"></i>
                </div>
                <h3 class="card-title">Серверная информация</h3>
            </div>
            @foreach($serverInfo as $key => $value)
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-cog"></i>
                    {{ $key }}
                </span>
                <span class="info-value">{{ $value }}</span>
            </div>
            @endforeach
        </div>
        @endisset
        
        @isset($memoryInfo)
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-memory"></i>
                </div>
                <h3 class="card-title">Использование памяти</h3>
            </div>
            @foreach($memoryInfo as $key => $value)
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-cog"></i>
                    {{ $key }}
                </span>
                <span class="info-value">{{ $value }}</span>
            </div>
            @endforeach
        </div>
        @endisset
    </div>
    
    @isset($diskInfo)
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-hdd"></i>
            Дисковое пространство
        </h2>
    </div>
    
    <div class="info-cards-grid">
        @foreach($diskInfo as $path => $info)
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-folder"></i>
                </div>
                <h3 class="card-title">{{ $path }}</h3>
            </div>
            <div class="progress-container">
                <div class="progress-header">
                    <span class="progress-label">
                        <i class="fas fa-chart-pie"></i>
                        Использование:
                    </span>
                    <span class="progress-value">{{ $info['percent'] }}%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ min($info['percent'], 100) }}%"></div>
                </div>
                <div class="progress-details">
                    <span><i class="fas fa-hdd"></i> Использовано: {{ $info['used'] }}</span>
                    <span><i class="fas fa-hdd"></i> Свободно: {{ $info['free'] }}</span>
                </div>
                <div class="progress-details" style="margin-top: 10px;">
                    <span><i class="fas fa-database"></i> Всего: {{ $info['total'] }}</span>
                    <span><i class="fas fa-file"></i> Файлов: {{ $info['file_count'] ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endisset
    
    <!-- База данных -->
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-database"></i>
            База данных
        </h2>
    </div>
    
    <div class="info-cards-grid">
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-database"></i>
                </div>
                <h3 class="card-title">Статистика БД</h3>
            </div>
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-cogs"></i>
                    Драйвер:
                </span>
                <span class="info-value">{{ config('database.default') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-code-branch"></i>
                    Версия:
                </span>
                <span class="info-value">
                    @php
                        try {
                            echo DB::select('select version() as version')[0]->version;
                        } catch (Exception $e) {
                            echo 'N/A';
                        }
                    @endphp
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-table"></i>
                    Таблиц:
                </span>
                <span class="info-value">
                    @php
                        try {
                            $tables = DB::select('SHOW TABLES');
                            echo count($tables);
                        } catch (Exception $e) {
                            echo 'N/A';
                        }
                    @endphp
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-weight-hanging"></i>
                    Размер БД:
                </span>
                <span class="info-value">
                    @php
                        try {
                            $size = 0;
                            $tables = DB::select('SHOW TABLE STATUS');
                            foreach ($tables as $table) {
                                $size += $table->Data_length + $table->Index_length;
                            }
                            echo number_format($size / 1048576, 2) . ' MB';
                        } catch (Exception $e) {
                            echo 'N/A';
                        }
                    @endphp
                </span>
            </div>
        </div>
        
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-table"></i>
                </div>
                <h3 class="card-title">Миграции</h3>
            </div>
            @php
                $migrator = app('migrator');
                $migrationFiles = $migrator->getMigrationFiles(database_path('migrations'));
                $ran = count($migrator->getRepository()->getRan());
                $total = count($migrationFiles);
                $pending = $total - $ran;
                
                $lastMigration = null;
                if ($ran > 0) {
                    try {
                        $last = DB::table('migrations')->latest('batch')->first();
                        $lastMigration = $last ? $last->migration : null;
                    } catch (Exception $e) {
                        $lastMigration = 'N/A';
                    }
                }
            @endphp
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-list-ol"></i>
                    Всего миграций:
                </span>
                <span class="info-value">{{ $total }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-check-circle"></i>
                    Выполнено:
                </span>
                <span class="info-value" style="color: {{ $ran == $total ? 'var(--accent-green)' : 'var(--accent-yellow)' }}">
                    {{ $ran }} ({{ $total > 0 ? round($ran/$total*100) : 0 }}%)
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-clock"></i>
                    Ожидают:
                </span>
                <span class="info-value" style="color: {{ $pending == 0 ? 'var(--accent-green)' : 'var(--accent-red)' }}">
                    {{ $pending }}
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-history"></i>
                    Последняя миграция:
                </span>
                <span class="info-value">
                    @if($ran > 0 && $lastMigration)
                        {{ $lastMigration }}
                    @else
                        Нет выполненных
                    @endif
                </span>
            </div>
        </div>
    </div>
    
    <!-- Производительность -->
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-chart-line"></i>
            Производительность
        </h2>
    </div>
    
    <div class="performance-cards">
        <div class="performance-card">
            <div class="performance-icon">
                <i class="fas fa-bolt"></i>
            </div>
            <div class="performance-value">
                @php
                    $executionTime = microtime(true) - LARAVEL_START;
                    echo round($executionTime * 1000, 2) . ' ms';
                @endphp
            </div>
            <div class="performance-label">
                Время загрузки страницы
            </div>
        </div>
        
        <div class="performance-card">
            <div class="performance-icon">
                <i class="fas fa-microchip"></i>
            </div>
            <div class="performance-value">
                @php
                    if (function_exists('sys_getloadavg')) {
                        $load = sys_getloadavg();
                        echo $load[0] ?? 'N/A';
                    } else {
                        echo 'N/A';
                    }
                @endphp
            </div>
            <div class="performance-label">
                Нагрузка за 1 минуту
            </div>
        </div>
        
        <div class="performance-card">
            <div class="performance-icon">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="performance-value">
                @php
                    if (function_exists('shell_exec')) {
                        $uptime = @shell_exec('uptime -p');
                        echo $uptime ? trim($uptime) : 'N/A';
                    } else {
                        echo 'N/A';
                    }
                @endphp
            </div>
            <div class="performance-label">
                Uptime сервера
            </div>
        </div>
    </div>
    
    <!-- Футер -->
    <div class="info-footer">
        <p style="font-size: 1.2rem; margin-bottom: 25px; font-weight: 600; color: var(--text-dark);">
            <i class="fas fa-info-circle" style="color: var(--primary-orange); margin-right: 10px;"></i>
            Системный монитор • Laravel {{ app()->version() }} • PHP {{ PHP_VERSION }} • {{ now()->format('d.m.Y H:i:s') }}
        </p>
        
        <p style="margin-top: 30px; font-size: 0.9rem; color: var(--text-light); padding: 15px; background: rgba(255,107,53,0.05); border-radius: 10px; display: inline-block;">
            <i class="fas fa-shield-alt" style="color: var(--accent-green); margin-right: 8px;"></i>
            Защищено Laravel • Последнее обновление: {{ now()->format('d.m.Y H:i:s') }}
        </p>
    </div>
</div>

<style>
    :root {
        --primary-orange: #FF6B35;
        --secondary-orange: #FF8E53;
        --accent-green: #4CAF50;
        --accent-blue: #2196F3;
        --accent-purple: #9C27B0;
        --accent-yellow: #FFC107;
        --accent-red: #f44336;
        --light-bg: #f8f9fa;
        --card-bg: #ffffff;
        --text-dark: #333333;
        --text-medium: #666666;
        --text-light: #888888;
        --border-color: #e0e0e0;
        --shadow-light: rgba(0, 0, 0, 0.08);
        --shadow-medium: rgba(0, 0, 0, 0.12);
    }
    
    /* Кнопка Назад */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 14px 28px;
        background: linear-gradient(135deg, var(--primary-orange), var(--secondary-orange));
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        box-shadow: 0 6px 20px rgba(255, 107, 53, 0.25);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
    }
    
    .back-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.7s;
    }
    
    .back-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(255, 107, 53, 0.4);
        color: white;
        text-decoration: none;
    }
    
    .back-btn:hover::before {
        left: 100%;
    }
    
    /* Заголовок */
    .admin-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 40px 30px;
        background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
        border-radius: 24px;
        box-shadow: 0 15px 40px rgba(255, 107, 53, 0.3);
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .admin-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: movePattern 20s linear infinite;
    }
    
    @keyframes movePattern {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .admin-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        position: relative;
        z-index: 2;
    }
    
    .admin-subtitle {
        font-size: 1.3rem;
        opacity: 0.95;
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.5;
    }
    
    /* Карточки с информацией */
    .info-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }
    
    .info-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 8px 30px var(--shadow-light);
        border: 2px solid transparent;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    
    .info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: var(--primary-orange);
    }
    
    .info-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 50px rgba(255, 107, 53, 0.15);
        border-color: var(--primary-orange);
    }
    
    .card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--border-color);
    }
    
    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        background: linear-gradient(135deg, var(--primary-orange), var(--secondary-orange));
        color: white;
        box-shadow: 0 6px 15px rgba(255, 107, 53, 0.3);
        transition: all 0.3s;
    }
    
    .info-card:hover .card-icon {
        transform: scale(1.1) rotate(5deg);
    }
    
    .card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }
    
    /* Строки информации */
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 16px 0;
        border-bottom: 1px solid var(--border-color);
        align-items: center;
        transition: all 0.2s ease;
    }
    
    .info-row:hover {
        background: rgba(255, 107, 53, 0.03);
        padding-left: 10px;
        padding-right: 10px;
        border-radius: 10px;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .info-label {
        color: var(--text-medium);
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }
    
    .info-label i {
        color: var(--primary-orange);
        width: 20px;
    }
    
    .info-value {
        color: var(--text-dark);
        font-weight: 700;
        text-align: right;
        font-size: 0.95rem;
    }
    
    /* Статусы */
    .status-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        min-width: 90px;
        text-align: center;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    
    .status-success {
        background: rgba(76, 175, 80, 0.15);
        color: var(--accent-green);
        border: 1px solid rgba(76, 175, 80, 0.3);
    }
    
    .status-danger {
        background: rgba(244, 67, 54, 0.15);
        color: var(--accent-red);
        border: 1px solid rgba(244, 67, 54, 0.3);
    }
    
    .status-warning {
        background: rgba(255, 193, 7, 0.15);
        color: var(--accent-yellow);
        border: 1px solid rgba(255, 193, 7, 0.3);
    }
    
    .status-info {
        background: rgba(33, 150, 243, 0.15);
        color: var(--accent-blue);
        border: 1px solid rgba(33, 150, 243, 0.3);
    }
    
    /* Прогресс-бары */
    .progress-container {
        margin-top: 25px;
    }
    
    .progress-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        align-items: center;
    }
    
    .progress-label {
        color: var(--text-medium);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .progress-value {
        color: var(--primary-orange);
        font-weight: 700;
        font-size: 1.2rem;
    }
    
    .progress-bar {
        height: 12px;
        background: #e0e0e0;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 10px;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary-orange), var(--secondary-orange));
        border-radius: 6px;
        transition: width 1s ease;
        position: relative;
        overflow: hidden;
    }
    
    .progress-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, 
            transparent 0%, 
            rgba(255,255,255,0.4) 50%, 
            transparent 100%);
        animation: shine 2s infinite;
    }
    
    @keyframes shine {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    .progress-details {
        display: flex;
        justify-content: space-between;
        font-size: 0.85rem;
        color: var(--text-light);
        font-weight: 500;
    }
    
    /* Секционные заголовки */
    .section-header {
        margin: 60px 0 30px;
        padding-bottom: 15px;
        border-bottom: 3px solid;
        border-image: linear-gradient(90deg, var(--primary-orange), transparent) 1;
    }
    
    .section-title {
        font-size: 2.2rem;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 15px;
        font-weight: 800;
    }
    
    .section-title i {
        color: var(--primary-orange);
        background: rgba(255, 107, 53, 0.1);
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }
    
    /* Карточки производительности */
    .performance-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }
    
    .performance-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 35px 30px;
        text-align: center;
        box-shadow: 0 10px 35px var(--shadow-light);
        border: 2px solid transparent;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    
    .performance-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--primary-orange), var(--secondary-orange));
    }
    
    .performance-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 60px rgba(255, 107, 53, 0.2);
        border-color: var(--primary-orange);
    }
    
    .performance-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        background: linear-gradient(135deg, var(--primary-orange), var(--secondary-orange));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.2rem;
        box-shadow: 0 10px 25px rgba(255, 107, 53, 0.3);
        transition: all 0.3s;
    }
    
    .performance-card:hover .performance-icon {
        transform: scale(1.1) rotate(10deg);
    }
    
    .performance-value {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--primary-orange);
        margin: 15px 0;
        text-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .performance-label {
        color: var(--text-medium);
        font-size: 1.1rem;
        font-weight: 600;
        padding: 12px 25px;
        background: rgba(255, 107, 53, 0.08);
        border-radius: 50px;
        display: inline-block;
    }
    
    /* Футер */
    .info-footer {
        margin-top: 80px;
        padding: 40px;
        background: var(--card-bg);
        border-radius: 24px;
        box-shadow: 0 15px 40px var(--shadow-light);
        text-align: center;
        border-top: 5px solid var(--primary-orange);
        position: relative;
    }
    
    .info-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 200px;
        height: 5px;
        background: linear-gradient(90deg, var(--primary-orange), var(--secondary-orange));
        border-radius: 0 0 10px 10px;
    }
    
    /* Пользовательская информация */
    .user-info-card {
        background: linear-gradient(135deg, var(--primary-orange), var(--secondary-orange));
        border-radius: 20px;
        padding: 25px;
        color: white;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 10px 30px rgba(255, 107, 53, 0.3);
    }
    
    .user-avatar {
        width: 70px;
        height: 70px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-orange);
        font-size: 2rem;
        font-weight: bold;
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    
    .user-details h3 {
        margin: 0 0 5px 0;
        font-size: 1.4rem;
        font-weight: 700;
    }
    
    .user-details p {
        margin: 0;
        opacity: 0.9;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    /* Анимации */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .info-card, .performance-card {
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }
    
    .info-card:nth-child(1) { animation-delay: 0.1s; }
    .info-card:nth-child(2) { animation-delay: 0.2s; }
    .info-card:nth-child(3) { animation-delay: 0.3s; }
    .info-card:nth-child(4) { animation-delay: 0.4s; }
    .info-card:nth-child(5) { animation-delay: 0.5s; }
    .info-card:nth-child(6) { animation-delay: 0.6s; }
    
    /* Стили для копирования */
    .copy-btn {
        background: none;
        border: none;
        color: var(--primary-orange);
        cursor: pointer;
        font-size: 0.9rem;
        margin-left: 8px;
        transition: color 0.3s ease;
        padding: 4px;
        border-radius: 4px;
    }
    
    .copy-btn:hover {
        background: rgba(255, 107, 53, 0.1);
    }
    
    /* Адаптивность */
    @media (max-width: 768px) {
        .admin-header {
            padding: 30px 20px;
            margin-bottom: 30px;
        }
        
        .admin-title {
            font-size: 2.2rem;
            flex-direction: column;
            gap: 10px;
        }
        
        .info-cards-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .info-card {
            padding: 25px;
        }
        
        .performance-cards {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .section-title i {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }
        
        .back-btn {
            padding: 12px 20px;
            font-size: 1rem;
        }
    }
    
    @media (max-width: 1200px) and (min-width: 769px) {
        .info-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Функция для копирования значения в буфер обмена
        document.querySelectorAll('.info-value').forEach(function(element) {
            if (!element.querySelector('.status-badge')) {
                const text = element.textContent.trim();
                if (text && text.length > 0 && text !== 'N/A') {
                    const copyBtn = document.createElement('button');
                    copyBtn.className = 'copy-btn';
                    copyBtn.innerHTML = '<i class="far fa-copy"></i>';
                    copyBtn.title = 'Скопировать значение';
                    
                    copyBtn.addEventListener('click', function() {
                        const textToCopy = text;
                        navigator.clipboard.writeText(textToCopy).then(function() {
                            const originalHTML = copyBtn.innerHTML;
                            copyBtn.innerHTML = '<i class="fas fa-check" style="color: var(--accent-green);"></i>';
                            copyBtn.style.color = 'var(--accent-green)';
                            
                            setTimeout(function() {
                                copyBtn.innerHTML = originalHTML;
                                copyBtn.style.color = '';
                            }, 2000);
                        }).catch(function() {
                            // Fallback для старых браузеров
                            const textArea = document.createElement('textarea');
                            textArea.value = textToCopy;
                            document.body.appendChild(textArea);
                            textArea.select();
                            document.execCommand('copy');
                            document.body.removeChild(textArea);
                            
                            const originalHTML = copyBtn.innerHTML;
                            copyBtn.innerHTML = '<i class="fas fa-check" style="color: var(--accent-green);"></i>';
                            copyBtn.style.color = 'var(--accent-green)';
                            
                            setTimeout(function() {
                                copyBtn.innerHTML = originalHTML;
                                copyBtn.style.color = '';
                            }, 2000);
                        });
                    });
                    
                    element.appendChild(copyBtn);
                }
            }
        });
        
        // Автоматическое обновление времени
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleDateString('ru-RU', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            }) + ' ' + now.toLocaleTimeString('ru-RU');
            
            // Обновляем время в заголовке пользователя
            const timeElements = document.querySelectorAll('.fa-clock');
            timeElements.forEach(function(icon) {
                const parent = icon.parentElement;
                if (parent.tagName === 'P' || parent.tagName === 'SPAN' || parent.tagName === 'DIV') {
                    parent.textContent = parent.textContent.replace(/\d{2}\.\d{2}\.\d{4} \d{2}:\d{2}:\d{2}/, timeString);
                }
            });
        }
        
        // Обновляем время каждую секунду
        setInterval(updateTime, 1000);
        
        // Анимация карточек при загрузке
        const cards = document.querySelectorAll('.info-card, .performance-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.animationDelay = (index * 0.1) + 's';
            card.style.animation = 'fadeInUp 0.6s ease forwards';
        });
        
        // Функция для обновления прогресс-баров с анимацией
        function animateProgressBars() {
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
        }
        
        // Запускаем анимацию прогресс-баров после загрузки
        window.addEventListener('load', animateProgressBars);
    });
</script>
@endsection