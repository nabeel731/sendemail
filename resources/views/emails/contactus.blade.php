<x-mail::message>
# ✉️ New Contact Message

Hello **Admin**,  

You’ve received a new message from the website contact form.

---

<x-mail::panel>
**Name:** {{ $name }}  
@if($email)
**Email:** {{ $email }}  
@endif
@if($subject)
**Subject:** {{ $subject }}  
@endif
</x-mail::panel>

<x-mail::panel>
**Message:**  
{{ $userMessage }}
</x-mail::panel>

---

<x-mail::button :url="url('/')">
Go to Website
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}

<hr style="border:none; border-top:1px solid #ddd; margin-top:25px;">
<p style="font-size:12px; color:#888; text-align:center;">
This email was generated automatically by {{ config('app.name') }}.  
Please do not reply directly.
</p>
</x-mail::message>
