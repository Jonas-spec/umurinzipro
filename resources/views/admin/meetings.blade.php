@include('admin.header')
@include('admin.sidebar')
@include('admin.connect')

<style>
.meetings-page {
    width: 80%;
    margin-left: 240px;
    margin-top: 40px;
    padding: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

@media (max-width: 992px) {
    .meetings-page {
        width: 100%;
        margin-left: 0;
        padding: 15px;
    }
}

.meetings-form div { margin-bottom: 15px; }

.meetings-form input,
.meetings-form textarea,
.meetings-form select,
.meetings-form button {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

.meetings-form button {
    background-color: #007bff;
    color: #fff;
    border: none;
    cursor: pointer;
    transition: background 0.3s;
}

.meetings-form button:hover { background-color: #0056b3; }

.meetings-success-message {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.meetings-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.meetings-table th,
.meetings-table td {
    border-bottom: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

.meetings-table th { background-color: #f8f9fa; }

.action-btn {
    padding: 5px 10px;
    border-radius: 4px;
    text-decoration: none;
    margin-right: 5px;
    font-size: 0.9rem;
    border: none;
    cursor: pointer;
}

.edit-btn { background: #ffc107; color: #000; }
.delete-btn { background: #dc3545; color: #fff; }
.publish-btn { background: #28a745; color: #fff; }
.unpublish-btn { background: #6c757d; color: #fff; }

select[multiple] { height:auto; }

@media (max-width: 576px) {
    .meetings-table th, .meetings-table td { font-size:0.85rem; padding:8px; }
    .action-btn { margin-bottom:5px; }
}

/* Edit Modal Styles */
#editModal {
    display: none;
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
}
#editModal .modal-content {
    background: #fff;
    max-width: 400px;
    margin: 100px auto;
    padding: 20px;
    border-radius: 8px;
    position: relative;
}
#editModal h3 { margin-bottom: 15px; }
#editModal button.close-btn {
    position: absolute;
    top:10px;
    right:10px;
    background:#dc3545;
    color:#fff;
    border:none;
    padding:5px 10px;
    border-radius:4px;
    cursor:pointer;
}
</style>

<div class="meetings-page">
    <h1>Meetings</h1>

    @if(session('success'))
        <div class="meetings-success-message">{{ session('success') }}</div>
    @endif

    <form action="{{ route('meetings.store') }}" method="POST" class="meetings-form">
        @csrf
        <div>
            <label>Time:</label>
            <input type="time" name="time" placeholder="Select meeting time" required>
        </div>
        <div>
            <label>Link:</label>
            <input type="url" name="link" placeholder="Enter meeting link" required>
        </div>
        <div>
            <label>Description:</label>
            <textarea name="description" rows="3" placeholder="Enter meeting description"></textarea>
        </div>
        <button type="submit">Create Meeting</button>
    </form>

    <hr>

    <h2>All Meetings</h2>
    <table class="meetings-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Time</th>
                <th>Link</th>
                <th>Description</th>
                <th>Status</th>
                <th>Roles</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($meetings as $index => $meeting)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $meeting->time }}</td>
                    <td><a href="{{ $meeting->link }}" target="_blank">Join</a></td>
                    <td>{{ $meeting->description }}</td>
                    <td>{{ ucfirst($meeting->status) }}</td>
                    <td>{{ $meeting->roles ? implode(', ', $meeting->roles) : '-' }}</td>
                    <td>
                        <button onclick="openEditModal({{ $meeting->id }}, '{{ $meeting->time }}', '{{ $meeting->link }}', '{{ $meeting->description }}')" class="action-btn edit-btn">Edit</button>

                        <form action="{{ route('meetings.destroy',$meeting->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this meeting?');" class="action-btn delete-btn">Delete</button>
                        </form>

                        @if($meeting->status == 'unpublished')
                            <form action="{{ route('meetings.publish',$meeting->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <select name="roles[]" multiple required>
                                    <option value="Manager">Manager</option>
                                    <option value="Supervisor">Supervisor</option>
                                    <option value="Mediator">Mediator</option>
                                    <option value="Client">Client</option>
                                    <option value="Technician">Technician</option>
                                    <option value="Mechanic">Mechanic</option>
                                    <option value="Tailor">Tailor</option>
                                    <option value="BusinessPerson">BusinessPerson</option>
                                    <option value="CraftPerson">CraftPerson</option>
                                </select>
                                <button type="submit" class="action-btn publish-btn">Publish</button>
                            </form>
                        @else
                            <form action="{{ route('meetings.unpublish',$meeting->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="action-btn unpublish-btn">Unpublish</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No meetings found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div id="editModal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeEditModal()">X</button>
        <h3>Edit Meeting</h3>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label>Time:</label>
                <input type="time" name="time" id="editTime" required>
            </div>
            <div>
                <label>Link:</label>
                <input type="url" name="link" id="editLink" required>
            </div>
            <div>
                <label>Description:</label>
                <textarea name="description" rows="3" id="editDescription"></textarea>
            </div>
            <button type="submit" class="action-btn edit-btn">Update</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id, time, link, description){
    document.getElementById('editTime').value = time;
    document.getElementById('editLink').value = link;
    document.getElementById('editDescription').value = description;

    const form = document.getElementById('editForm');
    form.action = '/admin/meetings/' + id; // Update route
    document.getElementById('editModal').style.display = 'block';
}

function closeEditModal(){
    document.getElementById('editModal').style.display = 'none';
}
</script>

@include('admin.footer')
