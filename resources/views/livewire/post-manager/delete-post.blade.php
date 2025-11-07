<div>
    @if ($isOpen)
    <div class="modal">
        <div class="modal-content">
            <h3>Confirm Delete?</h3>
            <button wire:click="delete">Delete</button>
            <button wire:click="closeModal">Cancel</button>
        </div>
    </div>
    @endif
</div>
