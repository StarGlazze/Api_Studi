@component('mail::message')
# Halo, {{ $user['name'] }}!

Selamat datang di aplikasi kami. Terima kasih telah bergabung!

@component('mail::button', ['url' => config('app.url')])
Kunjungi Website
@endcomponent

Salam hangat,<br>
{{ config('app.name') }}
@endcomponent