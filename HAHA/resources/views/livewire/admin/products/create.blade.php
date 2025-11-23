<!-- Modal Add Product-->
    <div wire:ignore.self class="modal fade" id="addProduct" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h3 class="modal-title" id="exampleModalLongTitle">
                        <i class="fa-solid fa-plus-circle me-2"></i>Add New Product
                    </h3>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="create_product_image" class="form-label fw-bold">
                                    <i class="fa-solid fa-image me-1"></i>Product Image:
                                </label>
                                <input type="file" accept=".png, .jpg, .jpeg, .gif" class="form-control"
                                    id="create_product_image" wire:model.live="product_image" required>
                                
                                @if ($product_image && in_array($product_image->getClientOriginalExtension(),
                                ['jpg', 'jpeg', 'png', 'gif']))
                                <div class="mt-2 text-center">
                                    <img src="{{ $product_image->temporaryUrl() }}" 
                                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 2px solid #dee2e6;"
                                         class="img-thumbnail">
                                    <p class="text-muted small mt-1">Preview</p>
                                </div>
                                @else
                                <div class="mt-2 text-center">
                                    <div class="d-flex align-items-center justify-content-center" 
                                         style="width: 120px; height: 120px; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-radius: 8px; margin: 0 auto;">
                                        <div class="text-center">
                                            <i class="fas fa-image fa-2x text-muted"></i>
                                            <p class="text-muted small mb-0">No image selected</p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @error('product_image')
                                <div class="alert alert-danger mt-2 py-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }} (jpg, jpeg, png, gif) is only accepted.
                                </div>
                                @enderror
                                
                                <div class="mt-2" wire:loading wire:target='product_image'>
                                    <div class="d-flex align-items-center text-primary">
                                        <span class="spinner-border spinner-border-sm me-2"></span>
                                        <span>Uploading image...</span>
                                    </div>
                                </div>
                                
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Maximum file size: 10MB. Supported formats: JPG, PNG, GIF
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product-code" class="form-label fw-bold">
                                    <i class="fa-solid fa-barcode me-1"></i>Product Code:
                                </label>
                                <div class="input-group">
                                    <input type="text" id="product-code" class="form-control" name="product_code"
                                        wire:model.live="product_code" readonly placeholder="Click generate to create code">
                                    <button type="button" wire:loading.attr="disabled" wire:target='generateProductCode' 
                                            wire:click="generateProductCode" class="btn btn-outline-primary text-white" 
                                            title="Generate new product code">
                                        <span wire:target='generateProductCode' wire:loading.remove>
                                            <i class="fas fa-rotate"></i> Generate
                                        </span>
                                        <span wire:target='generateProductCode' wire:loading>
                                            <i class="fas fa-rotate fa-spin"></i> Generating...
                                        </span>
                                    </button>
                                </div>
                                @error('product_code')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                                
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Product code will be automatically generated
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_name" class="form-label fw-bold">
                                    <i class="fa-solid fa-tag me-1"></i>Product Name:
                                </label>
                                <input type="text" class="form-control @error('product_name') is-invalid @enderror" 
                                       id="product_name" placeholder="Enter product name"
                                       wire:model.live.debounce.200ms="product_name" required>
                                @error('product_name')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_status">Product Status:</label>
                                <select class="form-select" id="product_status"
                                    wire:model.live.debounce.200ms="product_status" required>
                                    <option selected hidden="true">Select Product Status</option>
                                    <option disabled>Select Product Status</option>
                                    <option value="Available">Available</option>
                                    <option value="Not Available">Not Available</option>
                                </select>
                                @error('product_status')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_old_price">Product Old Price:</label>
                                <input type="number" id="product_old_price" placeholder="Product Old Price" name="product Old Price"
                                    wire:model.live.debounce.200ms="product_old_price" class="form-control" required>
                                @error('product_old_price')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_price">Product Price:</label>
                                <input type="number" id="product_price" name="product_price"
                                    wire:model.live.debounce.200ms="product_price" placeholder="Product Price"
                                    class="form-control" required>
                                @error('product_price')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_stock">Product Stock:</label>
                                <input type="number" id="product_stock" placeholder="Product Stock" name="product Stock"
                                    wire:model.live.debounce.200ms="product_stock" class="form-control" required>
                                @error('product_stock')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_category_id">Product Category:</label>
                                <select class="form-select" id="product_category_id"
                                    wire:model.live.debounce.200ms="product_category_id" required>
                                    <option selected hidden="true">Select Product Category</option>
                                    <option disabled>Select Product Category</option>
                                    @foreach ($product_categories as $product_category)
                                    <option value="{{ $product_category->id }}">
                                        {{ $product_category->category_name }}</option>
                                    @endforeach

                                </select>
                                @error('product_category_id')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="supplier_id">Supplier:</label>
                                <select class="form-select" id="supplier_id"
                                    wire:model.live.debounce.200ms="supplier_id">
                                    <option value="">Select Supplier (Optional)</option>
                                    @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">
                                        {{ $supplier->name }} @if($supplier->company) - {{ $supplier->company }} @endif
                                    </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                <span class="text-danger">*{{ $message }}</span>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Select a supplier to enable automatic low stock notifications
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_status">Product Status:</label>
                                <select class="form-select" id="product_status"
                                    wire:model.live.debounce.200ms="product_status" required>
                                    <option selected hidden="true">Select Product Status</option>
                                    <option disabled>Select Product Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                                @error('product_status')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="product_description">Description:</label>
                                <textarea id="product_description" name="product_description"
                                    wire:model.live.debounce.200ms="product_description" placeholder="Description"
                                    class="form-control" rows="5" required></textarea>
                                @error('product_description')
                                <div class="text-danger mt-2">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button wire:loading.attr='disabled' wire:target='addProduct' type="button" class="btn btn-success"
                        wire:click="addProduct">
                        <div wire:loading wire:target='addProduct'>
                            <span class="spinner-border spinner-border-sm me-2"></span> Adding Product...
                        </div>
                        <div wire:loading.remove wire:target='addProduct'>
                            <i class="fa-solid fa-plus me-2"></i> Add Product
                        </div>
                    </button>
                    <button class="btn btn-warning text-white" wire:target='resetInputs' wire:loading.attr='disabled'
                        wire:click="resetInputs">
                        <div wire:target='resetInputs' wire:loading>
                            <span class="spinner-border spinner-border-sm me-2"></span> Resetting...
                        </div>
                        <div wire:target='resetInputs' wire:loading.remove>
                            <i class="fa-solid fa-rotate me-2"></i> Reset Form
                        </div>
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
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
        const modal = document.getElementById('addProduct');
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
