@props(['status'])

@if (session($status))
    <div class="alert alert-{{ $status }}">
        {{ session($status) }}
    </div>
@endif
