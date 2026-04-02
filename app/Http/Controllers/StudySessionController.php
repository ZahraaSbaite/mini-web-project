<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudySessionController extends Controller
{
    /**
     * POST action: Student submits the booking form
     */
    public function book(Request $request)
    {
        // 1. Validate the incoming data
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'required|exists:users,id',
            'date' => 'required|date|after:today',
        ]);

        // 2. Create the session in the database
        StudySession::create([
            'course_id'  => $request->course_id,
            'teacher_id' => $request->teacher_id,
            'student_id' => Auth::id(), // The currently logged-in student
            'date'       => $request->date,
            'status'     => 'new', // Matches your migration default
        ]);

        return redirect()->back()->with('success', 'Study session requested successfully!');
    }

    /**
     * DELETE action: Student cancels their own request
     */
    public function cancel($id)
    {
        // Ensure the student can only delete THEIR OWN sessions
        $session = StudySession::where('id', $id)
            ->where('student_id', Auth::id())
            ->firstOrFail();

        $session->delete();

        return redirect()->back()->with('success', 'Session cancelled.');
    }
}
