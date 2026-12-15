@props(['id' => 'modal', 'title' => ''])

<div class="modal" id="{{ $id }}">
    <div class="modal-content">

        <div class="modal-header">
            <h2>{{ $title }}</h2>
            <button type="button" class="modal-close">&times;</button>
        </div>

        <div class="modal-body">
            {{ $slot }}
        </div>

    </div>
</div>
