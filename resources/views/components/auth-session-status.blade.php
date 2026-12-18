@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success']) }}>
        <div>{{ $status }}</div>
    </div>
@endif
