<div>
    <!-- Button -->
    <button type="button" class="btn btn-outline-info btn-block mt-2" data-bs-toggle="modal"
        data-bs-target="#userActivityLogModal" wire:click="loadLogs">
        <i class="fa-solid fa-clock-rotate-left mr-2"></i> View Activity Log
    </button>

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="userActivityLogModal" tabindex="-1" role="dialog"
        aria-labelledby="activityLogTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content shadow">
                <div class="modal-header bg-primary text-white">
                    <h4 class="modal-title" id="activityLogTitle">
                        <i class="fa-solid fa-list-check mr-2"></i> User Login Activity
                    </h4>
                    <button type="button" class="close text-white" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    @if (!empty($logs))
                        <table class="table table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    @if (auth()->user()->isAdmin())
                                        <th>Name</th>
                                        <th>Email</th>
                                    @endif
                                    <th>IP Address</th>
                                    <th>Browser</th>
                                    <th>Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($logs as $log)
                                    <tr>
                                        @if (auth()->user()->isAdmin())
                                            <td>{{ $log['name'] }}</td>
                                            <td>{{ $log['email'] }}</td>
                                        @endif
                                        <td>{{ $log['ip'] }}</td>
                                        <td>{{ $log['browser'] }}</td>
                                        <td>{{ $log['time'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center text-muted">
                            <i class="fa-solid fa-circle-info"></i> No login history found.
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>