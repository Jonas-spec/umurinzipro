@include('manager.header')
@include('manager.sidebar')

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

.meetings-table th {
    background-color: #f8f9fa;
}

@media (max-width: 576px) {
    .meetings-table th, .meetings-table td { font-size:0.85rem; padding:8px; }
}
</style>

<div class="meetings-page">
    <h1>Business Person Meetings</h1>

    <div id="success-message" class="meetings-success-message" style="display:none;"></div>

    <table class="meetings-table">
        <thead>
            <tr>
                <th>#</th> <!-- Numbering instead of ID -->
                <th>Time</th>
                <th>Link</th>
                <th>Description</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody id="meetings-body">
            <tr>
                <td colspan="5" style="text-align:center;">Loading meetings...</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    fetchMeetings();

    function fetchMeetings() {
        fetch("{{ route('manager.meetings.data') }}")
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('meetings-body');
            tbody.innerHTML = '';

            if(data.length === 0){
                tbody.innerHTML = `<tr><td colspan="5" style="text-align:center;">No meetings available</td></tr>`;
                return;
            }

            data.forEach((meeting, index) => {  // <-- index added
                let row = document.createElement('tr');

                row.innerHTML = `
                    <td>${index + 1}</td>  <!-- Numbering -->
                    <td>${meeting.time}</td>
                    <td><a href="${meeting.link}" target="_blank">Join</a></td>
                    <td>${meeting.description ?? '-'}</td>
                    <td>${meeting.created_at}</td>
                `;

                tbody.appendChild(row);
            });
        })
        .catch(error => {
            console.error('Error fetching meetings:', error);
        });
    }

    // Optional: Refresh every 30 seconds
    setInterval(fetchMeetings, 30000);
});
</script>

@include('manager.footer')
