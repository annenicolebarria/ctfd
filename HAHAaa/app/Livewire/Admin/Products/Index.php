<?php

namespace App\Livewire\Admin\Products;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Supplier;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    use WithFileUploads;

    #[Title('Products')]
    public $category_filter = 'All'; // For filtering products
    public $perPage = 5;
    public $search;
    public $sortBy = 'product_name';
    public $sortDirection = 'asc';
    // public $refreshTrigger = 0; // For forcing component refresh - commented out to prevent re-rendering
    
    // Product properties
    public $product_category_id = '';
    public $product_image = null;
    public $product_name = '';
    public $product_description = '';
    public $product_status = '';
    public $product_stock = '';
    public $product_price = '';
    public $product_old_price = '';
    public $product_code = '';
    public $supplier_id = '';
    public $productEdit = null;
    public $product_image_url = '';
    public $productToDelete = null;
    public $productToDeleteId = null;
    public $productView = null;
    
    // Category properties
    public $productCategoryEdit = null;
    public $productCategoryToDelete = null;
    public $category_name = ''; // For adding/editing categories
    public $category_description = '';

    public function mount()
    {
        // Initialize properties to prevent serialization issues
        $this->search = $this->search ?? '';
        $this->category_filter = $this->category_filter ?? 'All';
        $this->perPage = $this->perPage ?? 5;
        $this->sortBy = $this->sortBy ?? 'product_name';
        $this->sortDirection = $this->sortDirection ?? 'asc';
        
        // Initialize other properties
        $this->productToDelete = null;
        $this->productToDeleteId = null;
    }

    #[On('file-uploaded')]
    public function handleFileUpload()
    {
        // This method is called when a file is uploaded
        // We can add any specific logic here if needed
    }

    public function resetInputs()
    {
        $this->product_name = '';
        $this->product_description = '';
        $this->product_price = '';
        $this->product_old_price = '';
        $this->product_stock = '';
        $this->product_status = '';
        $this->product_category_id = '';
        $this->supplier_id = '';
        $this->product_image = null;
        $this->product_code = '';
        $this->category_name = '';
        $this->category_description = '';
        $this->resetValidation();
    }

    public function handleSortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function sweetAlert($title, $icon, $message) {
        $this->dispatch('alert', [
            'title'         =>          $title,
            'type'          =>          $icon,
            'message'       =>          $message
        ]);
    }

    public function displayProducts()
    {
        $query = Product::with(['product_category']);

        // Handle search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%')
                  ->orWhere('product_description', 'like', '%' . $this->search . '%')
                  ->orWhere('product_code', 'like', '%' . $this->search . '%');
            });
        }

        // Handle category filter
        if ($this->category_filter != 'All') {
            $query->whereHas('product_category', function ($q) {
                $q->where('category_name', $this->category_filter);
            });
        }

        $products = $query->orderBy($this->sortBy, $this->sortDirection)->paginate($this->perPage);

        $product_categories = ProductCategory::all();

        return compact('products', 'product_categories');
    }

    public function generateProductCode() {
        $attempts = 0;
        $maxAttempts = 100; // Prevent infinite loop
        
        do {
            $this->product_code = 'AJM-' . substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 5);
            $attempts++;
            
            if ($attempts >= $maxAttempts) {
                \Log::error('Failed to generate unique product code after ' . $maxAttempts . ' attempts');
                $this->addError('product_code', 'Unable to generate unique product code. Please try again.');
                return;
            }
        } while (Product::where('product_code', $this->product_code)->exists());
        
        \Log::info('Generated unique product code: ' . $this->product_code . ' (attempts: ' . $attempts . ')');
    }



    public function addProduct()
    {
        // Debug: Log the method call
        \Log::info('addProduct method called', [
            'user_id' => auth()->id(),
            'product_name' => $this->product_name,
            'product_code' => $this->product_code,
            'product_category_id' => $this->product_category_id,
            'has_image' => $this->product_image ? 'yes' : 'no'
        ]);
        
        // Ensure we have a unique product code
        if (!$this->product_code || Product::where('product_code', $this->product_code)->exists()) {
            $this->generateProductCode();
        }
        
        // Clear any previous validation errors
        $this->resetValidation();
        
        try {
            // Validate the data
            $validatedData = $this->validate([
                'product_name'              =>          'required|string|max:255|unique:products,product_name',
                'product_description'       =>          'required|string',
                'product_price'             =>          'required|numeric|min:1',
                'product_old_price'         =>          'nullable|numeric|min:0',
                'product_stock'             =>          'required|numeric|min:0',
                'product_status'            =>          'required|string|in:Available,Not Available',
                'product_image'             =>          'required|image|max:10240|mimes:jpeg,png,jpg,gif',
                'product_category_id'       =>          'required|exists:product_categories,id',
                'supplier_id'               =>          'nullable|exists:suppliers,id',
                'product_code'              =>          'required|string|unique:products,product_code'
            ], [
                'product_name.required' => 'Product name is required',
                'product_name.string' => 'Product name must be text',
                'product_name.max' => 'Product name cannot exceed 255 characters',
                'product_name.unique' => 'This product name already exists',
                'product_description.required' => 'Product description is required',
                'product_description.string' => 'Product description must be text',
                'product_price.required' => 'Product price is required',
                'product_price.numeric' => 'Product price must be a number',
                'product_price.min' => 'Product price must be at least 1',
                'product_old_price.numeric' => 'Product old price must be a number',
                'product_old_price.min' => 'Product old price must be at least 0',
                'product_stock.required' => 'Product stock is required',
                'product_stock.numeric' => 'Product stock must be a number',
                'product_stock.min' => 'Product stock must be at least 0',
                'product_status.required' => 'Product status is required',
                'product_status.string' => 'Product status must be text',
                'product_status.in' => 'Product status must be either Available or Not Available',
                'product_image.required' => 'Product image is required',
                'product_image.image' => 'Product image must be an image file',
                'product_image.max' => 'Product image size cannot exceed 10MB',
                'product_image.mimes' => 'Product image must be a JPEG, PNG, JPG, or GIF file',
                'product_category_id.required' => 'Product category is required',
                'product_category_id.exists' => 'Selected product category is invalid',
                'supplier_id.exists' => 'Selected supplier is invalid',
                'product_code.required' => 'Product code is required',
                'product_code.string' => 'Product code must be text',
                'product_code.unique' => 'This product code already exists'
            ]);
            
            // Store the image
            $path = $this->product_image->store('public/product/images');

            // Copy image to public storage for web access
            $publicPath = str_replace('public/', '', $path);
            $sourcePath = storage_path('app/' . $path);
            $destinationPath = public_path('storage/' . $publicPath);
            
            // Ensure the destination directory exists
            if (!file_exists(dirname($destinationPath))) {
                mkdir(dirname($destinationPath), 0755, true);
            }
            
            // Copy the file
            if (file_exists($sourcePath)) {
                copy($sourcePath, $destinationPath);
            }

            // Create the product
            $product = Product::create([
                'product_name'                  =>          $validatedData['product_name'],
                'product_description'           =>          $validatedData['product_description'],
                'product_price'                 =>          $validatedData['product_price'],
                'product_old_price'             =>          $validatedData['product_old_price'],
                'product_stock'                 =>          $validatedData['product_stock'],
                'product_status'                =>          $validatedData['product_status'],
                'product_category_id'           =>          $validatedData['product_category_id'],
                'supplier_id'                   =>          $validatedData['supplier_id'],
                'product_image'                 =>          $path,
                'product_code'                  =>          $this->product_code
            ]);

            // Reset form inputs
            $this->resetInputs();
            
            // Show success message
            $this->dispatch('alert', [
                'title'         =>          'Product Added',
                'type'          =>          'success',
                'message'       =>          "The product \"{$product->product_name}\" is added to list."
            ]);
            
            // Dispatch product added event
            $this->dispatch('productAdded');
            
            // Close modal
            $this->dispatch('close-modal', modalId: 'addProduct');
            
            // Force refresh of the product list
            $this->resetPage();
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            $this->dispatch('alert', [
                'title'         =>          'Validation Error',
                'type'          =>          'error',
                'message'       =>          'Please check the form for errors and try again.'
            ]);
            throw $e; // Re-throw to show validation errors in the form
        } catch (\Exception $e) {
            // Handle other errors
            \Log::error('Error adding product: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'product_data' => $this->only(['product_name', 'product_code', 'product_category_id']),
                'trace' => $e->getTraceAsString()
            ]);
            
            $this->dispatch('alert', [
                'title'         =>          'Error',
                'type'          =>          'error',
                'message'       =>          'Failed to add product. Please try again or contact support if the problem persists.'
            ]);
        }
    }
    

    #[On('productAdded')]
    public function refreshProductList()
    {
        // Force refresh of the product list
        $this->resetPage();
    }


    public function edit($id)
    {
        try {
            $this->productEdit = Product::findOrFail($id);
            
            // Load all product data
            $this->product_name = $this->productEdit->product_name;
            $this->product_description = $this->productEdit->product_description;
            $this->product_price = $this->productEdit->product_price;
            $this->product_old_price = $this->productEdit->product_old_price;
            $this->product_stock = $this->productEdit->product_stock;
            $this->product_status = $this->productEdit->product_status;
            $this->product_category_id = $this->productEdit->product_category_id;
            $this->supplier_id = $this->productEdit->supplier_id;
            $this->product_code = $this->productEdit->product_code;

            // Handle product image
            if (is_string($this->productEdit->product_image) && $this->productEdit->product_image) {
                $this->product_image_url = Storage::exists($this->productEdit->product_image) ? Storage::url($this->productEdit->product_image) : $this->productEdit->product_image;
            } else {
                $this->product_image = $this->productEdit->product_image;
                $this->product_image_url = $this->product_image ? $this->product_image->temporaryUrl() : null;
            }
            
            // Reset any previous validation errors
            $this->resetErrorBag();
            
            // Dispatch event to switch to products tab
            $this->dispatch('switchToProductsTab');
            $this->dispatch('ensureProductsTabActive');
            
        } catch (\Exception $e) {
            $this->sweetAlert('Error', 'error', 'Product not found or could not be loaded: ' . $e->getMessage());
        }
    }

    public function statusChange($id)
    {
        $product = Product::findOrFail($id);

        if($product->product_status == 'Available')
        {
            $product->update([
                'product_status'    =>      'Not Available'
            ]);
        } else {
            $product->update([
                'product_status'    =>      'Available'
            ]);
        }

        $this->dispatch('toastr', data: [
            'type'      =>      'success',
            'message'   =>      "Status changed to {$product->product_status}"
        ]);
        return;
    }


    public function update()
    {
        \Log::info('Update method called for product: ' . ($this->productEdit ? $this->productEdit->id : 'null'));
        
        // Log current form state for debugging
        \Log::info('Current form data:', [
            'product_name' => $this->product_name,
            'product_description' => $this->product_description,
            'product_price' => $this->product_price,
            'product_old_price' => $this->product_old_price,
            'product_stock' => $this->product_stock,
            'product_status' => $this->product_status,
            'product_category_id' => $this->product_category_id,
            'supplier_id' => $this->supplier_id,
            'product_image' => $this->product_image ? 'File uploaded' : 'No file',
        ]);
        
        try {
            // Check if productEdit exists
            if (!$this->productEdit) {
                \Log::error('productEdit is null in update method');
                $this->sweetAlert('Error', 'error', 'Product not found. Please try again.');
                return;
            }
            
            $this->validate([
                'product_name'             =>      ['required', 'string', 'max:255', 'unique:products,product_name,' . $this->productEdit->id],
                'product_description'      =>      'required|string|max:1000',
                'product_price'            =>      'required|numeric|min:1',
                'product_old_price'        =>      'nullable|numeric|min:0',
                'product_stock'            =>      'required|integer|min:0',
                'product_status'           =>      'required|in:Available,Not Available',
                'product_category_id'      =>      'required|exists:product_categories,id',
                'supplier_id'              =>      'nullable|exists:suppliers,id',
                'product_image'            =>      $this->product_image ? ['image', 'max:10000'] : '',
            ], [
                'product_name.required' => 'The product name field is required.',
                'product_name.unique' => 'The product name has already been taken.',
                'product_description.required' => 'The product description field is required.',
                'product_price.required' => 'The product price field is required.',
                'product_price.numeric' => 'The product price field must be a number.',
                'product_price.min' => 'The product price must be at least 1.',
                'product_old_price.numeric' => 'The product old price field must be a number.',
                'product_old_price.min' => 'The product old price must be at least 0.',
                'product_stock.required' => 'The product stock field is required.',
                'product_stock.integer' => 'The product stock must be a number.',
                'product_stock.min' => 'The product stock must be at least 0.',
                'product_status.required' => 'The product status field is required.',
                'product_status.in' => 'The product status must be Available or Not Available.',
                'product_category_id.required' => 'The product category field is required.',
                'product_category_id.exists' => 'The selected product category is invalid.',
                'supplier_id.exists' => 'The selected supplier is invalid.',
            ]);

            if ($this->product_image && $this->productEdit->product_image) {
                Storage::delete($this->productEdit->product_image);
            }

            $imagePath = $this->productEdit->product_image;
            if ($this->product_image) {
                $imagePath = $this->product_image->store('public/product/images');
                
                // Copy image to public storage for web access
                $publicPath = str_replace('public/', '', $imagePath);
                $sourcePath = storage_path('app/' . $imagePath);
                $destinationPath = public_path('storage/' . $publicPath);
                
                // Ensure the destination directory exists
                if (!file_exists(dirname($destinationPath))) {
                    mkdir(dirname($destinationPath), 0755, true);
                }
                
                // Copy the file
                if (file_exists($sourcePath)) {
                    copy($sourcePath, $destinationPath);
                }
            }

            \Log::info('Updating product with data:', [
                'product_name' => $this->product_name,
                'product_price' => $this->product_price,
                'product_stock' => $this->product_stock,
                'product_status' => $this->product_status,
                'product_category_id' => $this->product_category_id,
            ]);

            $this->productEdit->update([
                'product_name'              =>          $this->product_name,
                'product_description'       =>          $this->product_description,
                'product_price'             =>          $this->product_price,
                'product_old_price'         =>          $this->product_old_price,
                'product_stock'             =>          $this->product_stock,
                'product_status'            =>          $this->product_status,
                'product_category_id'       =>          $this->product_category_id,
                'supplier_id'               =>          $this->supplier_id,
                'product_image'             =>          $imagePath
            ]);

            \Log::info('Product updated successfully');

            // Show success feedback with animation
            $this->dispatch('show-success-feedback', [
                'message' => "Product \"{$this->productEdit->product_name}\" updated successfully!",
                'type' => 'success'
            ]);
            
            // Add a small delay before closing modal for better UX
            $this->dispatch('close-modal-with-delay', modalId: 'updateProduct', delay: 1500);
            
            // Force refresh to show updated product
            $this->resetPage();
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in update method: ' . $e->getMessage());
            throw $e; // Re-throw validation exceptions so they display properly
        } catch (\Exception $e) {
            \Log::error('Error in update method: ' . $e->getMessage());
            $this->sweetAlert('Error', 'error', 'An error occurred while updating the product: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->productToDelete = Product::findOrFail($id);
            
            // Verify the product was loaded successfully
            if (!$this->productToDelete) {
                $this->sweetAlert('Error', 'error', 'Product not found or could not be loaded.');
                return;
            }
            
            // Store the product ID for reference
            $this->productToDeleteId = $id;
            
            // Dispatch event to switch to products tab
            $this->dispatch('switchToProductsTab');
            $this->dispatch('ensureProductsTabActive');
        } catch (\Exception $e) {
            $this->productToDelete = null; // Reset to null on error
            $this->sweetAlert('Error', 'error', 'Product not found or could not be loaded.');
        }
    }

    public function deleteProduct()
    {
        try {
            // If productToDelete is null, try to reload it using the stored ID
            if (!$this->productToDelete && $this->productToDeleteId) {
                $this->productToDelete = Product::find($this->productToDeleteId);
            }
            
            // Check if productToDelete exists
            if (!$this->productToDelete) {
                $this->sweetAlert('Error', 'error', 'No product selected for deletion. Please try again.');
                return;
            }

            $productName = $this->productToDelete->product_name;
            
            // Delete product image if it exists
            if ($this->productToDelete->product_image) {
                Storage::delete($this->productToDelete->product_image);
            }
            
            // Delete the product
            $this->productToDelete->delete();
            
            // Reset the variables
            $this->productToDelete = null;
            $this->productToDeleteId = null;
            
            // Modal will be closed by user manually
            
            // Show success message
            $this->sweetAlert('Product Removed', 'success', "The product \"{$productName}\" has been removed successfully");
            
            // Close modal
            $this->dispatch('close-modal', modalId: 'deleteProduct');
            
        } catch (\Exception $e) {
            $this->sweetAlert('Error', 'error', 'Failed to delete product. Please try again.');
        }
    }

    public function resetDeleteProduct()
    {
        $this->productToDelete = null;
        $this->productToDeleteId = null;
    }


    public function deleteCategory($id = null)
    {
        if (!$id && $this->productCategoryToDelete) {
            $id = $this->productCategoryToDelete->id;
        }

        if (!$id) {
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'No category selected for deletion.'
            ]);
            return;
        }

        try {
            $category = ProductCategory::findOrFail($id);
            $categoryName = $category->category_name;
            
            // Delete associated products and their images
            foreach ($category->products as $product) {
                if ($product->product_image) {
                    Storage::delete('public/' . $product->product_image);
                }
                $product->delete();
            }
            
            $category->delete();
            
            $this->dispatch('alert', [
                'type' => 'success',
                'message' => 'Category "' . $categoryName . '" and its associated products have been deleted successfully.'
            ]);
            
            // Close modal
            $this->dispatch('close-modal', modalId: 'deleteProductCategory');
            
            $this->productCategoryToDelete = null;
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Error deleting category: ' . $e->getMessage()
            ]);
            $this->productCategoryToDelete = null;
        }
    }

    public function view($id)
    {
        try {
            $this->productView = Product::findOrFail($id);
            // Dispatch event to switch to products tab
            $this->dispatch('switchToProductsTab');
            $this->dispatch('ensureProductsTabActive');
        } catch (\Exception $e) {
            $this->sweetAlert('Error', 'error', 'Product not found or could not be loaded.');
        }
    }
    
    public function closeViewModal()
    {
        $this->productView = null;
        $this->dispatch('close-modal', modalId: 'viewProduct');
    }

    // Product Category Methods
    public function addProductCategory()
    {
        // Clear any previous validation errors
        $this->resetValidation();
        
        $this->validate([
            'category_name'         =>      'required|string|max:255|unique:product_categories|not_in:Manual',
            'category_description'  =>      'required|string|max:65535'
        ], [
            'category_name.required' => 'Category name is required',
            'category_name.unique'   => 'This category name already exists',
            'category_name.not_in'   => 'Category name cannot be "Manual"',
            'category_description.required' => 'Category description is required'
        ]);

        try {
            $product_category = ProductCategory::create([
                'category_name'         =>      $this->category_name,
                'category_description'  =>      $this->category_description,
            ]);

            // Reset form inputs
            $this->category_name = '';
            $this->category_description = '';
            
            // Show success message
            $this->dispatch('alert', [
                'title'         =>          'Product Category Added',
                'type'          =>          'success',
                'message'       =>          "\"{$product_category->category_name}\" is added to the list"
            ]);
            
            // Close modal
            $this->dispatch('close-modal', modalId: 'addProductCategory');
            
            // Force refresh to update category dropdown
            $this->resetPage();
            
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'title'         =>          'Error',
                'type'          =>          'error',
                'message'       =>          'Failed to add category. Please try again.'
            ]);
        }
    }

    public function editCategory($id)
    {
        try {
            $this->productCategoryEdit = ProductCategory::findOrFail($id);
            $this->category_name = $this->productCategoryEdit->category_name;
            $this->category_description = $this->productCategoryEdit->category_description;
        } catch (\Exception $e) {
            $this->sweetAlert('Error', 'error', 'Category not found.');
        }
    }

    public function updateCategory()
    {
        $this->validate([
            'category_name'         =>      ['required', 'string', 'max:255', 'unique:product_categories,category_name,' . $this->productCategoryEdit->id, 'not_in:Manual'],
            'category_description'  =>      'required|string|max:65535'
        ], [
            'category_name.required' => 'Category name is required',
            'category_name.unique'   => 'This category name already exists',
            'category_name.not_in'   => 'Category name cannot be "Manual"',
            'category_description.required' => 'Category description is required'
        ]);

        try {
            $this->productCategoryEdit->update([
                'category_name'         =>      $this->category_name,
                'category_description'  =>      $this->category_description,
            ]);

            // Reset form inputs
            $this->category_name = '';
            $this->category_description = '';
            $this->productCategoryEdit = null;
            
            // Show success message
            $this->dispatch('alert', [
                'title'         =>          'Product Category Updated',
                'type'          =>          'success',
                'message'       =>          "\"{$this->category_name}\" is updated successfully"
            ]);
            
            // Close modal
            $this->dispatch('close-modal', modalId: 'editProductCategory');
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'title'         =>          'Error',
                'type'          =>          'error',
                'message'       =>          'Failed to update category. Please try again.'
            ]);
        }
    }

    // Add method to check if category is in use
    public function isCategoryInUse($categoryId)
    {
        return ProductCategory::find($categoryId)->products()->count() > 0;
    }

    // Add method to get category statistics
    public function getCategoryStats()
    {
        return ProductCategory::withCount('products')->get();
    }

    public function getLowStockProductsProperty()
    {
        return Product::where('product_stock', '<=', 10)->get();
    }

    public function getImageUrl($imagePath)
    {
        if (!$imagePath) {
            return null;
        }

        // Check if it's a full URL
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return $imagePath;
        }

        // Check if file exists in storage
        if (Storage::exists($imagePath)) {
            return Storage::url($imagePath);
        }

        // Check if file exists in public storage
        $publicPath = 'storage/' . str_replace('public/', '', $imagePath);
        if (file_exists(public_path($publicPath))) {
            return asset($publicPath);
        }

        // Try direct URL
        return url($imagePath);
    }

    public function render()
    {
        $data = $this->displayProducts();
        $data['suppliers'] = Supplier::active()->get();
        return view('livewire.admin.products.index', $data);
    }
}
