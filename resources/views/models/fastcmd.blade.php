@extends('layouts.app')

@section('title', 'Laravel Quick Commands - KIT3D')

@section('content')
<div class="container mt-4">
    <!-- Кнопка Назад -->
    <a href="{{ url()->previous() }}" class="back-btn">
        <i class="fas fa-arrow-left"></i> Назад
    </a>

    <div class="cmd-panel">
        <h1 class="page-title">
            <i class="fas fa-bolt text-warning"></i> Быстрые команды Laravel
            <span class="badge bg-secondary" style="font-size: 14px; vertical-align: middle;">v{{ app()->version() }}</span>
        </h1>
        
        <p class="page-subtitle">
            Панель управления для выполнения основных команд Laravel без использования терминала
        </p>

        <!-- Индикатор загрузки -->
        <div class="loading" id="loading">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Выполнение команды...</p>
        </div>

        <!-- Статус выполнения -->
        <div id="status">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <strong><i class="fas fa-check-circle"></i> Успешно!</strong>
                    <div class="mt-2 output-box">{{ session('success') }}</div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <strong><i class="fas fa-exclamation-circle"></i> Ошибка!</strong>
                    <div class="mt-2 output-box">{{ session('error') }}</div>
                </div>
            @endif
        </div>

        <!-- Динамический вывод -->
        <div id="dynamic-output" class="output-container">
            <div class="output-box" id="command-output"></div>
        </div>

        <!-- Сетка команд -->
        <div class="cmd-grid">
            <!-- Очистка кэша -->
            <form action="{{ route('fastcmd.clear-cache') }}" method="POST" class="command-form cmd-card" onsubmit="showLoading(this);">
                @csrf
                <div class="cmd-icon warning">
                    <i class="fas fa-broom"></i>
                </div>
                <h4 class="cmd-title">Очистить кэш</h4>
                <p class="cmd-desc">Очищает весь кэш приложения: конфигурации, маршруты, представления</p>
                <button type="submit" class="cmd-button btn-warning">
                    Выполнить команду
                </button>
            </form>

            <!-- Оптимизация -->
            <form action="{{ route('fastcmd.optimize') }}" method="POST" class="command-form cmd-card" onsubmit="showLoading(this);">
                @csrf
                <div class="cmd-icon primary">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                <h4 class="cmd-title">Оптимизировать</h4>
                <p class="cmd-desc">Кэширование конфигураций, маршрутов, событий и представлений для повышения производительности</p>
                <button type="submit" class="cmd-button btn-primary">
                    Выполнить команду
                </button>
            </form>

            <!-- Полная перезагрузка -->
            <form action="{{ route('fastcmd.reload') }}" method="POST" class="command-form cmd-card" onsubmit="showLoading(this);">
                @csrf
                <div class="cmd-icon info">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <h4 class="cmd-title">Полная перезагрузка</h4>
                <p class="cmd-desc">Очистка кэша + повторное кэширование + перезапуск сервисов</p>
                <button type="submit" class="cmd-button btn-info">
                    Выполнить команду
                </button>
            </form>

            <!-- Миграции -->
            <form action="{{ route('fastcmd.migrate') }}" method="POST" class="command-form cmd-card" 
                  onsubmit="return confirm('Вы уверены? Это может повлиять на структуру базы данных.');">
                @csrf
                <div class="cmd-icon success">
                    <i class="fas fa-database"></i>
                </div>
                <h4 class="cmd-title">Выполнить миграции</h4>
                <p class="cmd-desc">Запуск всех новых миграций базы данных с опцией --force</p>
                <button type="submit" class="cmd-button btn-success">
                    Выполнить команду
                </button>
            </form>

            <!-- Сиды -->
            <form action="{{ route('fastcmd.seed') }}" method="POST" class="command-form cmd-card"
                  onsubmit="return confirm('⚠️ ВНИМАНИЕ! Это перезапишет данные в базе. Продолжить?');">
                @csrf
                <div class="cmd-icon secondary">
                    <i class="fas fa-seedling"></i>
                </div>
                <h4 class="cmd-title">Запустить сиды</h4>
                <p class="cmd-desc">Заполнение базы данных тестовыми данными (db:seed --force)</p>
                <button type="submit" class="cmd-button btn-secondary">
                    Выполнить команду
                </button>
            </form>

            <!-- Storage Link -->
            <form action="{{ route('fastcmd.storage-link') }}" method="POST" class="command-form cmd-card" onsubmit="showLoading(this);">
                @csrf
                <div class="cmd-icon dark">
                    <i class="fas fa-link"></i>
                </div>
                <h4 class="cmd-title">Создать Storage Link</h4>
                <p class="cmd-desc">Создание символической ссылки для доступа к хранилищу (public/storage → storage/app/public)</p>
                <button type="submit" class="cmd-button btn-dark">
                    Выполнить команду
                </button>
            </form>
        </div>

        <!-- Информация о системе -->
        <div class="system-info">
            <h5><i class="fas fa-info-circle"></i> Информация о системе</h5>
            <div class="info-item">
                <span class="info-label">Пользователь:</span>
                <span class="info-value">{{ Auth::user()->name ?? Auth::user()->email }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">ID пользователя:</span>
                <span class="info-value">{{ Auth::id() }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Окружение:</span>
                <span class="info-value">
                    <span class="badge-environment badge-{{ app()->environment() }}">
                        {{ app()->environment() }}
                    </span>
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Версия Laravel:</span>
                <span class="info-value">v{{ app()->version() }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Время сервера:</span>
                <span class="info-value">{{ now()->format('d.m.Y H:i:s') }}</span>
            </div>
        </div>
    </div>
</div>

<style>
    /* Кнопка Назад */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 30px;
        color: #333;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
        margin-bottom: 25px;
    }

    .back-btn:hover {
        background-color: #e9ecef;
        transform: translateX(-3px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .back-btn i {
        font-size: 14px;
    }

    /* Панель команд */
    .cmd-panel {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
    }

    .page-title {
        color: #333;
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 32px;
    }

    .page-subtitle {
        color: #666;
        font-size: 16px;
        margin-bottom: 30px;
    }

    /* Кнопки команд */
    .cmd-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .cmd-card {
        background: #fff;
        border: 1px solid #eaeaea;
        border-radius: 10px;
        padding: 20px;
        transition: all 0.3s;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .cmd-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        border-color: #FF6B35;
    }

    .cmd-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 20px;
        color: white;
    }

    .cmd-icon.warning { background-color: #FF6B35; }
    .cmd-icon.primary { background-color: #4CAF50; }
    .cmd-icon.info { background-color: #2196F3; }
    .cmd-icon.success { background-color: #4CAF50; }
    .cmd-icon.secondary { background-color: #9C27B0; }
    .cmd-icon.dark { background-color: #333; }

    .cmd-title {
        font-weight: 600;
        font-size: 18px;
        color: #333;
        margin-bottom: 5px;
    }

    .cmd-desc {
        font-size: 13px;
        color: #666;
        line-height: 1.4;
        margin-bottom: 15px;
    }

    .cmd-button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        color: white;
    }

    .btn-warning { background-color: #FF6B35; }
    .btn-warning:hover { background-color: #e55a2b; }

    .btn-primary { background-color: #4CAF50; }
    .btn-primary:hover { background-color: #3d8b40; }

    .btn-info { background-color: #2196F3; }
    .btn-info:hover { background-color: #0b7dda; }

    .btn-success { background-color: #4CAF50; }
    .btn-success:hover { background-color: #3d8b40; }

    .btn-secondary { background-color: #9C27B0; }
    .btn-secondary:hover { background-color: #7b1fa2; }

    .btn-dark { background-color: #333; }
    .btn-dark:hover { background-color: #222; }

    /* Вывод команд */
    .output-box {
        background: #1e1e1e;
        color: #d4d4d4;
        padding: 20px;
        border-radius: 8px;
        font-family: 'Courier New', monospace;
        font-size: 14px;
        max-height: 400px;
        overflow-y: auto;
        white-space: pre-wrap;
        margin-top: 20px;
    }

    .output-container {
        display: none;
    }

    .loading {
        display: none;
        text-align: center;
        margin: 30px 0;
    }

    .loading .spinner-border {
        width: 3rem;
        height: 3rem;
        color: #FF6B35;
    }

    /* Информация о системе */
    .system-info {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
        border-left: 4px solid #4CAF50;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #eaeaea;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #666;
        font-weight: 500;
    }

    .info-value {
        color: #333;
        font-weight: 600;
    }

    .badge-environment {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-production { background-color: #dc3545; color: white; }
    .badge-local { background-color: #4CAF50; color: white; }
    .badge-staging { background-color: #ffc107; color: #333; }

    /* Адаптивность */
    @media (max-width: 768px) {
        .cmd-grid {
            grid-template-columns: 1fr;
        }
        
        .cmd-panel {
            padding: 25px 20px;
        }
        
        .page-title {
            font-size: 24px;
        }
    }

    @media (max-width: 576px) {
        .container {
            padding: 0 15px;
        }
        
        .cmd-panel {
            padding: 20px 15px;
        }
    }
</style>

<script>
    // Показ индикатора загрузки
    function showLoading(form) {
        document.getElementById('loading').style.display = 'block';
        document.getElementById('dynamic-output').style.display = 'none';
        document.getElementById('status').innerHTML = '';
    }
    
    // Показать вывод команды если есть
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success') || session('error'))
            document.getElementById('dynamic-output').style.display = 'block';
            document.getElementById('command-output').textContent = 
                `{{ session('success') ?? session('error') }}`;
        @endif
    });
</script>
@endsection