@props(['href', 'split', 'name'])
{{-- Logo of a company with two links: "be real" (up to the bar, at "split") leads to the start page of the group, the
     name behind it to the start page of the company. The links carry the names, so the pictures have an empty alt. --}}
<div class="relative">
    {{ $slot }}
    <a href="{{ route('gruppe') }}" aria-label="{{ __('navigation.group_home') }}" class="absolute inset-y-0 left-0" style="width: {{ $split }}"></a>
    <a href="{{ $href }}" aria-label="{{ $name }}" class="absolute inset-y-0 right-0" style="left: {{ $split }}"></a>
</div>
