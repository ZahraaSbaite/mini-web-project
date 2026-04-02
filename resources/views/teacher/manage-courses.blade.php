@extends('layouts.app')

@section('title', 'Manage Courses')

@section('content')
    <header>
        <h1>Manage Courses</h1>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">HOME</a></li>
                <li><a href="{{ route('teacher.dashboard') }}">DASHBOARD</a></li>
                <li><a href="{{ route('teacher.sessions') }}">PENDING SESSIONS</a></li>
                <li><a href="{{ route('courses.index') }}">COURSES</a></li>
                <li><a href="{{ route('teacher.courses.manage') }}">MANAGE COURSES</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit"
                            style="background:none;border:none;color:inherit;cursor:pointer;text-transform:uppercase;">Logout</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        <div style="padding: 0 2rem; margin-bottom: 1.5rem;">
            <a href="{{ route('teacher.dashboard') }}" class="back-arrow">← Back to Dashboard</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success"
                style="margin: 1rem 2rem; padding: 1rem; background: #d1fae5; color: #059669; border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error"
                style="margin: 1rem 2rem; padding: 1rem; background: #fee2e2; color: #dc2626; border-radius: 8px;">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error"
                style="margin: 1rem 2rem; padding: 1rem; background: #fee2e2; color: #dc2626; border-radius: 8px;">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section id="add-course" style="padding: 2rem;">
            <h2>Add New Course</h2>
            <form method="POST" action="{{ route('teacher.courses.store') }}" class="auth-form">
                @csrf

                <label for="courseName">Course Name:</label>
                <input type="text" id="courseName" name="name" value="{{ old('name') }}" required />

                <label for="courseDescription">Description:</label>
                <textarea id="courseDescription" name="description" rows="3" required>{{ old('description') }}</textarea>

                <label for="courseCategory">Category:</label>
                <select id="courseCategory" name="category" required>
                    <option value="">-- Select Category --</option>
                    <option value="major" {{ old('category') === 'major' ? 'selected' : '' }}>Major Courses</option>
                    <option value="remedial" {{ old('category') === 'remedial' ? 'selected' : '' }}>Remedial Courses
                    </option>
                    <option value="english" {{ old('category') === 'english' ? 'selected' : '' }}>English</option>
                    <option value="arabic" {{ old('category') === 'arabic' ? 'selected' : '' }}>Arabic</option>
                </select>

                <button type="submit">Add Course</button>
            </form>
        </section>

        <section id="courses-list-admin" style="padding: 2rem;">
            <h2>Existing Courses</h2>
            <div id="coursesTable">
                @if ($courses->isEmpty())
                    <p>No courses available. Add your first course above!</p>
                @else
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f3f4f6;">
                                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Course Name
                                </th>
                                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Description
                                </th>
                                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Category</th>
                                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($courses as $course)
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 1rem;">{{ $course->name }}</td>
                                    <td style="padding: 1rem;">{{ Str::limit($course->description, 50) }}</td>
                                    <td style="padding: 1rem;">
                                        @switch($course->category)
                                            @case('major')
                                                Major Courses
                                            @break

                                            @case('remedial')
                                                Remedial Courses
                                            @break

                                            @case('english')
                                                English
                                            @break

                                            @case('arabic')
                                                Arabic
                                            @break

                                            @default
                                                {{ ucfirst($course->category) }}
                                        @endswitch
                                    </td>
                                    <td style="padding: 1rem;">
                                        <button type="button"
                                            onclick="openEditModal(
                                            {{ $course->id }},
                                            '{{ addslashes($course->name) }}',
                                            '{{ addslashes($course->description) }}',
                                            '{{ $course->category }}'
                                        )"
                                            style="background: #2563eb; color: white; padding: 0.5rem 1rem; border: none; border-radius: 6px; cursor: pointer; margin-right: 0.5rem;">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('teacher.courses.destroy', $course->id) }}"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Are you sure you want to delete this course?')"
                                                style="background: #dc2626; color: white; padding: 0.5rem 1rem; border: none; border-radius: 6px; cursor: pointer;">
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
        </section>
    </main>

    <!-- Edit Modal -->
    <div id="edit-modal"
        style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5);">
        <div class="modal-content"
            style="background-color: #fff; margin: 5% auto; padding: 2rem; width: 90%; max-width: 600px; border-radius: 12px; position: relative; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);">
            <span class="close" onclick="closeEditModal()"
                style="position: absolute; right: 1.2rem; top: 1rem; color: #aaa; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            <h2>Edit Course</h2>
            <form method="POST" id="edit-course-form" class="session-form">
                @csrf
                @method('PUT')

                <input type="hidden" id="edit-course-id" />

                <label for="edit-course-name">Course Name:</label>
                <input type="text" id="edit-course-name" name="name" required />

                <label for="edit-course-description">Description:</label>
                <textarea id="edit-course-description" name="description" rows="3" required></textarea>

                <label for="edit-course-category">Category:</label>
                <select id="edit-course-category" name="category" required>
                    <option value="major">Major Courses</option>
                    <option value="remedial">Remedial Courses</option>
                    <option value="english">English</option>
                    <option value="arabic">Arabic</option>
                </select>

                <button type="submit">Update Course</button>
                <button type="button" onclick="closeEditModal()">Cancel</button>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function openEditModal(courseId, courseName, courseDescription, courseCategory) {
                document.getElementById('edit-course-id').value = courseId;
                document.getElementById('edit-course-name').value = courseName;
                document.getElementById('edit-course-description').value = courseDescription;
                document.getElementById('edit-course-category').value = courseCategory;
                document.getElementById('edit-course-form').action = '/teacher/courses/' + courseId;
                document.getElementById('edit-modal').style.display = 'block';
            }

            function closeEditModal() {
                document.getElementById('edit-modal').style.display = 'none';
            }

            // Close modal when clicking outside
            document.getElementById('edit-modal')?.addEventListener('click', function(e) {
                if (e.target === this) closeEditModal();
            });

            window.openEditModal = openEditModal;
            window.closeEditModal = closeEditModal;
        </script>
    @endpush
@endsection
