
<style>
    body {
        font-family: Arial, sans-serif;
    }
    .container {
        width: 80%;
        margin-left: 240px;
        margin-top: 40px;
    }
    h2 {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }
    table th, table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }
    table th {
        background-color: #f4f4f4;
    }
    table tr:hover {
        background-color: #f1f1f1;
    }
    .btn-book {
        display: inline-block;
        padding: 6px 12px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }
    .btn-book:hover {
        background-color: #0056b3;
    }
    .category-badge {
        display: inline-block;
        padding: 4px 8px;
        background-color: #28a745;
        color: white;
        border-radius: 4px;
        font-size: 12px;
    }
</style>

<div class="container">
    <h2>Available Services</h2>

    <table id="servicesTable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Available Time</th>
                <th>Category</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $service->name }}</td>
                <td>{{ $service->description ?? '-' }}</td>
                <td>{{ $service->price ? '$'.$service->price : '-' }}</td>
                <td>{{ $service->duration ?? '-' }}</td>
                <td>{{ $service->available_time ?? '-' }}</td>
                <td>
                    @if($service->category)
                        <span class="category-badge">{{ $service->category }}</span>
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($service->is_active)
                        <span style="color: green; font-weight: bold;">Active</span>
                    @else
                        <span style="color: red; font-weight: bold;">Inactive</span>
                    @endif
                </td>
                <td>
                    @if($service->is_active)
                    <a href="{{ route('confirmBooking', $service->id) }}" class="btn-book" onclick="return confirmBooking('{{ $service->name }}');">Book Now</a>
                    @else
                    <span style="color: gray;">Unavailable</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    // Confirm booking alert
    function confirmBooking(serviceName) {
        return confirm('Are you sure you want to book "' + serviceName + '"?');
    }

    // Optional: Basic sorting functionality
    const getCellValue = (tr, idx) => tr.children[idx].innerText || tr.children[idx].textContent;

    const comparer = (idx, asc) => (a, b) => ((v1, v2) => 
        v1 !== '' && v2 !== '' && !isNaN(v1) && !isNaN(v2) ? v1 - v2 : v1.toString().localeCompare(v2)
    )(getCellValue(asc ? a : b, idx), getCellValue(asc ? b : a, idx));

    document.querySelectorAll('th').forEach((th, idx) => {
        th.addEventListener('click', () => {
            const table = th.closest('table');
            Array.from(table.querySelectorAll('tbody tr'))
                .sort(comparer(idx, this.asc = !this.asc))
                .forEach(tr => table.querySelector('tbody').appendChild(tr) );
        });
    });
</script>
