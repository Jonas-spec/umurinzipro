@include('supervisor.header')
@include('supervisor.sidebar')
@include('supervisor.connect')

<div class="container">
    <h2>Manage Bookings</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Employee</th>
                    <th>Scheduled At</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ optional($booking->client)->name ?? 'No client' }}</td>
                    <td>{{ optional($booking->employee)->name ?? 'Unassigned' }}</td>
                    <td>{{ $booking->preferred_date }}</td>
                    <td>
                        <span class="status-badge {{ $booking->status }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="actions">
                        <form action="{{ route('supervisor.bookings.update', $booking->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <select name="status">
                                <option value="pending" {{ $booking->status=='pending'?'selected':'' }}>Pending</option>
                                <option value="approved" {{ $booking->status=='approved'?'selected':'' }}>Approved</option>
                                <option value="completed" {{ $booking->status=='completed'?'selected':'' }}>Completed</option>
                                <option value="canceled" {{ $booking->status=='canceled'?'selected':'' }}>Canceled</option>
                            </select>

                            <select name="employee_id">
                                <option value="">Unassigned</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ $booking->employee_id==$emp->id?'selected':'' }}>
                                        {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="btn-save">Update</button>
                        </form>

                        <form action="{{ route('supervisor.bookings.delete', $booking->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Delete this booking?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('supervisor.footer')

<!-- ===== CSS ===== -->
<style>
    .container { max-width:80%; margin-left:260px; margin-top:80px; font-family:Arial,sans-serif; font-size:12px; }
    h2 { font-size:22px; font-weight:bold; margin-bottom:8px; }
    .alert-success { background:#d1fae5; color:#065f46; padding:6px; border-radius:4px; margin-bottom:8px; font-size:12px; text-align:center; }
    .table-wrapper { overflow-x:auto; background:#fff; padding:6px; border-radius:4px; box-shadow:0 1px 3px rgba(0,0,0,0.1); }
    table { width:100%; border-collapse:collapse; font-size:12px; min-width:600px; }
    table th, table td { padding:4px; border-bottom:1px solid #ddd; text-align:left; vertical-align:middle; }
    table th { background:#f3f4f6; font-weight:bold; font-size:12px; }
    table tr:nth-child(odd) { background:#f9f9f9; }
    table tr:hover { background:#e6f2ff; cursor:pointer; }
    .status-badge { padding:1px 4px; border-radius:3px; font-size:11px; color:white; text-align:center; }
    .status-badge.pending { background:#f59e0b; }
    .status-badge.approved { background:#16a34a; }
    .status-badge.completed { background:#1d4ed8; }
    .status-badge.canceled { background:#dc2626; }
    .actions { display:flex; flex-wrap:wrap; gap:3px; justify-content:center; }
    .actions button, .actions form button { padding:4px 6px; border-radius:3px; border:none; cursor:pointer; color:white; font-size:11px; white-space:nowrap; flex:1 1 70px; }
    .btn-save { background:#1d4ed8; }
    .btn-delete { background:#374151; }

    @media (max-width: 1200px) {
        .container { max-width: 95%; margin-left: 20px; }
        .actions { flex-direction: column; }
        .actions button, .actions form button { flex: 1 1 100%; margin-bottom: 3px; }
    }
    @media (max-width: 768px) {
        .container { margin-left: 10px; font-size: 11px; }
        h2 { font-size: 16px; }
        table th, table td { padding: 3px; font-size: 11px; }
        .status-badge { font-size: 11px; padding: 1px 3px; }
        .actions button, .actions form button { font-size: 11px; padding: 3px; width:100%; }
    }
</style>

<!-- ===== JavaScript ===== -->
<script>
    // Simple toast for updates
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-success');
        if(alerts.length) {
            setTimeout(() => {
                alerts.forEach(a => a.style.display = 'none');
            }, 4000);
        }
    });
</script>
