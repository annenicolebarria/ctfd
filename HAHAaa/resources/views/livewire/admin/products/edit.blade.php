<!-- Modal Update Product-->
    <div wire:ignore.self class="modal fade" id="updateProduct" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h3 class="modal-title" id="exampleModalLongTitle">
                        <i class="fa-solid fa-edit me-2"></i>Edit Product
                    </h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($productEdit)
                    <!-- Loading State -->
                    <div wire:loading wire:target="edit" class="text-center py-4">
                        <div class="spinner-border text-warning" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading product data...</p>
                    </div>
                    
                    <!-- Product Form -->
                    <div wire:loading.remove wire:target="edit">
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_image" class="form-label fw-bold">
                                    <i class="fa-solid fa-image me-1"></i>Product Image:
                                </label>
                                <input type="file" accept=".png, .jpg, .jpeg, .gif" class="form-control @error('product_image') is-invalid @enderror"
                                    id="product_image" wire:model.live="product_image">
                                
                                @if ($product_image && in_array($product_image->getClientOriginalExtension(),
                                ['jpg', 'jpeg', 'png', 'gif']))
                                <div class="mt-2 text-center">
                                    <img src="{{ $product_image->temporaryUrl() }}" 
                                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 2px solid #28a745;"
                                         class="img-thumbnail">
                                    <p class="text-success small mt-1">New Image Preview</p>
                                </div>
                                @elseif($product_image_url)
                                <div class="mt-2 text-center">
                                    <img src="{{ $product_image_url }}" 
                                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 2px solid #dee2e6;"
                                         class="img-thumbnail">
                                    <p class="text-muted small mt-1">Current Image</p>
                                </div>
                                @else
                                <div class="mt-2 text-center">
                                    <div class="d-flex align-items-center justify-content-center" 
                                         style="width: 120px; height: 120px; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-radius: 8px; margin: 0 auto;">
                                        <div class="text-center">
                                            <i class="fas fa-image fa-2x text-muted"></i>
                                            <p class="text-muted small mb-0">No image</p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @error('product_image')
                                <div class="invalid-feedback">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }} (jpg, jpeg, png, gif) is only accepted.
                                </div>
                                @enderror
                                
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Leave empty to keep current image. Maximum file size: 10MB
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product-code">Product Code:</label>
                                <input type="text" id="product-code" class="form-control" name="product_code"
                                    wire:model.live="product_code" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_name">Product Name:</label>
                                <input type="text" class="form-control" id="product_name" placeholder="Product Name"
                                    wire:model.live.debounce.200ms="product_name" required>
                                @error('product_name')
                                <span class="text-danger">*{{ $message ?? '' }}</span>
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
                                <span class="text-danger">*{{ $message ?? '' }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="product_old_price">Product old price:</label>
                                <input type="number" id="product_old_price" placeholder="Product old price" name="product old price"
                                    wire:model.live.debounce.200ms="product_old_price" class="form-control">
                                @error('product_old_price')
                                <span class="text-danger">*{{ $message ?? '' }}</span>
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
                                <span class="text-danger">*{{ $message ?? '' }}</span>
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
                                <span class="text-danger">*{{ $message ?? '' }}</span>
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
                                <span class="text-danger">*The product category field is required.</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="supplier_id_edit">Supplier:</label>
                                <select class="form-select" id="supplier_id_edit"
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
                                <label for="product_status_edit">Product Status:</label>
                                <select class="form-select" id="product_status_edit"
                                    wire:model.live.debounce.200ms="product_status" required>
                                    <option selected hidden="true">Select Product Status</option>
                                    <option disabled>Select Product Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                                @error('product_status')
                                <span class="text-danger">*The product status field is required.</span>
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
                                <span class="text-danger">*{{ $message ?? '' }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @else
                    <div class="row">
                        <!-- Product Image Placeholder -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Product Image:</label>
                                <div class="placeholder-glow">
                                    <div class="placeholder w-100" style="height: 100px;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Code Placeholder -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Product Code:</label>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-8"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Product Name Placeholder -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Product Name:</label>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-12"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Product Status Placeholder -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Product Status:</label>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-6"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Product Stock Placeholder -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Product Stock:</label>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-12"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Product Price Placeholder -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Product Price:</label>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-10"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Product Category Placeholder -->
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label>Product Category:</label>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-12"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Product Description -->
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="product_description">Description:</label>
                                <textarea class="form-control" id="product_description" placeholder="Product Description"
                                    wire:model.live.debounce.200ms="product_description" rows="4" required></textarea>
                                @error('product_description')
                                <span class="text-danger">*{{ $message ?? '' }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    </div> <!-- End of wire:loading.remove -->
                    @endif
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-warning text-white" wire:target='update' wire:loading.attr='disabled'
                        wire:click="update">
                        <div wire:loading wire:target='update'>
                            <span class="spinner-border spinner-border-sm me-2"></span> Updating Product...
                        </div>
                        <div wire:loading.remove wire:target='update'>
                            <i class="fa-solid fa-save me-2"></i> Update Product
                        </div>
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-times me-2"></i> Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
