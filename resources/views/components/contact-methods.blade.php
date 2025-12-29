@php
    use App\Models\ContactSetting;
    $contacts = ContactSetting::getContacts();
@endphp

<div class="support-methods">
    <!-- Email поддержки -->
    @if($contacts->email)
    <div class="support-method">
        <div class="support-icon">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="support-details">
            <h3>Email</h3>
            <p class="support-description">{{ $contacts->email_description }}</p>
            <a href="mailto:{{ $contacts->email }}" class="support-link">{{ $contacts->email }}</a>
        </div>
    </div>
    @endif
    
    <!-- Telegram поддержки -->
    @if($contacts->telegram)
    <div class="support-method">
        <div class="support-icon">
            <i class="fab fa-telegram"></i>
        </div>
        <div class="support-details">
            <h3>Telegram</h3>
            <p class="support-description">{{ $contacts->telegram_description }}</p>
            @if($contacts->telegram_link)
                <a href="{{ $contacts->telegram_link }}" target="_blank" class="support-link">{{ $contacts->telegram }}</a>
            @else
                <span class="support-link">{{ $contacts->telegram }}</span>
            @endif
        </div>
    </div>
    @endif
    
    <!-- WhatsApp -->
    @if($contacts->whatsapp)
    <div class="support-method">
        <div class="support-icon">
            <i class="fab fa-whatsapp"></i>
        </div>
        <div class="support-details">
            <h3>WhatsApp</h3>
            <p class="support-description">{{ $contacts->whatsapp_description }}</p>
            <a href="{{ $contacts->whatsAppLink }}" target="_blank" class="support-link">{{ $contacts->whatsapp }}</a>
        </div>
    </div>
    @endif
</div>