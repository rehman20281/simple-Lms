<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function courses()
    {
        $courses = Course::where('status', 'approved')
                        ->with('instructor:id,name')
                        ->select('id', 'title', 'description', 'instructor_id', 'price')
                        ->get();

        return response()->json($courses);
    }

    public function course($id)
    {
        $course = Course::where('status', 'approved')
                       ->with(['instructor:id,name', 'lessons:id,course_id,title,order'])
                       ->findOrFail($id);

        return response()->json($course);
    }

    public function enroll(Request $request, $courseId)
    {
        $user = $request->user();
        
        if (!$user->isStudent()) {
            return response()->json(['error' => 'Only students can enroll'], 403);
        }

        $course = Course::where('status', 'approved')->findOrFail($courseId);

        $existing = Enrollment::where('course_id', $courseId)
                             ->where('student_id', $user->id)
                             ->first();

        if ($existing) {
            return response()->json(['error' => 'Already enrolled'], 400);
        }

        $enrollment = Enrollment::create([
            'course_id' => $courseId,
            'student_id' => $user->id,
            'progress' => 0,
        ]);

        return response()->json([
            'message' => 'Successfully enrolled',
            'enrollment' => $enrollment
        ]);
    }

    public function myEnrollments(Request $request)
    {
        $user = $request->user();
        
        $enrollments = $user->enrollments()
                           ->with('course:id,title,description,price')
                           ->get();

        return response()->json($enrollments);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}