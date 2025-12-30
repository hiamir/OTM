<x-mail::message>
# New Password
Your new password was generated and keep this password safe. It is highly recommended wot change the password as soon as possible.
<x-mail::panel>
<span style="font-weight: bold; font-size: large; color: #991b1b">{{ $password }}</span>
</x-mail::panel>
Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
