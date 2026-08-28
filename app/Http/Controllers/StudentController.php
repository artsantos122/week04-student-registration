<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function create()
    {
        return view('students.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|unique:students',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students',
            'mobile' => 'required|digits_between:10,15',
            'gender' => 'required',
            'birthdate' => 'required|date',
            'program' => 'required|string',
            'year_level' => 'required|string',
            'address' => 'required|string',
            'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profiles', 'public');
            $validated['profile_photo'] = $path;
        }

        $student = Student::create($validated);

        return view('students.show', compact('student'))->with('success', 'Student Registered Successfully!');
    }
}