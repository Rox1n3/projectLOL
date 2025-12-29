@extends('layouts.app')

@section('title', 'Верификация Email')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="upload-card">
                <div class="upload-header">
                    <h2 class="upload-title">Верификация Email</h2>
                    <p class="upload-subtitle">Подтвердите свой email для доступа ко всем функциям</p>
                </div>

                <div class="upload-body">
                    <!-- Отладочная информация -->
                    @if ($errors->any())
                    <div class="alert-error">
                        <h5>Ошибки валидации:</h5>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if (session('status') == 'verification-link-sent')
                        <div class="alert-success">
                            <h5>✅ Новая ссылка отправлена!</h5>
                            <p>Новая ссылка для верификации была отправлена на ваш email адрес.</p>
                        </div>
                    @endif

                    <div class="verification-content">
                        <div class="verification-icon">
                            <i class="fas fa-envelope-circle-check"></i>
                        </div>
                        
                        <div class="verification-text">
                            <h3>Почти готово!</h3>
                            <p>
                                Спасибо за регистрацию! Прежде чем начать пользоваться всеми функциями, 
                                необходимо подтвердить ваш email адрес, перейдя по ссылке, которую мы 
                                только что отправили вам на почту.
                            </p>
                            <p class="verification-note">
                                🔒 <strong>Важно:</strong> Без верификации email вы не сможете добавлять 
                                3D модели в каталог. После подтверждения вы получите полный доступ к 
                                функционалу платформы.
                            </p>
                            <p>
                                Если вы не получили письмо, нажмите кнопку ниже для повторной отправки.
                            </p>
                        </div>

                        <div class="verification-actions">
                            <div class="action-buttons">
                                <form method="POST" action="{{ route('verification.send') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-verification">
                                        <i class="fas fa-paper-plane"></i>
                                        Отправить ссылку еще раз
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary">
                                        <i class="fas fa-sign-out-alt"></i>
                                        Выйти из аккаунта
                                    </button>
                                </form>
                            </div>

                            <div class="verification-help">
                                <h4><i class="fas fa-question-circle"></i> Не приходит письмо?</h4>
                                <ul>
                                    <li>Проверьте папку "Спам" или "Рассылки"</li>
                                    <li>Убедитесь, что ввели правильный email при регистрации</li>
                                    <li>Подождите несколько минут - письма могут приходить с задержкой</li>
                                    <li>Если проблема сохраняется, свяжитесь с поддержкой</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.upload-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    margin: 30px 0;
}

.upload-header {
    background: linear-gradient(135deg, #FF6B35 0%, #4CAF50 100%);
    color: white;
    padding: 40px;
    text-align: center;
}

.upload-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.upload-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
}

.upload-body {
    padding: 40px;
}

.verification-content {
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
}

.verification-icon {
    font-size: 5rem;
    color: #FF6B35;
    margin-bottom: 20px;
}

.verification-icon i {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.verification-text h3 {
    color: #333;
    margin-bottom: 20px;
    font-size: 1.8rem;
}

.verification-text p {
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 15px;
    color: #555;
}

.verification-note {
    background: #fff8e1;
    border-left: 4px solid #ffc107;
    padding: 15px;
    border-radius: 10px;
    margin: 25px 0;
    text-align: left;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 30px;
    border-left: 4px solid #28a745;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 30px;
    border-left: 4px solid #dc3545;
}

.verification-actions {
    margin-top: 40px;
}

.action-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.btn {
    padding: 15px 30px;
    border-radius: 15px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.btn-primary {
    background: linear-gradient(135deg, #FF6B35 0%, #FF8B53 100%);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #E55A2B 0%, #FF6B35 100%);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}

.btn-verification {
    background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
}

.btn-verification:hover {
    background: linear-gradient(135deg, #45a049 0%, #3d8b40 100%);
}

.verification-help {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 25px;
    text-align: left;
    border: 2px solid #e0e0e0;
}

.verification-help h4 {
    color: #333;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.verification-help h4 i {
    color: #FF6B35;
}

.verification-help ul {
    list-style: none;
    padding-left: 0;
}

.verification-help li {
    padding: 8px 0;
    padding-left: 25px;
    position: relative;
    color: #555;
}

.verification-help li:before {
    content: "•";
    color: #4CAF50;
    font-size: 1.5rem;
    position: absolute;
    left: 0;
    top: 4px;
}

@media (max-width: 768px) {
    .upload-header {
        padding: 30px 20px;
    }
    
    .upload-title {
        font-size: 2rem;
    }
    
    .upload-body {
        padding: 30px 20px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 15px;
    }
    
    .btn {
        width: 100%;
    }
    
    .verification-icon {
        font-size: 4rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const resendButton = document.querySelector('.btn-verification');
    
    if (resendButton) {
        resendButton.addEventListener('click', function(e) {
            // Показываем загрузку
            const originalText = resendButton.innerHTML;
            resendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Отправка...';
            resendButton.disabled = true;
            
            // Через 3 секунды возвращаем исходный текст
            setTimeout(() => {
                resendButton.innerHTML = originalText;
                resendButton.disabled = false;
            }, 3000);
        });
    }
    
    // Анимация появления
    const content = document.querySelector('.verification-content');
    if (content) {
        content.style.opacity = '0';
        content.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            content.style.transition = 'all 0.6s ease';
            content.style.opacity = '1';
            content.style.transform = 'translateY(0)';
        }, 100);
    }
});
</script>
@endsection