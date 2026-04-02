<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudySession;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * Show student dashboard (book session page)
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Get all teachers
        $teachers = Teacher::with('user')->get();

        // Get all courses
        $courses = Course::with('teacher.user')->get();

        return view('student.dashboard', compact('user', 'teachers', 'courses'));
    }

    /**
     * Show student's booked sessions
     */
    public function mySessions()
    {
        $user = Auth::user();
        $student = Student::where('id', $user->id)->first();

        if (!$student) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Student profile not found.');
        }

        // Get all sessions for this student
        $sessions = StudySession::with(['teacher.user', 'course'])
            ->where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get();

        // Get all courses for the update modal
        $courses = Course::all();

        return view('student.sessions', compact('user', 'sessions', 'courses'));
    }

    /**
     * Book a new session
     */
    public function bookSession(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'teacher_id' => 'required|exists:teachers,id',
            'course_id' => 'required|exists:courses,id',
            'date' => 'required|date|after:now',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $student = Student::where('id', $user->id)->first();

        if (!$student) {
            return redirect()->back()->with('error', 'Student profile not found.');
        }

        // Check for duplicate booking
        $existingSession = StudySession::where('student_id', $student->id)
            ->where('course_id', $request->course_id)
            ->where('teacher_id', $request->teacher_id)
            ->where('date', $request->date)
            ->where('status', '!=', 'cancelled')
            ->first();

        if ($existingSession) {
            return redirect()->back()
                ->with('error', 'You already have a session booked for this course at this time.');
        }

        StudySession::create([
            'course_id' => $request->course_id,
            'teacher_id' => $request->teacher_id,
            'student_id' => $student->id,
            'date' => $request->date,
            'status' => 'pending',
        ]);

        return redirect()->route('student.sessions')
            ->with('success', 'Session booked successfully! Waiting for teacher approval.');
    }

    /**
     * Update an existing session
     */
    public function updateSession(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'date' => 'required|date|after:now',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $student = Student::where('id', $user->id)->first();

        $session = StudySession::where('id', $id)
            ->where('student_id', $student->id)
            ->whereIn('status', ['pending', 'accepted'])
            ->first();

        if (!$session) {
            return redirect()->back()
                ->with('error', 'Session not found or cannot be updated.');
        }

        $session->update([
            'course_id' => $request->course_id,
            'date' => $request->date,
            'status' => 'pending', // Reset to pending after update
        ]);

        return redirect()->route('student.sessions')
            ->with('success', 'Session updated successfully!');
    }

    /**
     * Cancel a session
     */
    public function cancelSession($id)
    {
        $user = Auth::user();
        $student = Student::where('id', $user->id)->first();

        $session = StudySession::where('id', $id)
            ->where('student_id', $student->id)
            ->first();

        if (!$session) {
            return redirect()->back()
                ->with('error', 'Session not found.');
        }

        $session->delete();

        return redirect()->route('student.sessions')
            ->with('success', 'Session cancelled successfully.');
    }
}
