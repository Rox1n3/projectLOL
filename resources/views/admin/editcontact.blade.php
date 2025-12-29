@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-edit"></i> Редактирование контактной информации</h4>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <form action="{{ route('admin.updatecontact') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <!-- Email -->
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fas fa-envelope text-primary"></i> Настройки Email</h5>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email адрес</label>
                                            <input type="email" class="form-control" id="email" name="email" 
                                                   value="{{ old('email', $contacts->email) }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="email_description" class="form-label">Описание</label>
                                            <textarea class="form-control" id="email_description" name="email_description" 
                                                      rows="2">{{ old('email_description', $contacts->email_description) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Telegram -->
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fab fa-telegram text-primary"></i> Настройки Telegram</h5>
                                        <div class="mb-3">
                                            <label for="telegram" class="form-label">Никнейм Telegram</label>
                                            <input type="text" class="form-control" id="telegram" name="telegram" 
                                                   value="{{ old('telegram', $contacts->telegram) }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="telegram_link" class="form-label">Ссылка Telegram</label>
                                            <input type="url" class="form-control" id="telegram_link" name="telegram_link" 
                                                   value="{{ old('telegram_link', $contacts->telegram_link) }}" 
                                                   placeholder="https://t.me/username">
                                        </div>
                                        <div class="mb-3">
                                            <label for="telegram_description" class="form-label">Описание</label>
                                            <textarea class="form-control" id="telegram_description" name="telegram_description" 
                                                      rows="2">{{ old('telegram_description', $contacts->telegram_description) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- WhatsApp -->
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fab fa-whatsapp text-success"></i> Настройки WhatsApp</h5>
                                        <div class="mb-3">
                                            <label for="whatsapp" class="form-label">Номер WhatsApp</label>
                                            <input type="text" class="form-control" id="whatsapp" name="whatsapp" 
                                                   value="{{ old('whatsapp', $contacts->whatsapp) }}"
                                                   placeholder="Пример: 87772933877 или +77772933877">
                                            <div class="form-text">
                                                Формат: 87772933877 (для Казахстана)<br>
                                                Или: +77772933877 (с кодом страны)
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="whatsapp_description" class="form-label">Описание</label>
                                            <textarea class="form-control" id="whatsapp_description" name="whatsapp_description" 
                                                      rows="2">{{ old('whatsapp_description', $contacts->whatsapp_description) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Назад в админку
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Сохранить изменения
                            </button>
                        </div>
                    </form>
                    
                    <!-- Предпросмотр WhatsApp ссылки -->
                    @if($contacts->whatsapp)
                    <div class="alert alert-info mt-4">
                        <strong>Предпросмотр WhatsApp ссылки:</strong><br>
                        Номер: {{ $contacts->whatsapp }}<br>
                        Ссылка: <a href="{{ $contacts->whatsAppLink }}" target="_blank">{{ $contacts->whatsAppLink }}</a><br>
                        <small>Нажмите, чтобы проверить работает ли ссылка</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection