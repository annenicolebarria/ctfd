<!-- Modal Delete Product Category-->
    <div wire:ignore.self class="modal fade" id="deleteProductCategory" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Delete Product Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span class="float-right" aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if ($productCategoryToDelete)
                        <p>Are you sure you want to delete the category <strong>"{{ $productCategoryToDelete->category_name }}"</strong>?</p>
                        @if($productCategoryToDelete->products()->count() > 0)
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                This category has {{ $productCategoryToDelete->products()->count() }} associated products that will also be deleted.
                            </div>
                        @endif
                    @else
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    @if($productCategoryToDelete)
                        <button class="btn btn-danger" wire:click="deleteCategory({{ $productCategoryToDelete->id }})" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="deleteCategory">
                                <i class="fa-solid fa-trash"></i> Delete Category
                            </span>
                            <span wire:loading wire:target="deleteCategory">
                                <span class="spinner-border spinner-border-sm"></span> Deleting...
                            </span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
