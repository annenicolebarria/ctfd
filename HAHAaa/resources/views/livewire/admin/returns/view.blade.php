@php
use Illuminate\Support\Facades\Storage;
@endphp

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Return/Cancellation Request Details</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <h5>Order Information</h5>
                    <ul class="list-group mb-3">
                        <li class="list-group-item"><strong>Transaction Code:</strong> {{ $order->transaction_code }}</li>
                        <li class="list-group-item"><strong>Product:</strong> {{ $order->product->product_name }}</li>
                        <li class="list-group-item"><strong>Quantity:</strong> {{ $order->order_quantity }}</li>
                        <li class="list-group-item"><strong>Total Amount:</strong> &#8369;{{ number_format($order->order_total_amount, 2, '.', ',') }}</li>
                        <li class="list-group-item"><strong>Order Date:</strong> {{ $order->created_at->format('F j, Y g:i A') }}</li>
                        <li class="list-group-item"><strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->email }})</li>
                    </ul>
                    <h5>{{ $order->order_status === 'Cancelled' ? 'Cancellation Details' : 'Return Details' }}</h5>
                    @if($order->order_status === 'Cancelled')
                        <ul class="list-group mb-3">
                            <li class="list-group-item"><strong>Cancelled At:</strong> {{ $order->updated_at->format('M d, Y h:i A') }}</li>
                            <li class="list-group-item"><strong>Status:</strong> Cancelled</li>
                            <li class="list-group-item"><strong>Reason for Cancellation:</strong> {{ $order->cancel_reason ?? 'No reason provided.' }}</li>
                        </ul>
                    @else
                        <ul class="list-group mb-3">
                            <li class="list-group-item"><strong>Requested At:</strong> {{ $order->return_requested_at->format('M d, Y h:i A') }}</li>
                            <li class="list-group-item"><strong>Status:</strong> {{ $order->return_status }}</li>
                            <li class="list-group-item"><strong>Reason:</strong> {{ $order->return_reason }}</li>
                        </ul>
                    @endif
                    @if($order->return_status === 'Pending')
                        <form wire:submit.prevent="approveReturn" class="mt-4">
                            <div class="form-group">
                                <label for="processingNote">Processing Note</label>
                                <textarea class="form-control" id="processingNote" wire:model="processingNote" rows="4" required></textarea>
                                @error('processingNote') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <button type="button" class="btn btn-danger mr-2" wire:click="rejectReturn">Reject</button>
                            <button type="submit" class="btn btn-success">Approve</button>
                        </form>
                    @elseif($order->return_status === 'Approved' || $order->return_status === 'Rejected')
                        <div class="form-group mt-4">
                            <label>Processing Details</label>
                            <p><strong>Processed By:</strong> {{ $order->return_processed_by }}</p>
                            <p><strong>Processed At:</strong> {{ $order->return_processed_at->format('M d, Y h:i A') }}</p>
                        </div>
                    @endif
                    <h5 class="text-center">Attached Media (Return/Refund)</h5>
                    @php
                        $returnMedia = $order->return_media;
                        if (is_string($returnMedia)) {
                            $returnMedia = json_decode($returnMedia, true) ?? [];
                        }
                        $returnMedia = is_array($returnMedia) ? $returnMedia : [];
                        
                        // Ensure all items in returnMedia are strings and clean up the paths
                        $returnMedia = array_filter(array_map(function($item) {
                            if (is_string($item)) {
                                // Remove any extra slashes and ensure proper path
                                return trim($item, '/');
                            }
                            return null;
                        }, $returnMedia));
                    @endphp
                    @if(count($returnMedia) > 0)
                        <!-- Debug info -->
                        <div class="mb-2">
                            <div class="row mt-2 justify-content-center">
                                @foreach ($returnMedia as $media)
                                    <div class="col-4 mb-2 text-center">
                                        @php
                                            $ext = pathinfo($media, PATHINFO_EXTENSION);
                                            $filename = basename($media);
                                            $url = Storage::url($media);
                                        @endphp
                                        @if (in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                            <img src="{{ $url }}" 
                                                 class="img-fluid rounded mb-2 d-block mx-auto" 
                                                 style="max-width: 300px; max-height: 300px; width: auto; height: auto;" 
                                                 alt="{{ $filename }}" />
                                        @elseif (in_array(strtolower($ext), ['mp4','mov','avi','webm']))
                                            <video src="{{ $url }}" 
                                                   controls 
                                                   style="max-width: 300px; max-height: 200px;" 
                                                   class="mb-2">
                                                Your browser does not support the video tag.
                                            </video>
                                        @else
                                            <a href="{{ route('file.download', ['filename' => basename($media)]) }}" 
                                               class="btn btn-sm btn-primary"
                                               target="_blank">Download {{ strtoupper($ext) }}</a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <table class="table table-bordered mt-3 text-center">
                                <thead>
                                    <tr>
                                        <th>File Name</th>
                                        <th>Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($returnMedia as $media)
                                        @php
                                            $ext = pathinfo($media, PATHINFO_EXTENSION);
                                            $filename = basename($media);
                                            $url = Storage::url($media);
                                        @endphp
                                        <tr>
                                            <td>{{ $filename }}</td>
                                            <td>{{ strtoupper($ext) }}</td>
                                            <td><a href="{{ route('file.download', ['filename' => basename($media)]) }}" class="btn btn-sm btn-primary">Download</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">No files attached by the customer for return/refund.</div>
                    @endif
                    <h5 class="text-center">Attached Cancellation Media</h5>
                    @php
                        $cancelMedia = $order->cancel_media;
                        if (is_string($cancelMedia)) {
                            $cancelMedia = json_decode($cancelMedia, true) ?? [];
                        }
                        $cancelMedia = is_array($cancelMedia) ? $cancelMedia : [];
                        
                        // Ensure all items in cancelMedia are strings
                        $cancelMedia = array_filter(array_map(function($item) {
                            return is_string($item) ? $item : (is_array($item) ? json_encode($item) : null);
                        }, $cancelMedia));
                    @endphp
                    @if(count($cancelMedia) > 0)
                        <div class="mb-2">
                            <div class="row mt-2 justify-content-center">
                                @foreach ($cancelMedia as $media)
                                    <div class="col-4 mb-2 text-center">
                                        @php
                                            $ext = pathinfo($media, PATHINFO_EXTENSION);
                                            $filename = basename($media);
                                            $url = Storage::url($media);
                                        @endphp
                                        @if (in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                            <img src="{{ $url }}" class="img-fluid rounded mb-2 d-block mx-auto" style="width:100%; max-width:400px; height:auto;" />
                                        @elseif (in_array(strtolower($ext), ['mp4','mov','avi','webm']))
                                            <video src="{{ $url }}" controls style="max-width:100%; max-height:120px;" class="mb-2"></video>
                                        @else
                                            <a href="{{ route('file.download', ['filename' => basename($media)]) }}" class="btn btn-sm btn-primary">Download</a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>File Name</th>
                                        <th>Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cancelMedia as $media)
                                        @php
                                            $ext = pathinfo($media, PATHINFO_EXTENSION);
                                            $filename = basename($media);
                                            $url = Storage::url($media);
                                        @endphp
                                        <tr>
                                            <td>{{ $filename }}</td>
                                            <td>{{ strtoupper($ext) }}</td>
                                            <td><a href="{{ route('file.download', ['filename' => basename($media)]) }}" class="btn btn-sm btn-primary">Download</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">No files attached by the customer for cancellation.</div>
                    @endif
                    <a href="{{ route('admin.returns') }}" class="btn btn-secondary mt-3">Back to Return Requests</a>
                </div>
            </div>
        </div>
    </div>
</div> 