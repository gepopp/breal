@props(['white' => false])
{{-- The "g" hangs below the "be" box, so the file is higher (38) than the other logos (33.8). The class sets the height of
     the box, like for the others; the "g" sticks out below. --}}
<span {{ $attributes }}>
    <img src="{{ asset($white ? 'logos/bereal_verwaltung_white.svg' : 'logos/bereal_verwaltung.svg') }}" alt="be real Verwaltung" class="w-auto max-w-none" style="height: calc(100% * 38 / 33.8)"/>
</span>
