@extends('layouts.app')

@section('title', 'My Sessions')

@section('content')
<header>
    <h1>Booked Sessions</h1>
    <nav>
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('student.dashboard') }}">Book a Session</a></li>
            <li><a href="{{ route('student.sessions') }}">Sessions</a></li>
            <li><a href="{{ route('courses.index') }}">Courses</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:inherit;cursor:pointer;">Logout</button>
                </form>
            </li>
        </ul>
    </nav>
</header>

<main style="padding: 2rem;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('home') }}" class="back-arrow">Back to Home</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 1rem; padding: 1rem; background: #d1fae5; color: #059669; border-radius: 8px;">
            {{ session('success') }}
        </div>
    @endif

    <div id="sessions-container">
        @if($sessions->isEmpty())
            <p>You have no booked sessions.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Teacher</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $session)
                    <tr class="{{ $session->status === 'expired' ? 'status-expired' : '' }}">
                        <td>{{ $session->course->name }}</td>
                        <td>{{ $session->teacher->user->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($session->date)->format('M d, Y - h:i A') }}</td>
                        <td>
                            <span class="status-badge status-{{ $session->status }}">
                                {{ ucfirst($session->status) }}
                            </span>
                        </td>
                        <td>
                            @if($session->status !== 'expired' && $session->status !== 'rejected')
                                <button type="button" 
                                        onclick="openUpdateModal('{{ $session->id }}', '{{ $session->course_id }}', '{{ $session->date }}')">
                                    Update
                                </button>
                            @else
                                <span>—</span>
                            @endif
                            
                            <form method="POST" 
                                  action="{{ route('student.sessions.cancel', $session->id) }}" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="delete-btn"
                                        onclick="return confirm('Are you sure you want to delete this session?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</main>

<!-- Update Modal -->
<div id="update-modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5);">
    <div class="modal-content" style="background-color: #fff; margin: 8% auto; padding: 2rem; width: 90%; max-width: 500px; border-radius: 12px; position: relative; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);">
        <span class="close" onclick="closeUpdateModal()" style="position: absolute; right: 1.2rem; top: 1rem; color: #aaa; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
        <h2>Update Session</h2>
        <form method="POST" id="update-form" class="session-form">
            @csrf
            @method('PUT')
            
            <input type="hidden" id="session-id-update" />
            
            <label for="course_update">Course:</label>
            <select id="course_update" name="course_id" required>
                <option value="">-- Select --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
            <div id="course-info-update" class="course-info" style="margin: 8px 0; font-size: 0.9em; color: #6b7280;"></div>

            <label for="date_update">Date:</label>
            <input type="datetime-local" id="date_update" name="date" required />

            <button type="submit">Save Changes</button>
            <button type="button" onclick="closeUpdateModal()" style="background: #6b7280;">Cancel</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Set minimum date to today for update modal
    const dateUpdateInput = document.getElementById('date_update');
    if (dateUpdateInput) {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        dateUpdateInput.min = now.toISOString().slice(0, 16);
    }

    function openUpdateModal(sessionId, courseId, date) {
        document.getElementById('session-id-update').value = sessionId;
        document.getElementById('course_update').value = courseId;
        document.getElementById('date_update').value = date.replace(' ', 'T').slice(0, 16);
        document.getElementById('update-form').action = '/student/sessions/' + sessionId;
        document.getElementById('update-modal').style.display = 'block';
    }

    function closeUpdateModal() {
        document.getElementById('update-modal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('update-modal')?.addEventListener('click', function(e) {
        if (e.target === this) closeUpdateModal();
    });

    window.openUpdateModal = openUpdateModal;
    window.closeUpdateModal = closeUpdateModal;
</script>
@endpush
@endsection