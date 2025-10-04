@php
    use Carbon\Carbon;
@endphp

<div style="max-width:600px;margin:0 auto;background:#fff;border-radius:18px;box-shadow:0 4px 24px rgba(0,0,0,0.08);overflow:hidden;border:1px solid #f3f3f3;font-family:'Segoe UI',Arial,sans-serif;">
    <!-- Header -->
    <div style="background:linear-gradient(90deg,#e53935 0%,#d32f2f 100%);padding:32px 24px 24px;color:#fff;position:relative;">
        <div style="text-align:center;margin-bottom:16px;">
            <h1 style="margin:0;font-size:1.8rem;font-weight:700;letter-spacing:2px;">Yeni Müraciət</h1>
            <p style="margin:4px 0;font-size:1rem;">Vakansiya üçün yeni müraciət gəldi</p>
            <p style="font-size:0.9rem;color:#ffeaea;">{{ Carbon::now()->locale('az')->isoFormat('D MMMM YYYY - HH:mm') }}</p>
        </div>
    </div>

    <!-- Content -->
    <div style="padding:32px 24px 24px;background:linear-gradient(180deg,#fafafa 0%,#fff 100%);">

        <!-- Full Name -->
        <x-info-block label="Ad Soyad" icon="user">
            {{ $application->full_name }}
        </x-info-block>

        <!-- Email -->
        <x-info-block label="Email Ünvanı" icon="mail">
            {{ $application->email }}
        </x-info-block>

        <!-- Telefon -->
        <x-info-block label="Əlaqə Nömrəsi" icon="phone">
            {{ $application->phone }}
        </x-info-block>

        <!-- Cover Letter -->
        @if($application->cover_letter)
        <x-info-block label="Müraciət Məktubu" icon="message">
            {{ $application->cover_letter }}
        </x-info-block>
        @endif

        <!-- CV -->
        @if($application->cv_path)
        <x-info-block label="CV Faylı" icon="file">
            <a href="{{ asset('storage/'.$application->cv_path) }}" target="_blank">CV-i Yüklə</a>
        </x-info-block>
        @endif

        <!-- Footer -->
        <div style="margin-top:32px;padding-top:18px;border-top:1px solid #eee;">
            <div style="text-align:center;color:#999;font-size:0.95rem;">
                Bu mesaj <strong>Innomed</strong> saytının vakansiya formu vasitəsilə göndərilmişdir.
            </div>
        </div>
    </div>
</div>
