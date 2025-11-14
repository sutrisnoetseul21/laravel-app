<x-mail::message>
# Halo, {{ $userName }}!

Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.

Gunakan kode 6 digit berikut untuk mereset password Anda:

<x-mail::panel>
**{{ $code }}**
</x-mail::panel>

Kode ini hanya berlaku selama 15 menit.

Jika Anda tidak merasa meminta reset password, abaikan email ini.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
