@include('supervisor.header')
@include('supervisor.sidebar')
@include('supervisor.connect')
<style>
/* Container */
.container {
    width: 80%;
    margin-left: 240px;
    margin-top: 50px;
    padding: 1rem;
}

/* Headings */
h1, h2, h3 { font-family: 'Inter', sans-serif; }
h1 { font-size: 2rem; font-weight: 700; margin-bottom: 1.5rem; }
h2 { font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; }
h3 { font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; }

/* Forms */
form div { margin-bottom: 1rem; }
input[type="time"], input[type="url"], textarea, select {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    box-sizing: border-box;
}
textarea { resize: vertical; min-height: 3rem; }
select[multiple] { min-height: 6rem; }

/* Buttons */
button { font-size: 0.875rem; font-weight: 500; border: none; cursor: pointer; border-radius: 0.375rem; transition: background 0.2s ease-in-out; padding: 0.5rem 0.75rem; }
button:hover { opacity: 0.9; }

/* Button colors */
button.bg-blue-600 { background-color: #4f46e5; color: #fff; height:30px;width:120px; text-align:center;}
button.bg-blue-600:hover { background-color: #1d4ed8; }
button.bg-green-600 { background-color: #4f46e5; color: #fff;  height:30px;width:90px;}
button.bg-green-600:hover { background-color: #4f46e5; }
button.bg-yellow-600 { background-color:#4f46e5; color: #fff;  height:30px;width:90px;}
button.bg-yellow-600:hover { background-color: #b45309; }
button.bg-red-600 { background-color: #dc2626; color: #fff;  height:30px;width:90px;}
button.bg-red-600:hover { background-color: #b91c1c; }
button.bg-gray-600 { background-color: #4f46e5; color: #fff;}
button.bg-gray-600:hover { background-color: #4f46e5; }
button.bg-teal-600 { background-color: #0d9488; color: #fff; }
button.bg-teal-600:hover { background-color: #0f766e; }

/* Tables */
table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
th, td { border: 1px solid #e5e7eb; padding: 0.75rem 1rem; text-align: left; vertical-align: middle; }
thead tr { background-color: #f3f4f6; }
tbody tr:hover { background-color: #f9fafb; }
td.flex { display: flex; gap: 0.5rem; flex-wrap: wrap; }

/* Modals */
.modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); display: none; justify-content: center; align-items: center; z-index: 50; }
.modal.flex { display: flex; }
.modal-content { background-color: #fff; padding: 1rem; border-radius: 0.5rem; width: 24rem; max-width: 90%; }

/* Responsive grid */
@media (min-width: 768px) { .grid-cols-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; } }

/* Alert messages */
.bg-green-100 { background-color: #d1fae5; color: #047857; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; }

/* Link buttons container */
.link-buttons { display: flex; gap: 0.5rem; margin-bottom: 0.5rem; }
</style>

<div class="container">
    <h1>Supervisor Meetings</h1>

    @if(session('success'))
        <div class="bg-green-100">{{ session('success') }}</div>
    @endif

    {{-- Create Meeting Form --}}
    <div class="bg-white p-4 rounded shadow">
        <h2>Create Meeting</h2>
        <form action="{{ url('/supervisor/meetings/create') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label>Time</label>
                    <input type="time" name="time" required>
                </div>
                <div>
                    <label>Link</label>
                    <div class="link-buttons">
                        <button type="button" class="bg-teal-600" onclick="generateGoogleMeet()">Google Meet</button>
                        <button type="button" class="bg-blue-600" onclick="generateZoom()">Zoom</button>
                    </div>
                    <input type="url" name="link" id="meetingLink" placeholder="https://..." required>
                </div>
            </div>
            <div class="mt-4">
                <label>Description</label>
                <textarea name="description" placeholder="Optional"></textarea>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-blue-600">Create Meeting</button>
            </div>
        </form>
    </div>

    {{-- Meetings Table --}}
    <div class="bg-white p-4 rounded shadow mt-6">
        <h2>Meetings</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Time</th>
                    <th>Link</th>
                    <th>Description</th>
                    <th>Roles</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($meetings as $meeting)
                @php
                    $roles = is_string($meeting->roles) ? json_decode($meeting->roles, true) : $meeting->roles;
                @endphp
                <tr>
                    <td>{{ $meeting->id }}</td>
                    <td>{{ $meeting->time }}</td>
                    <td><a href="{{ $meeting->link }}" target="_blank" class="text-blue-600">Open Link</a></td>
                    <td>{{ $meeting->description }}</td>
                    <td>{{ $meeting->status == 'Unpublished' ? 'No role selected' : (is_array($roles) ? implode(', ', $roles) : '') }}</td>
                    <td class="flex gap-2">
                        <button onclick="openViewModal({{ $meeting->id }})" class="bg-green-600">View</button>
                        <button onclick="openEditModal({{ $meeting->id }})" class="bg-yellow-600">Edit</button>
                        <form action="{{ url('/supervisor/meetings/'.$meeting->id.'/delete') }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            <button type="submit" class="bg-red-600">Delete</button>
                        </form>
                        @if($meeting->status == 'Unpublished')
                        <button onclick="openPublishModal({{ $meeting->id }})" class="bg-blue-600">Publish</button>
                        @else
                        <form action="{{ url('/supervisor/meetings/'.$meeting->id.'/unpublish') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-gray-600">Unpublish</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- View Modal --}}
<div id="viewModal" class="modal">
    <div class="modal-content">
        <h3>Meeting Details</h3>
        <div id="viewContent"></div>
        <button onclick="closeViewModal()" class="bg-gray-600 mt-2">Close</button>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h3>Edit Meeting</h3>
        <form id="editForm" method="POST">@csrf
            <div><label>Time</label><input type="time" name="time" id="editTime" required></div>
            <div><label>Link</label><input type="url" name="link" id="editLink" required></div>
            <div><label>Description</label><textarea name="description" id="editDescription"></textarea></div>
            <div class="mt-2 flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="bg-gray-600">Cancel</button>
                <button type="submit" class="bg-blue-600">Update</button>
            </div>
        </form>
    </div>
</div>

{{-- Publish Modal --}}
<div id="publishModal" class="modal">
    <div class="modal-content">
        <h3>Select Roles to Publish</h3>
        <form id="publishForm" method="POST">@csrf
            <select name="roles[]" id="publishRoles" multiple required>
                <option value="manager">Manager</option>
                <option value="supervisor">Supervisor</option>
                <option value="technician">Technician</option>
                <option value="mechanic">Mechanic</option>
                <option value="mediator">Mediator</option>
                <option value="client">Client</option>
                <option value="businessperson">Businessperson</option>
                <option value="craftsperson">Craftsperson</option>
            </select>
            <div class="mt-2 flex justify-end gap-2">
                <button type="button" onclick="closePublishModal()" class="bg-gray-600">Cancel</button>
                <button type="submit" class="bg-blue-600">Publish</button>
            </div>
        </form>
    </div>
</div>

@php
$meetingsForJS = $meetings->map(function($m){
    $mArray = $m->toArray();
    $mArray['roles'] = is_string($mArray['roles']) ? json_decode($mArray['roles'], true) : $mArray['roles'];
    return $mArray;
});
@endphp

<script>
const meetings = @json($meetingsForJS);

function openViewModal(id){
    const meeting = meetings.find(m => m.id === id);
    const roles = meeting.status === 'Unpublished' ? 'No role selected' : (meeting.roles ? meeting.roles.join(', ') : '');
    const content = `<p><strong>Time:</strong> ${meeting.time}</p>
                     <p><strong>Link:</strong> <a href="${meeting.link}" target="_blank">${meeting.link}</a></p>
                     <p><strong>Description:</strong> ${meeting.description}</p>
                     <p><strong>Roles:</strong> ${roles}</p>`;
    document.getElementById('viewContent').innerHTML = content;
    document.getElementById('viewModal').classList.add('flex');
}
function closeViewModal(){ document.getElementById('viewModal').classList.remove('flex'); }

function openEditModal(id){
    const meeting = meetings.find(m => m.id === id);
    document.getElementById('editTime').value = meeting.time;
    document.getElementById('editLink').value = meeting.link;
    document.getElementById('editDescription').value = meeting.description;
    document.getElementById('editForm').action = `/supervisor/meetings/${id}/update`;
    document.getElementById('editModal').classList.add('flex');
}
function closeEditModal(){ document.getElementById('editModal').classList.remove('flex'); }

function openPublishModal(id){
    document.getElementById('publishForm').action = `/supervisor/meetings/${id}/publish`;
    document.getElementById('publishModal').classList.add('flex');
}
function closePublishModal(){ document.getElementById('publishModal').classList.remove('flex'); }

function generateGoogleMeet(){
    document.getElementById('meetingLink').value = 'https://meet.google.com/new';
}

function generateZoom(){
    document.getElementById('meetingLink').value = 'https://zoom.us/start/videomeeting';
}
</script>
@include('supervisor.footer')
