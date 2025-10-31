@include('admin.header')
@include('admin.sidebar')
@include('admin.connect')
<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Poppins', sans-serif; background: #f5f7fa; color: #333; font-size: 14px; }
    .page-container { width: 78%; margin-left: 265px; margin-top: 100px; max-width: 1400px; }
    .page-container h2 { font-size: 16px; font-weight: 600; }
    input, select, button { font-size: 12px; padding: 0.25rem 0.5rem; }
    table { border-collapse: collapse; width: 100%; }
    table th, table td { padding: 0.5rem; border-bottom: 1px solid #e5e7eb; }
    table th { background-color: #f9fafb; font-weight: 600; color: #555; }
    .pagination-btn { cursor: pointer; padding: 0.3rem 0.6rem; border-radius: 5px; font-size: 12px; margin: 0 3px; background: #f0f0f0; color: #333; }
    .pagination-btn.active { background: #924FC2; color: #fff; }
    .pagination-btn:hover { background: #924FC2; color: #fff; }
    #searchInput { width: 100%; border: none; border-bottom: 1px solid #924FC2; }
    @media (max-width: 1024px) { .page-container { margin-left: 0; width: 95%; } #searchInput { width: 50%; } }
    @media (max-width: 640px) { .page-container { width: 100%; padding: 5px; } #searchInput { width: 100%; } }
    
</style>

<div class="page-container">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-gray-700"><i class="fa fa-user-friends"></i> Clients Management</h2>
        <button onclick="openModal('addModal')" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">+ Add Client</button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 mb-3 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-2 mb-3 rounded">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 mb-3 rounded">
            <ul class="text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Search & Pagination Controls -->
    <div class="flex justify-between items-center mb-3">
        <div class="flex items-center space-x-2">
            <label for="rowsPerPage" class="text-xs text-gray-600">Show</label>
            <select id="rowsPerPage" class="border rounded text-xs p-1">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="15">15</option>
            </select>
            <span class="text-xs text-gray-600">entries</span>
        </div>
        <div class="flex items-center">
<input type="text" id="searchInput" placeholder="Search clients..." class="search" style="width:30%;">
        </div>
    </div>

    <!-- Clients Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow-sm">
        <table id="clientsTable" class="text-xs">
            <thead>
                <tr class="text-left">
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @php $emails = []; @endphp
                @foreach($clients as $client)
                    @if(!in_array($client->email, $emails))
                        @php $emails[] = $client->email; @endphp
                        <tr class="hover:bg-gray-50">
                            <td></td> <!-- Dynamic numbering -->
                            <td>{{ $client->name }}</td>
                            <td>{{ $client->phone }}</td>
                            <td>{{ $client->email }}</td>
                            <td>{{ $client->city }}</td>
                            <td>
                                <span class="px-2 py-1 text-xs rounded 
                                    {{ $client->status == 'active' ? 'bg-green-100 text-green-700' : ($client->status == 'inactive' ? 'bg-gray-200 text-gray-600' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst($client->status) }}
                                </span>
                            </td>
                            <td class="text-center space-x-1">
                                <button onclick="viewClient({{ $client }})" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">View</button>
                                <button onclick="editClient({{ $client }})" class="text-yellow-600 hover:text-yellow-800 text-xs font-semibold">Edit</button>
                                @if($client->status == 'active')
                                    <form action="{{ route('admin.clients.deactivate', $client->id) }}" method="POST" class="inline">@csrf
                                        <button type="submit" class="text-gray-600 hover:text-gray-800 text-xs font-semibold">Deactivate</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.clients.activate', $client->id) }}" method="POST" class="inline">@csrf
                                        <button type="submit" class="text-green-600 hover:text-green-800 text-xs font-semibold">Activate</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.clients.delete', $client->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this client?')" class="text-red-600 hover:text-red-800 text-xs font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Custom Pagination -->
    <div id="pagination" class="mt-3 flex justify-end space-x-1"></div>
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-4 w-1/3 shadow">
        <h3 class="text-sm font-semibold mb-2">Add New Client</h3>
        <form id="addClientForm" action="{{ route('admin.clients.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-2">
                <input name="name" placeholder="Full Name" class="border p-1 rounded" required>
                <input name="phone" placeholder="Phone" class="border p-1 rounded" required>
                <input id="emailInput" name="email" placeholder="Email" class="border p-1 rounded">
                <input name="city" placeholder="City" class="border p-1 rounded">
                <select name="status" class="border p-1 rounded">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                </select>
                <input name="country" placeholder="Country" class="border p-1 rounded" value="Rwanda">
            </div>
            <p id="emailError" class="text-red-500 text-xs mt-1 hidden">This email is already taken. Try another.</p>
            <div class="flex justify-end mt-3">
                <button type="button" onclick="closeModal('addModal')" class="text-gray-600 mr-2">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- View Modal -->
<div id="viewModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-4 w-1/3 shadow text-sm" id="viewContent"></div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-4 w-1/3 shadow" id="editContent"></div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

function viewClient(client) {
    openModal('viewModal');
    document.getElementById('viewContent').innerHTML = `
        <h3 class="font-semibold mb-2">Client Details</h3>
        <p><b>Name:</b> ${client.name}</p>
        <p><b>Phone:</b> ${client.phone}</p>
        <p><b>Email:</b> ${client.email ?? ''}</p>
        <p><b>City:</b> ${client.city ?? ''}</p>
        <p><b>Country:</b> ${client.country ?? ''}</p>
        <p><b>Status:</b> ${client.status}</p>
        <div class="flex justify-end mt-3">
            <button onclick="closeModal('viewModal')" class="bg-gray-300 text-gray-700 px-3 py-1 rounded text-xs">Close</button>
        </div>`;
}

function editClient(client) {
    openModal('editModal');
    document.getElementById('editContent').innerHTML = `
        <h3 class="font-semibold mb-2 text-sm">Edit Client</h3>
        <form method="POST" action="/admin/clients/update/${client.id}">
            @csrf
            <div class="grid grid-cols-2 gap-2 text-sm">
                <input name="name" value="${client.name}" class="border p-1 rounded" required>
                <input name="phone" value="${client.phone}" class="border p-1 rounded" required>
                <input name="email" value="${client.email ?? ''}" class="border p-1 rounded">
                <input name="city" value="${client.city ?? ''}" class="border p-1 rounded">
                <select name="status" class="border p-1 rounded">
                    <option ${client.status==='active'?'selected':''}>active</option>
                    <option ${client.status==='inactive'?'selected':''}>inactive</option>
                    <option ${client.status==='pending'?'selected':''}>pending</option>
                </select>
            </div>
            <div class="flex justify-end mt-3">
                <button type="button" onclick="closeModal('editModal')" class="text-gray-600 mr-2">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs">Update</button>
            </div>
        </form>`;
}

/* --- Real-time Email Check --- */
const emailInput = document.getElementById('emailInput');
const emailError = document.getElementById('emailError');
emailInput.addEventListener('input', async () => {
    const email = emailInput.value.trim();
    if(email !== ''){
        const res = await fetch(`/admin/clients/check-email?email=${encodeURIComponent(email)}`);
        const data = await res.json();
        emailError.classList.toggle('hidden', !data.exists);
    } else {
        emailError.classList.add('hidden');
    }
});

/* --- Pagination & Search with dynamic numbering --- */
const rowsPerPageSelect = document.getElementById('rowsPerPage');
const searchInputField = document.getElementById('searchInput');
const tableRows = Array.from(document.querySelectorAll('#tableBody tr'));
const paginationDiv = document.getElementById('pagination');
let currentPage = 1;

function renderTable() {
    const perPage = parseInt(rowsPerPageSelect.value);
    const search = searchInputField.value.toLowerCase();
    const filteredRows = tableRows.filter(row => row.textContent.toLowerCase().includes(search));
    const totalPages = Math.ceil(filteredRows.length / perPage);
    currentPage = Math.min(currentPage, totalPages || 1);

    tableRows.forEach(row => row.style.display = 'none');
    const start = (currentPage-1)*perPage;
    const end = start + perPage;
    filteredRows.slice(start, end).forEach((row, idx) => {
        row.style.display = '';
        row.cells[0].innerText = start + idx + 1; // Dynamic numbering
    });

    paginationDiv.innerHTML='';
    for(let i=1;i<=totalPages;i++){
        const btn = document.createElement('button');
        btn.innerText = i;
        btn.className = 'pagination-btn'+(i===currentPage?' active':'');
        btn.onclick = () => { currentPage = i; renderTable(); };
        paginationDiv.appendChild(btn);
    }
}

rowsPerPageSelect.addEventListener('change', () => { currentPage=1; renderTable(); });
searchInputField.addEventListener('keyup', () => { currentPage=1; renderTable(); });
renderTable();
</script>
@include('admin.footer')