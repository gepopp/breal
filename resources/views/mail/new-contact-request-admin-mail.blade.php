<x-mail::message>
# Eine neue Kontaktanfrage wurde soeben bestätigt.

@if($contactRequest->company)
**Bereich:** {{ $contactRequest->company }}
@endif

{{ $contactRequest->subject }}

{{ $contactRequest->firstname }} {{ $contactRequest->lastname }}

[{{ $contactRequest->email }}](mailto:{{ $contactRequest->email }})

[{{ $contactRequest->phone }}]({{ \App\Services\CompanyInfo::telUri($contactRequest->phone) }})

@if($contactRequest->address)
{{ $contactRequest->address }}
@endif

{!! $contactRequest->message !!}

@php($uploads = $contactRequest->getMedia('uploads'))
@if($uploads->isNotEmpty())
**Anhänge:**

@foreach($uploads as $upload)
- [{!! \App\Mail\NewContactRequestAdminMail::markdownText(\App\Models\ContactRequest::uploadName($upload)) !!}]({{ $upload->getTemporaryUrl(\App\Models\ContactRequest::uploadLinkExpiresAt()) }})
@endforeach
@endif

</x-mail::message>
