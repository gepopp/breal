@php($text = \App\Mail\NewContactRequestAdminMail::markdownText(...))
<x-mail::message>
# CSP-Verstöße vom {{ $firstDay->format('d.m.') }} bis {{ $lastDay->format('d.m.Y') }}

@if(array_sum(array_column($violations, 'enforced')) > 0)
Als blockiert gezählte Zugriffe hat der Browser verhindert, dort kann auf der Seite etwas fehlen.
@else
Die Richtlinie meldet nur, es wurde nichts blockiert.
@endif

@foreach($groups as $heading => $group)
## {{ $heading }}

@foreach($group as $violation)
**{!! $text($violation['blocked'] ?: 'unbekannt') !!}** ({!! $text($violation['directive']) !!}): {{ $violation['count'] }} {{ $violation['count'] === 1 ? 'Eintrag' : 'Einträge' }}{{ $violation['enforced'] > 0 ? ', davon '.$violation['enforced'].' blockiert' : '' }}

- Seiten: {!! $text(implode(', ', $violation['pages'])) !!}{{ $violation['page_count'] > count($violation['pages']) ? ' und '.($violation['page_count'] - count($violation['pages'])).' weitere' : '' }}
@if($violation['source'] !== '')
- Ausgelöst von: {!! $text($violation['source']) !!}
@endif

@endforeach
@endforeach
@if($hidden > 0)
{{ $hidden }} weitere Verstöße stehen nur im Protokoll.

@endif
Derselbe Verstoß wird pro Seite höchstens einmal pro Stunde gezählt. „Neu“ heißt: kam in den älteren, noch vorhandenen Protokollen nicht vor.

[Protokoll öffnen]({{ route('log-viewer.index') }})
</x-mail::message>
