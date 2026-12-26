<x-mail::message>
# Eine neue Kontaktanfrage ist eingegangen.

@if($contactRequest->company)
**Bereich:** {{ $contactRequest->company }}
@endif

@if($contactRequest->subject)
{{ $contactRequest->subject }}
@endif

{{ $contactRequest->firstname }} {{ $contactRequest->lastname }}

[{{ $contactRequest->email }}](mailto:{{ $contactRequest->email }})

@if($contactRequest->phone)
[{{ $contactRequest->phone }}]({{ \App\Services\CompanyInfo::telUri($contactRequest->phone) }})
@endif

@if($contactRequest->address)
{{ $contactRequest->address }}
@endif

{!! $contactRequest->message !!}

@php($uploads = $contactRequest->getMedia('uploads'))
@if($uploads->isNotEmpty())
**Anhänge:**

@foreach($uploads as $upload)
- [{!! \App\Mail\NewContactRequestAdminMail::markdownText(\App\Models\ContactRequest::uploadName($upload)) !!}]({{ $upload->getTemporaryUrl(\App\Models\ContactRequest::uploadLinkExpiresAt()) }}){{ $attachedUploads->contains('id', $upload->id) ? '' : ' (nur als Link)' }}
@endforeach

@if($attachedUploads->count() < $uploads->count())
Dateien mit dem Hinweis „nur als Link“ sind zu groß für diese E-Mail. Die Links funktionieren bis {{ \App\Models\ContactRequest::uploadLinkExpiresAt()->format('d.m.Y') }}, danach finden Sie die Dateien im [Backend]({{ url('/admin') }}).
@endif
@endif

</x-mail::message>
