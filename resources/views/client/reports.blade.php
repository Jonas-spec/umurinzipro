@include('client.header')
@include('client.sidebar')
@include('client.connect')

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
    body { font-family:'Segoe UI', sans-serif; background:#f5f7fa; color:#333; margin:0; padding:0; font-size:0.9rem; }
    h2 { color:#4f46e5; margin-bottom:15px; font-size:1.5rem; }
    h3,h4 { font-size:1.2rem; margin-bottom:10px; }
    ul { list-style:none; padding:0; margin:0; }
    li { margin-bottom:6px; }
    .card-device { background:#fff; padding:12px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08); margin-bottom:12px; cursor:pointer; font-size:0.85rem; transition:0.3s; }
    .card-device:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(0,0,0,0.12); }
    .report-container { width:80%; margin-top:100px; margin-left:260px; padding:15px; background:#fff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.05); font-size:0.9rem; }
    @media(max-width:992px){ .report-container{ width:95%; margin:20px auto; padding:12px; } }
    .report-table { width:100%; border-collapse:collapse; margin-top:10px; font-size:0.85rem; }
    .report-table th, .report-table td { border-bottom:1px solid #ddd; padding:8px 6px; text-align:left; vertical-align:middle; }
    .report-table th { background:#f8f9fa; font-weight:600; font-size:0.85rem; }
    .report-table tr:hover { background:#f1f1f1; }
    .no-items { text-align:center; color:gray; font-style:italic; margin:15px 0; font-size:0.85rem; }
    .nav-tabs { border-bottom:1px solid #ddd; margin-bottom:15px; }
    .nav-tabs .nav-link { font-weight:500; margin-right:3px; border-radius:6px 6px 0 0; padding:6px 10px; font-size:0.85rem; color:#4f46e5; }
    .nav-tabs .nav-link.active { background:#4f46e5; color:#fff; font-weight:600; }
    #transactionsFilterForm .form-control, #transactionsFilterForm .form-select, #transactionsFilterForm .btn { height:36px; font-size:0.85rem; }
    #transactionsFilterForm .btn { background:#4f46e5; border:none; }
    #transactionsFilterForm .btn:hover { background:#4338ca; }
    .profile-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:10px; margin-top:10px; font-size:0.85rem; }
    .profile-grid li { background:#f8f9fa; padding:8px 10px; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,0.05); }
    .notification-card { background:#f8f9fa; padding:8px 10px; border-radius:6px; margin-bottom:6px; box-shadow:0 1px 4px rgba(0,0,0,0.05); font-size:0.85rem; transition:0.2s; }
    .notification-card.fw-bold { background:#eaf4ff; }
    .add-btn { margin-bottom:10px; font-size:0.85rem; padding:4px 10px; }

    /* ------------ Smaller Modals ------------ */
    .modal-dialog { max-width:500px; } /* default modal width reduced */
    .modal-lg { max-width:650px; }     /* large modal reduced */
    .modal-content { font-size:0.85rem; } /* smaller text inside modals */
</style>

<div class="report-container">
    <h2><i class="fa fa-chart-line"></i> My Reports</h2>

    <!-- Tabs -->
    <ul class="nav nav-tabs" id="reportTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button">Profile</button></li>
        <li class="nav-item"><button class="nav-link" id="devices-tab" data-bs-toggle="tab" data-bs-target="#devices" type="button">Devices</button></li>
        <li class="nav-item"><button class="nav-link" id="repairs-tab" data-bs-toggle="tab" data-bs-target="#repairs" type="button">Repair History</button></li>
        <li class="nav-item"><button class="nav-link" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions" type="button">Transactions</button></li>
        <li class="nav-item"><button class="nav-link" id="notifications-tab" data-bs-toggle="tab" data-bs-target="#notifications" type="button">Notifications</button></li>
    </ul>

    <div class="tab-content mt-2">
        <!-- Profile -->
        <div class="tab-pane fade show active" id="profile">
            <button class="btn btn-primary add-btn" data-bs-toggle="modal" data-bs-target="#editProfileModal"><i class="fa fa-edit"></i> Edit Profile</button>
            <ul class="profile-grid">
                <li><strong>Name:</strong> {{ $client->name }}</li>
                <li><strong>Email:</strong> {{ $client->email }}</li>
                <li><strong>Phone:</strong> {{ $client->phone }}</li>
                <li><strong>Address:</strong> {{ $client->address }}, {{ $client->city }}, {{ $client->country }}</li>
                <li><strong>Subscription:</strong> {{ $client->subscription_status }}</li>
            </ul>
        </div>

        <!-- Devices -->
        <div class="tab-pane fade" id="devices">
            <button class="btn btn-success add-btn" data-bs-toggle="modal" data-bs-target="#addDeviceModal"><i class="fa fa-plus"></i> Add Device</button>
            @forelse($client->devices as $device)
                <div class="card-device">
                    <strong>{{ $device->brand }} {{ $device->model }}</strong> ({{ $device->serial_number }})<br>
                    Type: {{ $device->type ?? 'N/A' }} | Status: {{ ucfirst($device->status) }}<br>
                    Warranty: {{ $device->warranty_expiry ?? 'N/A' }} | Location: {{ $device->location ?? 'N/A' }}
                </div>
            @empty
                <p class="no-items">No devices registered.</p>
            @endforelse
        </div>

        <!-- Repairs -->
        <div class="tab-pane fade" id="repairs">
            <button class="btn btn-success add-btn" data-bs-toggle="modal" data-bs-target="#addRepairModal"><i class="fa fa-plus"></i> Add Repair</button>
            @if($client->devices->count() > 0)
            <div class="table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Device</th><th>Problem</th><th>Technician</th><th>Date</th><th>Status</th><th>Cost</th><th>Report</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($client->devices as $device)
                            @foreach($device->repairs as $repair)
                                <tr>
                                    <td>{{ $device->brand }} {{ $device->model }}</td>
                                    <td>{{ $repair->problem_description }}</td>
                                    <td>{{ $repair->technician->name ?? 'N/A' }}</td>
                                    <td>{{ $repair->received_date }}</td>
                                    <td>{{ ucfirst($repair->repair_status) }}</td>
                                    <td>{{ $repair->estimated_cost ?? 'N/A' }}</td>
                                    <td>@if($repair->repair_report_file)<a href="{{ asset('storage/repairs/'.$repair->repair_report_file) }}" target="_blank">View</a>@else N/A @endif</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else <p class="no-items">No repairs found.</p> @endif
        </div>

        <!-- Transactions -->
        <div class="tab-pane fade" id="transactions">
            <button class="btn btn-success add-btn" data-bs-toggle="modal" data-bs-target="#addTransactionModal"><i class="fa fa-plus"></i> Add Transaction</button>
            <form id="transactionsFilterForm" class="mb-2">
                <div class="row g-2">
                    <div class="col-6 col-md-3"><input type="date" name="start_date" class="form-control"></div>
                    <div class="col-6 col-md-3"><input type="date" name="end_date" class="form-control"></div>
                    <div class="col-6 col-md-3">
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="payment">Payment</option>
                            <option value="refund">Refund</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
                </div>
            </form>
            <div id="transactionsTableContainer">
                @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="report-table">
                        <thead>
                            <tr><th>Date</th><th>Type</th><th>Amount</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $tx)
                                <tr>
                                    <td>{{ $tx->created_at->format('d M Y') }}</td>
                                    <td>{{ ucfirst($tx->type) }}</td>
                                    <td>{{ number_format($tx->amount,2) }}</td>
                                    <td>{{ ucfirst($tx->status) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else <p class="no-items">No transactions found.</p> @endif
            </div>
        </div>

        <!-- Notifications -->
        <div class="tab-pane fade" id="notifications">
            <button class="btn btn-success add-btn" data-bs-toggle="modal" data-bs-target="#addNotificationModal"><i class="fa fa-plus"></i> Add Notification</button>
            @if($notifications->count() > 0)
                <div>
                    @foreach($notifications as $note)
                    <div class="notification-card {{ $note->read_status == 0 ? 'fw-bold' : '' }}">
                        <small class="text-muted">{{ $note->created_at->diffForHumans() }}</small><br>
                        {{ $note->message }}
                    </div>
                    @endforeach
                </div>
            @else <p class="no-items">No notifications found.</p> @endif
        </div>
    </div>
</div>

@include('client.footer')
@include('client.modals.edit_profile')
@include('client.modals.add_device')
@include('client.modals.add_repair')
@include('client.modals.add_transaction')
@include('client.modals.add_notification')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.notification-card').forEach(item => { if(item.classList.contains('fw-bold')) item.style.backgroundColor='#eaf4ff'; });
    document.querySelectorAll('.card-device').forEach(card => { card.addEventListener('click', () => card.classList.toggle('shadow-lg')); });
    document.getElementById('transactionsFilterForm').addEventListener('submit', function(e){
        e.preventDefault();
        let formData = new FormData(this);
        fetch("{{ route('client.transactions.filter') }}?" + new URLSearchParams(formData), { headers:{'X-Requested-With':'XMLHttpRequest'} })
        .then(res=>res.text()).then(html=>{ document.getElementById('transactionsTableContainer').innerHTML=html; })
        .catch(err=>console.error(err));
    });
});
</script>
