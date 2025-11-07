<div>
    @if ($isOpen)
    <div class="modal">
        <div class="modal-content">
            <h3>Create Post</h3>
            <input wire:model="title" placeholder="Title">
            <textarea wire:model="body" placeholder="Body"></textarea>

            <button wire:click="create">Save</button>
            <button wire:click="closeModal">Cancel</button>
        </div>
    </div>
    @endif
</div>
