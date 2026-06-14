@props(['highlight' => false])

<div @class([
    'card p-3 d-flex flex-column border-0',
    'border-start border-4 border-danger' => $highlight,
])>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            {{ $slot }}
        </div>
        <div class="d-flex gap-2 ms-3">
            {{ $buttons ?? '' }}
        </div>
    </div>
</div>
