<?php

namespace App\Http\Middleware;

use App\Models\Student;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StudentAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.login');
        }

        $student = Student::find(Session::get('student_id'));
        if (!$student) {
            Session::forget('student_id');
            return redirect()->route('student.login');
        }

        return $next($request);
    }
}
