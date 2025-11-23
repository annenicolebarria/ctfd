                                                <div class="input-group">
                                                    <input type="number" class="form-control text-center {{ $errors->has('order_quantity') ? 'border-danger' : '' }} {{ $order_quantity > $product->product_stock ? 'border-danger' : '' }}" 
                                                        wire:model.live.debounce.200ms="order_quantity" 
                                                        min="1" 
                                                        max="{{ $product->product_stock }}"
                                                        style="width: 60px;">
                                                </div> 