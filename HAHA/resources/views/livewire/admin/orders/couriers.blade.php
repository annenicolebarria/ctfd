<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Select a Courier for Order #{{ $orderId }}</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Point of Contact</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($couriers as $courier)
                                <tr>
                                    <td>{{ $courier['name'] }}</td>
                                    <td>{{ $courier['email'] }}</td>
                                    <td>{{ $courier['phone'] }}</td>
                                    <td>{{ $courier['point_of_contact'] }}</td>
                                    <td>
                                        <button class="btn btn-success btn-sm" wire:click="selectCourier('{{ $courier['name'] }}')">
                                            Assign
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <a href="{{ route('admin.orders') }}" class="btn btn-secondary mt-3">Back to Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>
