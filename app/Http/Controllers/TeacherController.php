<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudySession;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TeacherController extends Controller
{
    /**
     * Show teacher dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();

        return view('teacher.dashboard', compact('user'));
    }

    /**
     * Show pending sessions for the teacher
     */
    public function pendingSessions()
    {
        $user = Auth::user();
        $teacher = Teacher::where('id', $user->id)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        $pendingSessions = StudySession::with(['student.user', 'course'])
            ->where('teacher_id', $teacher->id)
            ->where('status', 'pending')
            ->orderBy('date', 'asc')
            ->get();

        return view('teacher.sessions', compact('user', 'pendingSessions'));
    }

    /**
     * Accept a session
     */
    public function acceptSession($id)
    {
        $user = Auth::user();
        $teacher = Teacher::where('id', $user->id)->first();

        $session = StudySession::where('id', $id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'pending')
            ->first();

        if (!$session) {
            return redirect()->back()->with('error', 'Session not found or already processed.');
        }

        $session->status = 'accepted';
        $session->save();

        return redirect()->back()->with('success', 'Session accepted successfully!');
    }

    /**
     * Reject a session
     */
    public function rejectSession($id)
    {
        $user = Auth::user();
        $teacher = Teacher::where('id', $user->id)->first();

        $session = StudySession::where('id', $id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'pending')
            ->first();

        if (!$session) {
            return redirect()->back()->with('error', 'Session not found or already processed.');
        }

        $session->status = 'rejected';
        $session->save();

        return redirect()->back()->with('success', 'Session rejected.');
    }

    /**
     * Show manage courses page
     */
    public function manageCourses()
    {
        $user = Auth::user();
        $teacher = Teacher::where('id', $user->id)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        $courses = Course::where('teacher_id', $teacher->id)->get();

        return view('teacher.manage-courses', compact('user', 'courses'));
    }

    /**
     * Store a new course
     */
    public function storeCourse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'category' => 'required|in:major,remedial,english,arabic',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $teacher = Teacher::where('id', $user->id)->first();

        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher profile not found.');
        }

        Course::create([
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'teacher_id' => $teacher->id,
        ]);

        return redirect()->route('teacher.courses.manage')
            ->with('success', 'Course created successfully!');
    }

    /**
     * Update an existing course
     */
    public function updateCourse(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'category' => 'required|in:major,remedial,english,arabic',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $teacher = Teacher::where('id', $user->id)->first();

        $course = Course::where('id', $id)
            ->where('teacher_id', $teacher->id)
            ->first();

        if (!$course) {
            return redirect()->back()->with('error', 'Course not found.');
        }

        $course->update([
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
        ]);

        return redirect()->route('teacher.courses.manage')
            ->with('success', 'Course updated successfully!');
    }

    /**
     * Delete a course
     */
    public function destroyCourse($id)
    {
        $user = Auth::user();
        $teacher = Teacher::where('id', $user->id)->first();

        $course = Course::where('id', $id)
            ->where('teacher_id', $teacher->id)
            ->first();

        if (!$course) {
            return redirect()->back()->with('error', 'Course not found.');
        }

        $sessionsCount = StudySession::where('course_id', $course->id)->count();

        if ($sessionsCount > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete course. There are existing sessions using this course.');
        }

        $course->delete();

        return redirect()->route('teacher.courses.manage')
            ->with('success', 'Course deleted successfully!');
    }
}
