<div class="container mt-5">
    <h2 class="fw-bold text-primary mb-4">
        <i class="fas fa-clock"></i> TIME CALCULATOR
    </h2>

    <p class="text-muted mb-4">
        Estimate total completion time based on current workload and job queue.
    </p>

    @if($jobOrder)
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-2">{{ $jobOrder->order_reference }}</h5>
                <p class="mb-0">Product: <strong>{{ $jobOrder->product }}</strong></p>
                <p class="mb-0">Shade: <strong>{{ $jobOrder->shade }}</strong></p>
                <p class="mb-0">Status:
                    <span class="badge bg-info text-dark">{{ strtoupper($jobOrder->status) }}</span>
                </p>
            </div>
        </div>
    @endif

    <div class="card shadow-sm p-4">
        <div class="row align-items-center">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Average Processing Time per Stage (minutes)</label>
                <input type="number" wire:model="averageProcessingTime" class="form-control" min="1">
            </div>
            <div class="col-md-4">
                <button wire:click="recalculate" class="btn btn-primary mt-3 w-100">
                    <i class="fas fa-sync"></i> Recalculate
                </button>
            </div>
        </div>

        <hr class="my-4">

        <h5 class="fw-bold">SUMMARY</h5>
        <p class="mb-1">Total Jobs in Queue: <strong>{{ $totalJobsInQueue }}</strong></p>
        <p class="mb-1 text-success">
            Estimated Completion Time:
            <strong>{{ $estimatedHours }} hrs {{ $estimatedMinutes }} mins</strong>
        </p>
    </div>
</div>