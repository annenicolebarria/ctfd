<div class="apple-categories-container">
    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1>Product Categories</h1>
            <p class="apple-page-subtitle">Organize and manage your product categories</p>
        </div>
        <div class="apple-page-stats">
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $product_categories->total() }}</div>
                <div class="apple-stat-label">Total Categories</div>
            </div>
            <button class="apple-btn apple-btn-primary" wire:click="$set('showCreateModal', true)">
                <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="16"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
                Add Category
            </button>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="apple-filters-section">
        <div class="apple-filters-row">
            <div class="apple-search-container">
                <svg class="apple-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>
                <input type="search" 
                       class="apple-search-input" 
                       placeholder="Search categories..." 
                       wire:model.live.debounce.300ms="search">
            </div>
            
            <div class="apple-filter-controls">
                <div class="apple-select-container">
                    <select wire:model.live="perPage" class="apple-select">
                        <option value="5">5 per page</option>
                        <option value="10">10 per page</option>
                        <option value="15">15 per page</option>
                        <option value="20">20 per page</option>
                        <option value="25">25 per page</option>
                        <option value="50">50 per page</option>
                        <option value="100">100 per page</option>
                    </select>
                    <svg class="apple-select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="6,9 12,15 18,9"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="apple-categories-grid">
        @forelse ($product_categories as $category)
        <div class="apple-category-card" wire:key="category-{{ $category->id }}">
            <!-- Category Header -->
            <div class="apple-category-header">
                <div class="apple-category-info">
                    <div class="apple-category-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div class="apple-category-details">
                        <h3 class="apple-category-name">{{ $category->category_name }}</h3>
                        <span class="apple-category-id">ID: {{ $category->id }}</span>
                    </div>
                </div>
                <div class="apple-category-actions">
                    <button class="apple-action-btn apple-action-edit" 
                            wire:click="edit({{ $category->id }})"
                            title="Edit Category">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </button>
                    <button class="apple-action-btn apple-action-delete" 
                            wire:click="delete({{ $category->id }})"
                            title="Delete Category">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Category Content -->
            <div class="apple-category-content">
                <div class="apple-category-description">
                    @strlimit($category->category_description, 150)
                </div>
                @if(strlen($category->category_description) > 150)
                <button class="apple-read-more" wire:click="$set('selectedCategory', {{ $category->id }})">
                    Read more...
                </button>
                @endif
            </div>
        </div>
        @empty
        <div class="apple-empty-state">
            <div class="apple-empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <h3 class="apple-empty-title">No categories found</h3>
            <p class="apple-empty-description">
                @if($search)
                    No categories match your search "{{ $search }}".
                @else
                    Start by creating your first product category.
                @endif
            </p>
            @if(!$search)
            <button class="apple-btn apple-btn-primary" wire:click="$set('showCreateModal', true)">
                <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="16"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
                Create First Category
            </button>
            @endif
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($product_categories->hasPages())
    <div class="apple-pagination-container">
        {{ $product_categories->links() }}
    </div>
    @endif

    <!-- Create Category Modal -->
    <div class="apple-modal-overlay" style="display: {{ $showCreateModal ?? false ? 'flex' : 'none' }};" wire:ignore.self>
        <div class="apple-modal">
            <div class="apple-modal-header">
                <h3 class="apple-modal-title">Add Product Category</h3>
                <button type="button" class="apple-modal-close" wire:click="resetInputs">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            <div class="apple-modal-body">
                <div class="apple-form-group">
                    <label class="apple-form-label">Category Name</label>
                    <input type="text" 
                           class="apple-form-input" 
                           wire:model="category_name" 
                           placeholder="Enter category name">
                    @error('category_name') 
                        <span class="apple-form-error">{{ $message }}</span> 
                    @enderror
                </div>

                <div class="apple-form-group">
                    <label class="apple-form-label">Category Description</label>
                    <textarea class="apple-form-textarea" 
                              wire:model="category_description" 
                              rows="4" 
                              placeholder="Enter category description"></textarea>
                    @error('category_description') 
                        <span class="apple-form-error">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            <div class="apple-modal-footer">
                <button type="button" class="apple-btn apple-btn-secondary" wire:click="resetInputs">
                    Cancel
                </button>
                <button type="button" class="apple-btn apple-btn-primary" wire:click="addProductCategory" wire:loading.attr="disabled">
                    <div wire:loading wire:target="addProductCategory">
                        <svg class="apple-btn-spinner" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none" opacity="0.25"/>
                            <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                        </svg>
                        Adding...
                    </div>
                    <div wire:loading.remove wire:target="addProductCategory">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="16"/>
                            <line x1="8" y1="12" x2="16" y2="12"/>
                        </svg>
                        Add Category
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="apple-modal-overlay" style="display: {{ $productCategoryEdit ? 'flex' : 'none' }};" wire:ignore.self>
        <div class="apple-modal">
            <div class="apple-modal-header">
                <h3 class="apple-modal-title">Edit Product Category</h3>
                <button type="button" class="apple-modal-close" wire:click="resetInputs">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            <div class="apple-modal-body">
                <div class="apple-form-group">
                    <label class="apple-form-label">Category Name</label>
                    <input type="text" 
                           class="apple-form-input" 
                           wire:model="category_name" 
                           placeholder="Enter category name">
                    @error('category_name') 
                        <span class="apple-form-error">{{ $message }}</span> 
                    @enderror
                </div>

                <div class="apple-form-group">
                    <label class="apple-form-label">Category Description</label>
                    <textarea class="apple-form-textarea" 
                              wire:model="category_description" 
                              rows="4" 
                              placeholder="Enter category description"></textarea>
                    @error('category_description') 
                        <span class="apple-form-error">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            <div class="apple-modal-footer">
                <button type="button" class="apple-btn apple-btn-secondary" wire:click="resetInputs">
                    Cancel
                </button>
                <button type="button" class="apple-btn apple-btn-primary" wire:click="update" wire:loading.attr="disabled">
                    <div wire:loading wire:target="update">
                        <svg class="apple-btn-spinner" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none" opacity="0.25"/>
                            <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                        </svg>
                        Updating...
                    </div>
                    <div wire:loading.remove wire:target="update">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Update Category
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Category Modal -->
    <div class="apple-modal-overlay" style="display: {{ $productCategoryToDelete ? 'flex' : 'none' }};" wire:ignore.self>
        <div class="apple-modal apple-modal-danger">
            <div class="apple-modal-header">
                <h3 class="apple-modal-title">Delete Category</h3>
                <button type="button" class="apple-modal-close" wire:click="resetInputs">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            <div class="apple-modal-body">
                @if($productCategoryToDelete)
                <div class="apple-delete-warning">
                    <div class="apple-warning-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                    <div class="apple-warning-content">
                        <h4>Are you sure you want to delete this category?</h4>
                        <p>You are about to delete "<strong>{{ $productCategoryToDelete->category_name }}</strong>". This action cannot be undone.</p>
                    </div>
                </div>
                @endif
            </div>

            <div class="apple-modal-footer">
                <button type="button" class="apple-btn apple-btn-secondary" wire:click="resetInputs">
                    Cancel
                </button>
                <button type="button" class="apple-btn apple-btn-danger" wire:click="deleteProductCategory" wire:loading.attr="disabled">
                    <div wire:loading wire:target="deleteProductCategory">
                        <svg class="apple-btn-spinner" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none" opacity="0.25"/>
                            <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                        </svg>
                        Deleting...
                    </div>
                    <div wire:loading.remove wire:target="deleteProductCategory">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete Category
                    </div>
                </button>
            </div>
        </div>
    </div>

    <style>
    /* Apple Design System for Categories */
    .apple-categories-container {
        font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', system-ui, sans-serif;
        background: #f5f5f7;
        min-height: 100vh;
        padding: 2rem;
    }

    /* Page Header */
    .apple-page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2rem;
        gap: 2rem;
    }

    .apple-page-title h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1d1d1f;
        margin: 0 0 0.5rem 0;
        letter-spacing: -0.02em;
    }

    .apple-page-subtitle {
        font-size: 1.1rem;
        color: #86868b;
        margin: 0;
        font-weight: 400;
    }

    .apple-page-stats {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .apple-stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 16px;
        text-align: center;
        min-width: 140px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .apple-stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #007aff;
        margin-bottom: 0.25rem;
    }

    .apple-stat-label {
        font-size: 0.9rem;
        color: #86868b;
        font-weight: 500;
    }

    /* Filters Section */
    .apple-filters-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .apple-filters-row {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .apple-search-container {
        position: relative;
        flex: 1;
        min-width: 300px;
    }

    .apple-search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        color: #86868b;
        pointer-events: none;
    }

    .apple-search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 2px solid #e5e5e7;
        border-radius: 12px;
        font-size: 1rem;
        background: #fbfbfd;
        transition: all 0.2s ease;
        font-family: inherit;
    }

    .apple-search-input:focus {
        outline: none;
        border-color: #007aff;
        background: white;
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
    }

    .apple-filter-controls {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .apple-select-container {
        position: relative;
    }

    .apple-select {
        appearance: none;
        background: #fbfbfd;
        border: 2px solid #e5e5e7;
        border-radius: 12px;
        padding: 0.875rem 2.5rem 0.875rem 1rem;
        font-size: 1rem;
        font-family: inherit;
        cursor: pointer;
        transition: all 0.2s ease;
        min-width: 160px;
    }

    .apple-select:focus {
        outline: none;
        border-color: #007aff;
        background: white;
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
    }

    .apple-select-arrow {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #86868b;
        pointer-events: none;
    }

    /* Categories Grid */
    .apple-categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .apple-category-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.04);
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        overflow: hidden;
    }

    .apple-category-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .apple-category-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .apple-category-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }

    .apple-category-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #007aff, #5ac8fa);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .apple-category-icon svg {
        width: 24px;
        height: 24px;
    }

    .apple-category-name {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1d1d1f;
        margin: 0 0 0.25rem 0;
    }

    .apple-category-id {
        font-size: 0.9rem;
        color: #86868b;
        font-weight: 500;
    }

    .apple-category-actions {
        display: flex;
        gap: 0.5rem;
    }

    .apple-action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #f2f2f7;
        color: #86868b;
    }

    .apple-action-btn:hover {
        transform: translateY(-1px);
    }

    .apple-action-btn svg {
        width: 18px;
        height: 18px;
    }

    .apple-action-edit:hover {
        background: #007aff;
        color: white;
    }

    .apple-action-delete:hover {
        background: #ff3b30;
        color: white;
    }

    .apple-category-content {
        margin-top: 1rem;
    }

    .apple-category-description {
        font-size: 1rem;
        color: #1d1d1f;
        line-height: 1.5;
        margin-bottom: 0.5rem;
    }

    .apple-read-more {
        background: none;
        border: none;
        color: #007aff;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        padding: 0;
    }

    .apple-read-more:hover {
        text-decoration: underline;
    }

    /* Button Styles */
    .apple-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: inherit;
        white-space: nowrap;
    }

    .apple-btn-icon {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .apple-btn-spinner {
        width: 16px;
        height: 16px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .apple-btn-primary {
        background: #007aff;
        color: white;
    }

    .apple-btn-primary:hover {
        background: #0056cc;
        transform: translateY(-1px);
    }

    .apple-btn-secondary {
        background: #f2f2f7;
        color: #1d1d1f;
    }

    .apple-btn-secondary:hover {
        background: #e5e5e7;
        transform: translateY(-1px);
    }

    .apple-btn-danger {
        background: #ff3b30;
        color: white;
    }

    .apple-btn-danger:hover {
        background: #d70015;
        transform: translateY(-1px);
    }

    /* Empty State */
    .apple-empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .apple-empty-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
        color: #d1d1d6;
    }

    .apple-empty-icon svg {
        width: 100%;
        height: 100%;
    }

    .apple-empty-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1d1d1f;
        margin-bottom: 0.5rem;
    }

    .apple-empty-description {
        font-size: 1rem;
        color: #86868b;
        margin: 0 0 1.5rem 0;
    }

    /* Pagination */
    .apple-pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }

    /* Modal Styles */
    .apple-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .apple-modal {
        background: white;
        border-radius: 20px;
        max-width: 600px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .apple-modal-danger {
        border-top: 4px solid #ff3b30;
    }

    .apple-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem 2rem 1rem;
        border-bottom: 1px solid #f2f2f7;
    }

    .apple-modal-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1d1d1f;
        margin: 0;
    }

    .apple-modal-close {
        background: none;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #86868b;
    }

    .apple-modal-close:hover {
        background: #f2f2f7;
        color: #1d1d1f;
    }

    .apple-modal-close svg {
        width: 18px;
        height: 18px;
    }

    .apple-modal-body {
        padding: 2rem;
    }

    .apple-form-group {
        margin-bottom: 1.5rem;
    }

    .apple-form-label {
        display: block;
        font-size: 1rem;
        font-weight: 600;
        color: #1d1d1f;
        margin-bottom: 0.5rem;
    }

    .apple-form-input,
    .apple-form-textarea {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e5e5e7;
        border-radius: 12px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.2s ease;
        background: #fbfbfd;
    }

    .apple-form-textarea {
        resize: vertical;
        min-height: 100px;
    }

    .apple-form-input:focus,
    .apple-form-textarea:focus {
        outline: none;
        border-color: #007aff;
        background: white;
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
    }

    .apple-form-error {
        display: block;
        color: #ff3b30;
        font-size: 0.9rem;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    .apple-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding: 1rem 2rem 2rem;
        border-top: 1px solid #f2f2f7;
    }

    .apple-delete-warning {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
    }

    .apple-warning-icon {
        width: 48px;
        height: 48px;
        background: #fff4e6;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ff9500;
        flex-shrink: 0;
    }

    .apple-warning-icon svg {
        width: 24px;
        height: 24px;
    }

    .apple-warning-content h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1d1d1f;
        margin: 0 0 0.5rem 0;
    }

    .apple-warning-content p {
        font-size: 1rem;
        color: #86868b;
        margin: 0;
        line-height: 1.5;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .apple-categories-container {
            padding: 1rem;
        }
        
        .apple-page-header {
            flex-direction: column;
            gap: 1rem;
        }
        
        .apple-page-stats {
            width: 100%;
            justify-content: space-between;
        }
        
        .apple-filters-row {
            flex-direction: column;
            align-items: stretch;
        }
        
        .apple-search-container {
            min-width: auto;
        }
        
        .apple-filter-controls {
            justify-content: space-between;
        }
        
        .apple-categories-grid {
            grid-template-columns: 1fr;
        }

        .apple-modal {
            margin: 1rem;
            max-height: calc(100vh - 2rem);
        }

        .apple-modal-footer {
            flex-direction: column;
        }

        .apple-category-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .apple-category-actions {
            align-self: flex-end;
        }
    }

    @media (max-width: 480px) {
        .apple-page-title h1 {
            font-size: 2rem;
        }
        
        .apple-stat-card {
            min-width: auto;
            flex: 1;
        }
        
        .apple-category-card {
            padding: 1rem;
        }
    }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('alert', (event) => {
                const { title, type, message } = event.alerts;

                Swal.fire({
                    confirmButtonColor: '#007aff',
                    confirmButtonText: 'Close',
                    title: title,
                    icon: type,
                    text: message
                });
            });
        });
    </script>
    @endpush
</div>
