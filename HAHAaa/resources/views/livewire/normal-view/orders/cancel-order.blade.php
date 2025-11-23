<div>
    <!-- Modal Cancel Order -->
    <div wire:ignore.self class="modal fade" id="cancel" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Cancel Order</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeCancelModal">
                        <span class="float-right" aria-hidden="true">&times;</span>
                    </button>
                </div>
                @if ($cancel)
                    <div class="modal-body">
                        <form wire:submit.prevent="cancelOrder">
                            <div class="alert alert-info">
                                <strong>Order Details:</strong> {{ $cancel->product->product_name }} - x{{ $cancel->order_quantity }}PC(s)
                            </div>
                            
                            <div class="form-group">
                                <label for="cancellationCategory">Category of Issue</label>
                                <select class="form-control" id="cancellationCategory" wire:model.live="cancellationCategory" required>
                                    <option value="">Select a category</option>
                                    <option value="product_quality">Product Quality Issue</option>
                                    <option value="shipping">Shipping Problem</option>
                                    <option value="packaging">Packaging Issue</option>
                                    <option value="customer_service">Customer Service</option>
                                    <option value="other">Other</option>
                                </select>
                                @error('cancellationCategory') <span class="text-danger">{{ $message }}</span> @enderror
                                <!-- Debug info hidden -->
                                <!-- <small class="text-muted">Current value: {{ $cancellationCategory }}</small> -->
                            </div>
                            
                            <div class="form-group">
                                <label for="cancellationReason">Reason for Cancellation</label>
                                <textarea class="form-control" id="cancellationReason" wire:model.live="cancellationReason" rows="4" placeholder="Please provide a detailed reason for cancelling this order..." required></textarea>
                                @error('cancellationReason') <span class="text-danger">{{ $message }}</span> @enderror
                                <!-- Debug info hidden -->
                                <!-- <small class="text-muted">Current value: {{ $cancellationReason }} (Length: {{ strlen($cancellationReason) }})</small> -->
                            </div>
                            
                            <div class="form-group">
                                <label for="cancelMedia">Attach Photo/Video (optional, you can select multiple)</label>
                                <input type="file" id="cancelMedia" wire:model="cancelMedia" multiple accept="image/*,video/*" class="form-control">
                                @error('cancelMedia.*') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="row mt-2">
                                @if ($cancelMedia)
                                    <div class="col-12 mb-2">
                                        <span class="text-success"><i class="fa fa-check-circle"></i> Files ready to upload!</span>
                                    </div>
                                    @foreach ($cancelMedia as $media)
                                        <div class="col-4 mb-2 text-center">
                                            @php $isImage = str_starts_with($media->getMimeType(), 'image');
                                                $isVideo = str_starts_with($media->getMimeType(), 'video');
                                            @endphp
                                            @if ($isImage)
                                                <img src="{{ $media->temporaryUrl() }}" class="img-fluid rounded" style="max-height:120px;" />
                                            @elseif ($isVideo)
                                                <video src="{{ $media->temporaryUrl() }}" controls style="max-width:100%; max-height:120px;"></video>
                                            @endif
                                            <div class="mt-1">
                                                <span class="text-success"><i class="fa fa-check-circle"></i> Attached</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeCancelModal">Close</button>
                                
                                <button type="button" class="btn btn-danger" wire:click="confirmCancellation" wire:target='confirmCancellation' wire:loading.attr='disabled'>
                                    <span wire:target='confirmCancellation' wire:loading.remove><i class="fa-solid fa-circle-xmark"></i> Confirm Cancellation</span>
                                    <span wire:target='confirmCancellation' wire:loading><span class="spinner-border spinner-border-sm"></span> Canceling...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                    @else
                    <div class="loading-overlay mt-3">
                        <div class="loading-message card p-3 bg-dark">
                            <span class="spinner-border"></span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
