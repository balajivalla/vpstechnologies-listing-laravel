<x-mail::message>
# Introduction

Hello {{ $vendor->name }},

We reviewed your Aadhaar document and it was rejected for the following reason:

> {{ $reason }}

Please re-upload a clear copy of your Aadhaar (front/back) and ensure:
- The image is clear and readable
- The file contains the entire card
- No editing or watermarks

<x-mail::button :url="route('vendor.profile')">
Re-upload Aadhaar
</x-mail::button>

Thanks,<br>
{{ config('app.name') }} Team
</x-mail::message>
