{{-- resources/views/emails/request-approved.blade.php --}}

<x-mail::message>
# ZiPS - Implementation Request {{ $statusText }}

**Institution:** {{ $orgName ?? '-' }}  
**Project:** {{ $projectName }}  
**Code:** {{ $projectCode ?? '-' }}

{{ $messageText }}

<x-mail::button :url="config('app.url')">
Open ZiPS
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
