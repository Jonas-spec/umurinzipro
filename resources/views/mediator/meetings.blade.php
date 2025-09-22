@include($role . '.header')
@include($role . '.sidebar')
@include($role . '.connect')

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

/* Tables */
table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
th, td { border: 1px solid #e5e7eb; padding: 0.75rem 1rem; text-align: left; vertical-align: middle; }
thead tr { background-color: #f3f4f6; }
tbody tr:hover { background-color: #f9fafb; }

/* Alert messages */
.bg-green-100 { background-color: #d1fae5; color: #047857; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; }
.bg-red-100 { background-color: #fee2e2; color: #b91c1c; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; }

/* Links */
a { text-decoration: none; }
a:hover { text-decoration: underline; color: #1d4ed8; }
</style>

<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Published Meetings</h1>

    @php
        // Filter only published meetings
        $publishedMeetings = $meetings->where('status', 'Published');
    @endphp

    @if($publishedMeetings->isEmpty())
        <div class="bg-red-100">No published meetings available!</div>
    @else
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">#</th>
                    <th class="py-2 px-4 border-b">Time</th>
                    <th class="py-2 px-4 border-b">Link</th>
                    <th class="py-2 px-4 border-b">Description</th>
                    <th class="py-2 px-4 border-b">Roles</th>
                    <th class="py-2 px-4 border-b">Status</th>
                    <th class="py-2 px-4 border-b">Created At</th>
                    <th class="py-2 px-4 border-b">Updated At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($publishedMeetings as $index => $meeting)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $index + 1 }}</td>
                    <td class="py-2 px-4 border-b">{{ $meeting->time }}</td>
                    <td class="py-2 px-4 border-b">
                        <a href="{{ $meeting->link }}" target="_blank" class="text-blue-500">
                            Join Meeting
                        </a>
                    </td>
                    <td class="py-2 px-4 border-b">{{ $meeting->description ?? '-' }}</td>
                    <td class="py-2 px-4 border-b">{{ $meeting->roles ?? '-' }}</td>
                    <td class="py-2 px-4 border-b text-green-600 font-semibold">{{ $meeting->status }}</td>
                    <td class="py-2 px-4 border-b">{{ $meeting->created_at }}</td>
                    <td class="py-2 px-4 border-b">{{ $meeting->updated_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@include($role . '.footer')
