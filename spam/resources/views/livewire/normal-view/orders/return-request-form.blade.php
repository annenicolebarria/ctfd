<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Request Return/Refund</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <h5>Order Details</h5>
                    <ul class="list-group mb-3">
                        <li class="list-group-item"><strong>Product:</strong> {{ $order->product->product_name }}</li>
                        <li class="list-group-item"><strong>Quantity:</strong> {{ $order->order_quantity }}</li>
                        <li class="list-group-item"><strong>Total Amount:</strong> &#8369;{{ number_format($order->order_total_amount, 2, '.', ',') }}</li>
                        <li class="list-group-item"><strong>Order Date:</strong> {{ $order->created_at->format('F j, Y g:i A') }}</li>
                    </ul>
                    <form wire:submit.prevent="submitReturnRequest" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="returnReason">Reason for Return/Refund</label>
                            <textarea class="form-control" id="returnReason" wire:model="returnReason" rows="5" required></textarea>
                            @error('returnReason') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mt-3">
                            <label for="returnMedia">Attach Photo/Video (optional, you can select multiple)</label>
                            <input type="file" id="returnMedia" wire:model="returnMedia" multiple accept="image/*,video/*" class="form-control">
                            @error('returnMedia.*') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="row mt-2">
                                @if ($returnMedia)
                                    <div class="col-12 mb-2">
                                        <span class="text-success"><i class="fa fa-check-circle"></i> Files ready to upload!</span>
                                    </div>
                                    @foreach ($returnMedia as $media)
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
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Submit Request</button>
                        <a href="{{ route('orders') }}" class="btn btn-secondary mt-3">Back to Orders</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> 