<div>
    @if ($isOpen)
    <div class="modal">
        <div class="modal-content">
            <h3>Edit Post</h3>
            <input wire:model="title" placeholder="Title">
            <textarea wire:model="body" placeholder="Body"></textarea>

            <button wire:click="update">Update</button>
            <button wire:click="closeModal">Cancel</button>
        </div>
    </div>
    @endif
</div>
