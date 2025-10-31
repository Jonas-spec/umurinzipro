

@include('admin.header')
@include('admin.sidebar')
@include('admin.connect')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@300;400&display=swap" rel="stylesheet">

<style>
    .container {
        width: 80%;
        margin-left: 240px;
        margin-top: 60px;
        padding: 10px;
        font-size: 16px;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    h2 {
        margin-bottom: 10px;
        font-weight: bold;
        font-size: 20px;
    }

    .cards {
        display: flex;
        flex-wrap: wrap;
        font-size: 14px;
        gap: 10px;
        margin-bottom: 15px;
    }
    .card {
        flex: 1;
        min-width: 120px;
        font-size: 14px;
        height:140px;
        background: #924FC2;
        color:white;
        border-radius: 6px;
        padding: 10px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        text-align: center;
    }
    .card:hover { background: #2d4738ff;}

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        background: #fff;
        border-radius: 6px;
        overflow: hidden;
        font-size: 14px;
    }

    table th, table td {
        padding: 6px;
        border-bottom: 1px solid #924FC2;
        text-align: left;
    }

    table th {
        background: #f8f9fa;
        font-weight: bold;
        border-top: none;
    }

    .btn {
        display: inline-block;
        font-size: 10px;
        padding: 3px 6px;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
        margin-right: 2px;
    }

    .btn-primary { background: #00C853; color: #fff; border: none; width:45px;height:25px;font-size:14px; }
    .btn-primary:hover{ background: #ffc107; }
    .btn-update{ background: #924FC2;width:55px;height:45px;font-size:14px;border: none;}
    .btn-update:hover{ background: #ffc107;}
    .btn-success { background: #924FC2; color: #fff; border: none; width:45px;height:45px;font-size:14px;}
    .btn-success:hover { background: #00C853; color: #fff;}
    .btn-danger { background: #dc3545; color: #fff; border: none; width:55px;height:25px;font-size:14px;}
    .btn-warning { background: #ffc107; color: #000; border: none; width:60px;height:25px;font-size:14px; margin-top:14px;}
    .btn-warning:hover { background: #00C853;}
    .btn-info { background: #924FC2; color: #fff; border: none;width:45px;height:25px;font-size:14px; }
    .btn-info:hover { background: #ffc107; }

    .modal {
        display: none;
        position: fixed;
        z-index: 1050;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        width: 550px;
        max-width: 95%;
        max-height: 75vh;
        overflow-y: auto;
        font-size: 18px;
        border: none;
        border-bottom: 3px solid #924FC2;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        border-bottom: 1px solid #eee;
        padding-bottom: 8px;
    }

    .modal-header h5 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #333;
    }

    .close {
        cursor: pointer;
        font-size: 1.8rem;
        color: #666;
        transition: color 0.3s ease;
    }

    .close:hover {
        color: #e74c3c;
    }

    .form-group {
        margin-bottom: 8px;
    }

    .form-label {
        font-weight: bold;
        display: block;
        margin-bottom: 3px;
        font-size: 20px;
    }

    .form-control, .form-select {
        width: 100%;
        padding: 6px;
        font-size: 20px;
        border: 1px solid #ccc;
        border-radius: 3px;
        box-sizing: border-box;
    }

    /* Pagination + search row */
    .table-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
        gap: 10px;
    }

  #searchInput {
    padding: 5px 8px;
    font-size: 16px;
    border-radius: 3px;
    border-top: none;
    border-right: none;
    border-left: none;
    border: 2px solid #924FC2;
    width: 80%;
}
    .pagination-container {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
    }

    .pagination {
        display: flex;
        gap: 3px;
    }

    .pagination button {
        padding: 3px 6px;
        font-size: 14px;
        border: 1px solid #924FC2;
        background: white;
        color: #924FC2;
        cursor: pointer;
        border-radius: 3px;
    }

    .pagination button.active {
        background: #924FC2;
        color: white;
    }

    #itemsPerPage {
        padding: 2px 4px;
        font-size: 17px;
        border-radius: 3px;
        border: 1px solid #ccc;
    }

    #add_user{width:100px;height:40px;font-size: 17px;border-radius:5px;margin-left:90.5%;}
</style>

<div class="container">
    <h2 style="color:#924FC2; font-size:25px;">User Management</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="cards">
        <div class="card total">
            <p style="font-weight: bold;">Total Users</p>
            <h2>{{ $users->total() }}</h2>
            <i class="fa fa-calendar" style="color:white;"></i> <span>This month</span>
        </div>
        <div class="card active">
            <p style="font-weight: bold;">Active Users</p>
            <h2>{{ $users->where('status', 'active')->count() }}</h2>
            <i class="fa fa-check-circle" style="color:white;"></i> <span>Active status</span>
        </div>
        <div class="card inactive">
            <p style="font-weight: bold;">Inactive Users</p>
            <h2>{{ $users->where('status', 'inactive')->count() }}</h2>
            <i class="fa fa-exclamation-circle" style="color:white;"></i> <span>Needs review</span>
        </div>
        <div class="card admin">
            <p style="font-weight: bold;">Admin Users</p>
            <h2>{{ $users->filter(fn($u) => $u->hasRole('Admin'))->count() }}</h2>
           <i class="fa fa-user-shield" style="color:white;"></i> <span>Admins</span>
        </div>
    </div>

    <button class="btn btn-success" id="add_user" onclick="openModal('addUserModal')">+ Add User</button>

    <div class="table-controls">
        <input type="text" id="searchInput" placeholder="Search all columns..." onkeyup="filterTable()">
        <div class="pagination-container">
            <label for="itemsPerPage">Rows:</label>
            <select id="itemsPerPage" onchange="setupPagination()">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="20">20</option>
            </select>
            <div class="pagination" id="pagination"></div>
        </div>
    </div>

    <table id="usersTable">
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>User</th><th>Email</th><th>Phone</th><th>Roles</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @foreach ($users as $key => $user)
                <tr>
                    <td>{{ $users->firstItem() + $key }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>
                        @foreach($user->roles as $role)
                            <span class="badge bg-info text-dark">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <form action="{{ route('admin.users.toggleStatus', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning">
                                {{ ucfirst($user->status ?? 'inactive') }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <button class="btn btn-info" onclick="openViewModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->username }}', '{{ $user->email }}', '{{ $user->phone }}')">View</button>
                        <button class="btn btn-primary" onclick="openEditModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->username }}', '{{ $user->email }}', '{{ $user->phone }}')">Edit</button>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this user?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- View User Modal -->
<div id="viewUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <i class="fa fa-user" style="color:white; background-color:#924FC2; padding:10px; border-radius:5px; display:inline-block; width:250px; text-align:center; margin-left:140px;">View User</i>
            <span class="close" onclick="closeModal('viewUserModal')">&times;</span>
        </div>
        <div class="form-group">
            <label class="form-label">Name</label>
            <p id="view_name"></p>
        </div>
        <div class="form-group">
            <label class="form-label">Username</label>
            <p id="view_username"></p>
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <p id="view_email"></p>
        </div>
        <div class="form-group">
            <label class="form-label">Phone</label>
            <p id="view_phone"></p>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
             <i class="fa fa-user" style="color:white; background-color:#924FC2; padding:10px; border-radius:5px; display:inline-block; width:250px; text-align:center; margin-left:140px;">Add User</i>
            <span class="close" onclick="closeModal('addUserModal')">&times;</span>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Roles</label>
                <select name="roles[]" multiple class="form-select">
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success" style="padding: 12px 30px; font-size: 18px; width: 200px;">Save</button>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <i class="fa fa-user" style="color:white; background-color:#924FC2; padding:10px; border-radius:5px; display:inline-block; width:250px; text-align:center; margin-left:140px;">Edit User</i>
            <span class="close" onclick="closeModal('editUserModal')">&times;</span>
        </div>
        <form id="editUserForm" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" id="edit_username" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" id="edit_email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" id="edit_phone" name="phone" class="form-control">
            </div>
            <button type="submit" class="btn btn-update" style="padding: 12px 30px; font-size: 18px; width: 200px;">Update</button>

        </form>
    </div>
</div>


@include('admin.footer')

<script>
function openModal(id) { document.getElementById(id).style.display = "flex"; }
function closeModal(id) { document.getElementById(id).style.display = "none"; }
function openViewModal(id, name, username, email, phone) {
    document.getElementById('view_name').innerText = name;
    document.getElementById('view_username').innerText = username;
    document.getElementById('view_email').innerText = email;
    document.getElementById('view_phone').innerText = phone;
    openModal('viewUserModal');
}
function openEditModal(id, name, username, email, phone) {
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('editUserForm').action = "/admin/users/" + id;
    openModal('editUserModal');
}

// Pagination
let current_page = 1;
let rows_per_page = 10;
const tbody = document.getElementById('tableBody');
const rows = tbody.getElementsByTagName('tr');
const pagination = document.getElementById('pagination');
const itemsPerPageSelect = document.getElementById('itemsPerPage');

function displayRows() {
    let start = (current_page - 1) * rows_per_page;
    let end = start + rows_per_page;
    for (let i = 0; i < rows.length; i++) {
        rows[i].style.display = (i >= start && i < end) ? '' : 'none';
    }
}

function setupPagination() {
    rows_per_page = parseInt(itemsPerPageSelect.value);
    current_page = 1;
    displayRows();
    pagination.innerHTML = '';
    let page_count = Math.ceil(rows.length / rows_per_page);
    for (let i = 1; i <= page_count; i++) {
        let btn = document.createElement('button');
        btn.innerText = i;
        if (i === current_page) btn.classList.add('active');
        btn.addEventListener('click', function() {
            current_page = i;
            displayRows();
            updatePaginationButtons();
        });
        pagination.appendChild(btn);
    }
}

function updatePaginationButtons() {
    const buttons = pagination.querySelectorAll('button');
    buttons.forEach((btn, idx) => {
        btn.classList.toggle('active', idx + 1 === current_page);
    });
}

// Search functionality
function filterTable() {
    const filter = document.getElementById('searchInput').value.toLowerCase();
    for (let i = 0; i < rows.length; i++) {
        const cols = rows[i].getElementsByTagName('td');
        let match = false;
        for (let j = 0; j < cols.length; j++) {
            if (cols[j].innerText.toLowerCase().indexOf(filter) > -1) {
                match = true;
                break;
            }
        }
        rows[i].style.display = match ? '' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', setupPagination);
</script>










