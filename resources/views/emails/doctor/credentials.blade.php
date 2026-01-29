<x-mail::message>
# Welcome to {{ config('app.name') }}

Hello Dr. {{ $user->name }},

Your doctor account has been created by the administrator. You can now log in using the credentials below:

**Email:** {{ $user->email }}
**Password:** {{ $password }}

<x-mail::button :url="route('login')">
Login to Your Account
</x-mail::button>

For security reasons, we recommend changing your password after your first login.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
