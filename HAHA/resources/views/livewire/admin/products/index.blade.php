<div>
    {{-- Mini Navigation Bar --}}
    <div class="card mb-4">
        <div class="card-body p-0">
            <ul class="nav nav-tabs" id="managementTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab" aria-controls="categories" aria-selected="false">
                        <i class="fa-solid fa-list"></i> Categories
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab" aria-controls="products" aria-selected="true">
                        <i class="fa-solid fa-box-open"></i> Products
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content" id="managementTabsContent">
        {{-- Categories Tab --}}
        <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
            <div class="card card-primary card-outline card-outline-tabs mb-4" id="category-table">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Product Categories</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductCategory">
                        <i class="fa-solid fa-plus"></i> Add Category
                    </button>
                </div>
                <div class="card-body">
                    <div class="col-sm-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <label>Show:</label>
                                <select wire:model.live="perPage" class="perPageSelect">
                                    <option>5</option>
                                    <option>10</option>
                                    <option>15</option>
                                    <option>20</option>
                                    <option>25</option>
                                    <option>50</option>
                                    <option>100</option>
                                </select>
                                <label>Entries</label>
                            </div>
                            <input type="search" class="form-control" style="width: 198px;" placeholder="Search Categories"
                                id="search" wire:model.live="search">
                        </div>
                    </div>
                    
                    <table class="table table-hovered table-bordered">
                        <thead class="bg-dark">
                            <tr>
                                <th wire:click="handleSortBy('id')" style="cursor: pointer;">
                                    ID
                                </th>
                                <th wire:click="handleSortBy('category_name')" style="cursor: pointer;">
                                    Category Name
                                </th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($product_categories as $product_category)
                            <tr>
                                <td>{{ $product_category->id }}</td>
                                <td>{{ $product_category->category_name }}</td>
                                <td style="max-width: 550px;">{{ $product_category->category_description }}</td>
                                <td style="max-width: 100px;">
                                    <div class="dropdown dropup">
                                        <span class="badge badge-pill badge-primary py-2" id="dropdownMenuButton"
                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i style="font-size: 18px; cursor: pointer;"
                                                class="fas fa-plus-circle fa-fw rounded-circle"></i>
                                        </span>
                                        <div class="dropdown-menu text-center p-2" aria-labelledby="dropdownMenuButton">
                                            <a href="#" class="btn btn-primary mt-1 form-control" data-bs-toggle="modal"
                                                data-bs-target="#editProductCategory"
                                                wire:click="editCategory({{ $product_category->id }})"><i
                                                    class="fa-light fa-pen-to-square"></i> Update</a>
                                            <a href="#" class="btn btn-danger mt-1 form-control" data-bs-toggle="modal"
                                                data-bs-target="#deleteProductCategory"
                                                wire:click="deleteCategory({{ $product_category->id }})"><i
                                                    class="fa-solid fa-trash"></i> Remove</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Products Tab --}}
        <div class="tab-pane fade show active" id="products" role="tabpanel" aria-labelledby="products-tab">
            <div class="card">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Products</h5>
                    <div>
                        <span class="text-white">Product Name: {{ $product_name ?: 'Not set' }}</span>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProduct">
                            <i class="fa-solid fa-plus"></i> Add Product
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="col-sm-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <label>Show:</label>
                                <select wire:model.live="perPage" class="perPageSelect">
                                    <option>5</option>
                                    <option>10</option>
                                    <option>15</option>
                                    <option>20</option>
                                    <option>25</option>
                                    <option>50</option>
                                    <option>100</option>
                                </select>
                                <label>Entries</label>
                            </div>
                            <div class="d-flex gap-2">
                                <input type="search" class="form-control" style="width: 198px;" placeholder="Search Products"
                                    wire:model.live.debounce.200ms="search">
                                <select name="product_category" id="product_category" class="form-select" style="width: 180px;"
                                    wire:model.live="category_filter">
                                    <option value="All">(Filter category) All</option>
                                    @foreach ($product_categories as $category)
                                    <option key={{ $category->id }} value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive" id="product-table" style="max-height: 500px;">
                        <table class="table table-hovered table-bordered">
                            <thead class="bg-dark">
                                <tr>
                                    <th wire:click="handleSortBy('product_code')" style="cursor: pointer;">
                                        Product Code
                                    </th>
                                    <th>Product Image</th>
                                    <th wire:click="handleSortBy('product_name')" style="cursor: pointer;">
                                        Product Name
                                    </th>
                                    <th>Supplier</th>
                                    <th wire:click="handleSortBy('product_stock')" style="cursor: pointer;">
                                        Stock(s)
                                    </th>
                                    <th wire:click="handleSortBy('product_price')" style="cursor: pointer;">
                                        Price
                                    </th>
                                    <th wire:click="handleSortBy('product_status')" style="cursor: pointer;">
                                        Status
                                    </th>
                                    <th wire:click="handleSortBy('product_category_id')" style="cursor: pointer;">
                                        Category
                                    </th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                <tr key={{ $product->id }}>
                                    <td>{{ $product->product_code }}</td>
                                    <td>
                                        @if($product->product_image)
                                            <img src="{{ $this->getImageUrl($product->product_image) }}"
                                                style="height: 50px; width: 60px; border-radius: 5px; object-fit: cover;"
                                                alt="{{ $product->product_name }}">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center" 
                                                 style="height: 50px; width: 60px; border-radius: 5px; background-color: #f8f9fa; border: 1px solid #dee2e6;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-capitalize">{{ $product->product_name }}</td>
                                    <td>
                                        @if($product->supplier)
                                            <span class="badge bg-info">{{ $product->supplier->name }}</span>
                                        @else
                                            <span class="text-muted">No Supplier</span>
                                        @endif
                                    </td>
                                    @if ($product->product_stock)
                                    <td>
                                        <span>{{ number_format($product->product_stock) }} PC(s)</span>
                                        @if ($product->isLowStock)
                                            <span class="badge bg-warning ms-2">Low Stock</span>
                                        @endif
                                    </td>
                                    @else
                                    <td><span class="badge badge-warning">OUT OF STOCK</span></td>
                                    @endif
                                    <td>&#8369;{{ number_format($product->product_price, 2, '.', ',') }} @if($product->product_old_price !== null) <span class="text-decoration-line-through text-muted">- &#8369;{{ number_format($product->product_old_price, 2, '.', ',') }}</span> @endif</td>
                                    <td class="text-center">
                                        @if ($product->product_status == 'Available')
                                        <div class="custom-control custom-switch">
                                            <input wire:click="statusChange({{ $product->id }})" type="checkbox"
                                                class="custom-control-input" id="customSwitch1{{ $product->id }}" checked>
                                            <label class="custom-control-label" style="cursor: pointer;"
                                                for="customSwitch1{{ $product->id }}"></label>
                                        </div>
                                        @else
                                        <div class="custom-control custom-switch">
                                            <input wire:click="statusChange({{ $product->id }})" type="checkbox"
                                                class="custom-control-input" id="customSwitch1{{ $product->id }}">
                                            <label class="custom-control-label" style="cursor: pointer;"
                                                for="customSwitch1{{ $product->id }}"></label>
                                        </div>
                                        @endif
                                    </td>
                                    <td>{{ $product->product_category->category_name }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <span class="badge badge-pill badge-primary py-2" id="dropdownMenuButton"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i style="font-size: 18px; cursor: pointer;"
                                                    class="fas fa-plus-circle fa-fw rounded-circle"></i>
                                            </span>
                                            <div class="dropdown-menu text-center p-2" aria-labelledby="dropdownMenuButton">
                                                <a href="#" class="btn btn-warning mt-1 form-control" data-bs-toggle="modal"
                                                    data-bs-target="#viewProduct" wire:click="view({{ $product->id }})"><i
                                                        class="fa-solid fa-eye"></i>
                                                    View</a>
                                                <a href="#" class="btn btn-primary mt-1 form-control" data-bs-toggle="modal"
                                                    data-bs-target="#updateProduct" wire:click="edit({{ $product->id }})"><i
                                                        class="fa-light fa-pen-to-square"></i> Update</a>
                                                <a href="#" class="btn btn-danger mt-1 form-control" data-bs-toggle="modal"
                                                    data-bs-target="#deleteProduct" wire:click="delete({{ $product->id }})"><i
                                                        class="fa-solid fa-trash"></i> Remove</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                @if (!empty($search) && $products->count() === 0)
                                <td colspan="9" class="text-center">
                                    <h6>"{{ $search }}" not found.</h6>
                                </td>
                                @elseif($products->count() === 0)
                                <td colspan="9" class="text-center">
                                    <h6>No data found.</h6>
                                </td>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Product Management Modals --}}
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
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-exclamation-triangle fa-4x text-danger"></i>
                        </div>
                        <h5 class="text-danger mb-3">Are you sure you want to delete this product?</h5>
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">{{ $productToDelete->product_name }}</h6>
                                <p class="card-text text-muted">{{ $productToDelete->product_description }}</p>
                                <div class="row">
                                    <div class="col-6">
                                        <strong>Price:</strong> ₱{{ number_format($productToDelete->product_price, 2) }}
                                    </div>
                                    <div class="col-6">
                                        <strong>Stock:</strong> {{ $productToDelete->product_stock }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-warning me-2"></i>
                            <strong>Warning:</strong> This action cannot be undone. All associated data will be permanently deleted.
                        </div>
                    </div>
                    @else
                    <div class="text-center">
                        <div class="spinner-border text-danger" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading product details...</p>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    @if ($productToDelete)
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" wire:click="resetDeleteProduct">
                        <i class="fa-solid fa-times me-2"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-danger" wire:click="deleteProduct">
                        <i class="fa-solid fa-trash me-2"></i> Delete Product
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Add Product-->
    <div wire:ignore.self class="modal fade" id="addProduct" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false"
        wire:init="generateProductCode">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h3 class="modal-title" id="exampleModalLongTitle">
                        <i class="fa-solid fa-plus me-2"></i>Add Product
                    </h3>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="product_image" class="form-label fw-bold">
                                        <i class="fa-solid fa-image me-1"></i>Product Image:
                                    </label>
                                    <input type="file" accept=".png, .jpg, .jpeg, .gif" class="form-control @error('product_image') is-invalid @enderror"
                                        id="product_image" wire:model.live="product_image" required>
                                    
                                    @if ($product_image && in_array($product_image->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif']))
                                    <div class="mt-2 text-center">
                                        <img src="{{ $product_image->temporaryUrl() }}" 
                                             style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 2px solid #28a745;"
                                             class="img-thumbnail">
                                        <p class="text-success small mt-1">Image Preview</p>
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
                                    <div class="invalid-feedback">
                                        <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                        {{ $message }} (jpg, jpeg, png, gif) is only accepted.
                                    </div>
                                    @enderror
                                    
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Maximum file size: 10MB. Supported formats: JPG, JPEG, PNG, GIF
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="product_code">Product Code:</label>
                                    <input type="text" id="product_code" class="form-control @error('product_code') is-invalid @enderror" name="product_code"
                                        wire:model.live="product_code" placeholder="Auto-generated" readonly>
                                    @error('product_code')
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
                                    <label for="product_name">Product Name:</label>
                                    <input type="text" class="form-control" id="product_name" placeholder="Product Name"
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
                                    <input type="number" id="product_old_price" placeholder="Product Old Price (Optional)" name="product_old_price"
                                        wire:model.live.debounce.200ms="product_old_price" class="form-control">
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
                                    <input type="number" id="product_stock" placeholder="Product Stock" name="product_stock"
                                        wire:model.live.debounce.200ms="product_stock" class="form-control @error('product_stock') is-invalid @enderror" required min="0" step="1">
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
                                        <option selected hidden="true">Select Supplier</option>
                                        <option disabled>Select Supplier</option>
                                        @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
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
                                    <label for="product_description">Product Description:</label>
                                    <textarea class="form-control" id="product_description" placeholder="Product Description"
                                        wire:model.live.debounce.200ms="product_description" rows="4" required></textarea>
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
                    <button type="button" class="btn btn-primary text-white" wire:click="addProduct">
                        <i class="fa-solid fa-plus me-2"></i> Add Product
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-times me-2"></i> Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
    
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
                                    id="product_image" wire:model.defer="product_image">
                                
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
                                    <div style="display: inline-block;">
                                        <img src="{{ $this->getImageUrl($product_image_url) }}" 
                                             style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 2px solid #dee2e6; display: block;"
                                             class="img-thumbnail"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        
                                    </div>
                                    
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
                                <label for="supplier_id">Supplier:</label>
                                <select class="form-select" id="supplier_id"
                                    wire:model.live.debounce.200ms="supplier_id">
                                    <option selected hidden="true">Select Supplier</option>
                                    <option disabled>Select Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                <span class="text-danger">*{{ $message ?? '' }}</span>
                                @enderror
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
                        wire:click="update" onclick="console.log('Update button clicked');" id="updateProductBtn">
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
    
    <!-- Modal View Product -->
    <div wire:ignore.self class="modal fade" id="viewProduct" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h3 class="modal-title" id="exampleModalLongTitle">Product Info</h3>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span class="float-right" aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if ($productView)
                    <div class="row justify-content-center">
                        <div class="card w-100 shadow-none">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        @if($productView->product_image)
                                            <div>
                                                <img src="{{ $this->getImageUrl($productView->product_image) }}"
                                                    alt="{{ $productView->product_name }}" 
                                                    class="img-fluid"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"><br>
                                                
                                                <div class="d-flex align-items-center justify-content-center" 
                                                     style="height: 200px; background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; display: none;">
                                                    <div class="text-center">
                                                        <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                                        <p class="text-muted">Image not found</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center" 
                                                 style="height: 200px; background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px;">
                                                <div class="text-center">
                                                    <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                                    <p class="text-muted">No image available</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <h4
                                            class="text-center text-capitalize border-bottom border-secondary py-2 border-1">
                                            {{ $productView->product_name }}</h4>
                                        <p class="d-flex justify-content-between"><strong>Product Code:</strong>
                                            <strong>{{ $productView->product_code }}</strong>
                                        </p>
                                        <p class="d-flex justify-content-between"><strong>Category:</strong>
                                            {{ $productView->product_category->category_name }}</p>
                                        <p class="d-flex justify-content-between"><strong>Status:</strong>
                                            @if ($productView->product_status === 'Available')
                                            <td><span class="badge badge-success">AVAILABLE</span></td>
                                            @else
                                            <td><span class="badge badge-danger">NOT AVAILABLE</span></td>
                                            @endif
                                        </p>
                                        <p class="d-flex justify-content-between"><strong>Stock(s):</strong>
                                            @if ($productView->product_stock)
                                            <span>{{ number_format($productView->product_stock) }}</span>
                                            @else
                                            <span class="badge badge-warning">OUT OF STOCK</span>
                                            @endif
                                        </p>
                                        <p class="d-flex justify-content-between"><strong>Price:</strong>
                                            &#8369;{{ number_format($productView->product_price, 2, '.', ',') }}</p>
                                        <p class="d-flex justify-content-between"><strong>Sold(s):</strong>
                                            {{ number_format($productView->product_sold) }}</p>
                                        <p class="d-flex justify-content-between"><strong>Rating(s):</strong>
                                            <span>
                                                @for ($i = 1; $i <= 5; $i++) @if ($i <=$productView->product_rating)
                                                    <i class="fa-solid fa-star"></i>
                                                    @else
                                                    <i class="fa-light fa-star"></i>
                                                    @endif
                                                    @endfor
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <p class="text-center mt-3 border-top border-1 py-3 border-secondary">
                                        <strong>Product
                                            Description <br></strong>
                                        {{ $productView->product_description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="row justify-content-center">
                        <div class="card w-100 shadow-none">
                            <div class="card-body">
                                <div class="row">
                                    <!-- Image Placeholder -->
                                    <div class="col-md-6 text-center">
                                        <div class="placeholder-glow">
                                            <div class="placeholder w-100" style="height: 250px;"></div>
                                        </div>
                                    </div>
                        
                                    <!-- Text Placeholder -->
                                    <div class="col-md-6">
                                        <div class="placeholder-glow mb-3">
                                            <span class="placeholder col-6"></span>
                                        </div>
                                        <div class="placeholder-glow">
                                            <span class="placeholder col-12"></span>
                                        </div>
                                        <div class="placeholder-glow">
                                            <span class="placeholder col-10"></span>
                                        </div>
                                        <div class="placeholder-glow">
                                            <span class="placeholder col-8"></span>
                                        </div>
                                        <div class="placeholder-glow">
                                            <span class="placeholder col-9"></span>
                                        </div>
                                        <div class="placeholder-glow">
                                            <span class="placeholder col-7"></span>
                                        </div>
                                    </div>
                                </div>
                        
                                <!-- Description Placeholder -->
                                <div class="col-md-12 mt-4">
                                    <div class="placeholder-glow mb-3">
                                        <span class="placeholder col-6"></span>
                                    </div>
                                    <div class="placeholder-glow">
                                        <span class="placeholder col-12"></span>
                                    </div>
                                    <div class="placeholder-glow">
                                        <span class="placeholder col-11"></span>
                                    </div>
                                    <div class="placeholder-glow">
                                        <span class="placeholder col-10"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeViewModal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Add Product Category -->
    <div wire:ignore.self class="modal fade" id="addProductCategory" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h3 class="modal-title" id="exampleModalLongTitle">
                        <i class="fa-solid fa-plus me-2"></i>Add Product Category
                    </h3>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="category_name" class="form-label fw-bold">
                                    <i class="fa-solid fa-tag me-1"></i>Category Name:
                                </label>
                                <input type="text" 
                                       wire:model="category_name" 
                                       class="form-control @error('category_name') is-invalid @enderror" 
                                       placeholder="Enter Category Name"
                                       required>
                                @error('category_name')
                                <div class="invalid-feedback">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Enter a unique category name (cannot be "Manual")
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="category_description" class="form-label fw-bold">
                                    <i class="fa-solid fa-align-left me-1"></i>Category Description:
                                </label>
                                <textarea id="category_description" 
                                          name="category_description"
                                          wire:model="category_description" 
                                          placeholder="Enter a detailed description for this category..." 
                                          class="form-control @error('category_description') is-invalid @enderror"
                                          rows="5" 
                                          required></textarea>
                                @error('category_description')
                                <div class="invalid-feedback">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Provide a detailed description of what this category represents
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-primary text-white" wire:loading.attr='disabled'
                        wire:target='addProductCategory' wire:click="addProductCategory" wire:prevent>
                        <div wire:loading wire:target='addProductCategory'>
                            <span class="spinner-border spinner-border-sm me-2"></span> Adding Category...
                        </div>
                        <div wire:loading.remove wire:target='addProductCategory'>
                            <i class="fa-solid fa-plus me-2"></i> Add Product Category
                        </div>
                    </button>
                    <button class="btn btn-outline-warning" wire:target='resetInputs' wire:loading.attr='disabled'
                        wire:click="resetInputs">
                        <div wire:loading wire:target='resetInputs'>
                            <span class="spinner-border spinner-border-sm me-2"></span> Resetting...
                        </div>
                        <div wire:loading.remove wire:target='resetInputs'>
                            <i class="fa-solid fa-rotate me-2"></i> Reset Inputs
                        </div>
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-times me-2"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Edit Product Category -->
    <div wire:ignore.self class="modal fade" id="editProductCategory" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-bs-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h3 class="modal-title" id="exampleModalLongTitle">
                        <i class="fa-solid fa-edit me-2"></i>Edit Product Category
                    </h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($productCategoryEdit)
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="category_name" class="form-label fw-bold">
                                    <i class="fa-solid fa-tag me-1"></i>Category Name:
                                </label>
                                <input type="text" 
                                       wire:model="category_name" 
                                       class="form-control @error('category_name') is-invalid @enderror" 
                                       placeholder="Enter Category Name"
                                       required>
                                @error('category_name')
                                <div class="invalid-feedback">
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
                                <label for="category_description" class="form-label fw-bold">
                                    <i class="fa-solid fa-align-left me-1"></i>Category Description:
                                </label>
                                <textarea id="category_description" 
                                          name="category_description"
                                          wire:model="category_description" 
                                          placeholder="Enter a detailed description for this category..." 
                                          class="form-control @error('category_description') is-invalid @enderror"
                                          rows="5" 
                                          required></textarea>
                                @error('category_description')
                                <div class="invalid-feedback">
                                    <i class="fa-solid fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center fw-4 fs-4">
                        <div class="spinner-border"></div> Getting product category's information...
                    </div>
                    @endif
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-warning text-white" wire:target='updateCategory' wire:loading.attr='disabled'
                        wire:click="updateCategory">
                        <div wire:loading wire:target='updateCategory'>
                            <span class="spinner-border spinner-border-sm me-2"></span> Updating...
                        </div>
                        <div wire:loading.remove wire:target='updateCategory'>
                            <i class="fa-solid fa-save me-2"></i> Update Category
                        </div>
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-times me-2"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Delete Product Category -->
    <div wire:ignore.self class="modal fade" id="deleteProductCategory" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h4 class="modal-title">
                        <i class="fa-solid fa-exclamation-triangle me-2"></i>Delete Product Category
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($productCategoryToDelete)
                        <div class="text-center">
                            <div class="mb-3">
                                <i class="fas fa-exclamation-triangle fa-4x text-danger"></i>
                            </div>
                            <h5 class="text-danger mb-3">Are you sure you want to delete this category?</h5>
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $productCategoryToDelete->category_name }}</h6>
                                    <p class="card-text text-muted">{{ $productCategoryToDelete->category_description }}</p>
                                </div>
                            </div>
                            @if($productCategoryToDelete->products()->count() > 0)
                                <div class="alert alert-warning mt-3">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Warning:</strong> This category has {{ $productCategoryToDelete->products()->count() }} associated products that will also be deleted.
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center">
                            <div class="spinner-border text-danger" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading category details...</p>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-times me-2"></i> Cancel
                    </button>
                    @if($productCategoryToDelete)
                        <button class="btn btn-danger" wire:click="deleteCategory({{ $productCategoryToDelete->id }})" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="deleteCategory">
                                <i class="fa-solid fa-trash me-2"></i> Delete Category
                            </span>
                            <span wire:loading wire:target="deleteCategory">
                                <span class="spinner-border spinner-border-sm me-2"></span> Deleting...
                            </span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <style>
@keyframes slideInDown {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

.success-feedback {
    animation: slideInDown 0.5s ease;
}

.btn-success-pulse {
    animation: pulse 0.6s ease;
}

.success-text {
    font-weight: bold;
}
</style>

<script>
document.addEventListener('livewire:init', () => {
    console.log('Livewire initialized for products page');
    
    // Listen for alert events
    Livewire.on('alert', (event) => {
        console.log('Alert event received:', event);
        // Use SweetAlert for better UX
        if (event.title && event.message) {
            Swal.fire({
                title: event.title,
                text: event.message,
                icon: event.type || 'info',
                confirmButtonText: 'OK'
            });
        }
    });
    
    // Debug: Listen for all Livewire events
    Livewire.on('*', (event) => {
        console.log('Livewire event:', event);
    });
    
    // Handle tab switching events
    Livewire.on('switchToProductsTab', () => {
        const productsTab = document.getElementById('products-tab');
        if (productsTab) {
            productsTab.click();
        }
    });
    
    Livewire.on('ensureProductsTabActive', () => {
        const productsTab = document.getElementById('products-tab');
        const productsContent = document.getElementById('products');
        if (productsTab && productsContent) {
            // Remove active class from all tabs
            document.querySelectorAll('.nav-link').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('show', 'active'));
            
            // Add active class to products tab
            productsTab.classList.add('active');
            productsContent.classList.add('show', 'active');
        }
    });
    
    // Handle file upload events
    Livewire.on('file-uploaded', () => {
        console.log('File uploaded successfully');
    });
    
    // Handle modal close events
    Livewire.on('close-modal', (event) => {
        const modalId = event.modalId || 'addProduct';
        const modal = document.getElementById(modalId);
        if (modal) {
            const modalInstance = bootstrap.Modal.getInstance(modal);
            if (modalInstance) {
                modalInstance.hide();
            } else {
                const newModalInstance = new bootstrap.Modal(modal);
                newModalInstance.hide();
            }
        }
    });
    
    // Handle delayed modal close with success feedback
    Livewire.on('close-modal-with-delay', (event) => {
        const modalId = event.modalId || 'updateProduct';
        const delay = event.delay || 1500;
        const modal = document.getElementById(modalId);
        
        if (modal) {
            // Add success animation to the modal
            const modalContent = modal.querySelector('.modal-content');
            if (modalContent) {
                modalContent.style.transition = 'all 0.3s ease';
                modalContent.style.transform = 'scale(0.95)';
                modalContent.style.opacity = '0.8';
            }
            
            setTimeout(() => {
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) {
                    modalInstance.hide();
                } else {
                    const newModalInstance = new bootstrap.Modal(modal);
                    newModalInstance.hide();
                }
            }, delay);
        }
    });
    
    // Handle success feedback display
    Livewire.on('show-success-feedback', (event) => {
        console.log('Success feedback:', event);
        
        // Animate the update button to show success
        const updateBtn = document.getElementById('updateProductBtn');
        if (updateBtn) {
            updateBtn.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                <span class="success-text">Updated Successfully!</span>
            `;
            updateBtn.classList.remove('btn-warning');
            updateBtn.classList.add('btn-success', 'btn-success-pulse');
            updateBtn.disabled = true;
        }
        
        // Show success toast notification
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Success!',
                text: event.message || 'Product updated successfully!',
                icon: 'success',
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }
        
        // Also show a success indicator in the modal
        const updateModal = document.getElementById('updateProduct');
        if (updateModal) {
            const modalBody = updateModal.querySelector('.modal-body');
            if (modalBody) {
                // Create success indicator
                const successIndicator = document.createElement('div');
                successIndicator.className = 'alert alert-success alert-dismissible fade show text-center success-feedback';
                successIndicator.innerHTML = `
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Success!</strong> ${event.message || 'Product updated successfully!'}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                // Insert at the top of modal body
                modalBody.insertBefore(successIndicator, modalBody.firstChild);
                
                // Auto-remove after 3 seconds
                setTimeout(() => {
                    if (successIndicator.parentNode) {
                        successIndicator.remove();
                    }
                }, 3000);
            }
        }
    });
    
    // Handle form reset after successful product addition
    Livewire.on('productAdded', () => {
        console.log('Product added successfully');
        // Reset form if needed
        const addProductModal = document.getElementById('addProduct');
        if (addProductModal) {
            const form = addProductModal.querySelector('form');
            if (form) {
                form.reset();
            }
        }
    });
});
</script>
</div>
