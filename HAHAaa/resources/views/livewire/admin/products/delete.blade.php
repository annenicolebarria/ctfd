<!-- Modal Delete Product -->
    <div wire:ignore.self class="modal fade" id="deleteProduct" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h4 class="modal-title">
                        <i class="fa-solid fa-exclamation-triangle me-2"></i>Confirm Product Deletion
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($productToDelete)
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fa-solid fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-2">Warning: This action cannot be undone!</h5>
                            <p class="mb-1">You are about to permanently delete the product:</p>
                            <p class="mb-0">
                                <strong class="text-capitalize">"{{ $productToDelete->product_name }}"</strong>
                                <span class="text-muted">({{ $productToDelete->product_code }})</span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Product Details:</h6>
                            <ul class="list-unstyled">
                                <li><strong>Category:</strong> {{ $productToDelete->product_category->category_name }}</li>
                                <li><strong>Stock:</strong> {{ number_format($productToDelete->product_stock) }} units</li>
                                <li><strong>Price:</strong> ₱{{ number_format($productToDelete->product_price, 2) }}</li>
                                <li><strong>Status:</strong> 
                                    <span class="badge bg-{{ $productToDelete->product_status === 'Available' ? 'success' : 'danger' }}">
                                        {{ $productToDelete->product_status }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            @if($productToDelete->product_image)
                                <h6 class="text-muted">Product Image:</h6>
                                <img src="{{ Storage::exists($productToDelete->product_image) ? Storage::url($productToDelete->product_image) : $productToDelete->product_image }}" 
                                     alt="{{ $productToDelete->product_name }}" 
                                     style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 2px solid #dee2e6;">
                            @endif
                        </div>
                    </div>
                    
                    <div class="alert alert-danger mt-3">
                        <i class="fa-solid fa-info-circle me-2"></i>
                        <strong>Note:</strong> This will also delete the product image and all associated data permanently.
                    </div>
                    @else
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <h6 class="text-muted">Loading product information...</h6>
                    </div>
                    @endif
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" 
                        class="btn btn-danger" 
                        wire:click="deleteProduct" 
                        wire:target="deleteProduct"
                        wire:loading.attr="disabled">
                        <div wire:target="deleteProduct" wire:loading>
                            <span class="spinner-border spinner-border-sm me-2"></span> Deleting Product...
                        </div>
                        <div wire:target="deleteProduct" wire:loading.remove>
                            <i class="fa-solid fa-trash me-2"></i> Yes, Delete Permanently
                        </div>
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" wire:click="resetDeleteProduct">
                        <i class="fa-solid fa-times me-2"></i> Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

<script>
document.addEventListener('livewire:init', () => {
    // Listen for close-modal event
    Livewire.on('close-modal', () => {
        const modal = document.getElementById('deleteProduct');
        if (modal) {
            const modalInstance = bootstrap.Modal.getInstance(modal);
            if (modalInstance) {
                modalInstance.hide();
            } else {
                // If no instance exists, create one and hide
                const newModalInstance = new bootstrap.Modal(modal);
                newModalInstance.hide();
            }
        }
    });
});
</script>