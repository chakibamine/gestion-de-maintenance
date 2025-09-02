<x-mail::message>
# Vérification de votre adresse email

Bonjour,

Votre code de vérification (OTP) est:

## {{ $otp }}

Ce code est valide pendant 15 minutes. Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet e-mail.

Merci,<br>
{{ config('app.name') }}
</x-mail::message>
