@include('admin.header')
@include('admin.sidebar')

<style>
    body, html {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f9fafb;
        color: #333;
        overflow-x: hidden;
    }

    .container {
        width: 80%;
        margin-left: 240px;
        margin-top: 60px;
        padding: 20px;
        box-sizing: border-box;
    }

    h2 {
        color: #4f46e5;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .filter-form,
    .table-wrapper,
    .dashboard-widget,
    .mediator-info {
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
        padding: 25px;
        margin-bottom: 25px;
    }

    .form-select,
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }

    button,
    .btn {
        background-color: #4f46e5;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 10px 15px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background-color: #3730a3;
    }

    .btn-sm {
        padding: 8px 12px;
        font-size: 13px;
    }

    .alert-success {
        background-color: #dcfce7;
        border: 1px solid #bbf7d0;
        padding: 10px 15px;
        border-radius: 5px;
        color: #166534;
        margin-bottom: 15px;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 60px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th,
    td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: left;
        vertical-align: top;
    }

    thead {
        background-color: #f1f5f9;
    }

    .badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        color: white;
    }

    .badge-success { background-color: #22c55e; }
    .badge-warning { background-color: #facc15; }

    .table-responsive {
        overflow-x: auto;
    }

    .export-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 15px;
    }

    .file-link {
        display: block;
        margin-top: 5px;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .container {
            width: 100%;
            margin-left: 0;
            padding: 15px;
        }

        .export-buttons {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>

<div class="container">
    <h2>Mediator Dashboard</h2>

    <!-- Mediator Info -->
    <div class="mediator-info">
        <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        <p><strong>Level:</strong> {{ ucfirst($mediator->level ?? 'N/A') }}</p>
        <p><strong>Total Transactions:</strong> {{ $mediator->total_transactions ?? 0 }}</p>
        <p><strong>Commission %:</strong> {{ $mediator->commission_percentage ?? 0 }}%</p>
        <p><strong>Status:</strong> 
            @if(($mediator->status ?? 'inactive') == 'active')
                <span class="badge badge-success">Active</span>
            @else
                <span class="badge badge-warning">Inactive</span>
            @endif
        </p>
    </div>

    <!-- Transactions Table -->
    <h3>Your Transactions</h3>
    @if(isset($transactions) && $transactions->isEmpty())
        <p>No transactions recorded yet.</p>
    @elseif(isset($transactions))
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client Name</th>
                        <th>Job Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Approved By Admin</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->id }}</td>
                        <td>{{ $transaction->client->name ?? 'N/A' }}</td>
                        <td>{{ $transaction->job_type ?? 'N/A' }}</td>
                        <td>{{ number_format($transaction->amount,2) }}</td>
                        <td>{{ ucfirst($transaction->status) }}</td>
                        <td>{{ $transaction->approved_by_admin ? 'Yes' : 'No' }}</td>
                        <td>{{ $transaction->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>No transaction data available.</p>
    @endif
</div>

@include('admin.footer')
