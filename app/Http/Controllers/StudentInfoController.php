<?php

namespace App\Http\Controllers;

use App\Models\StudentInfo;
use Illuminate\Http\Request;

class StudentInfoController extends Controller
{
    public function index()
    {
        $students = StudentInfo::latest()->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'coures' => 'required',
            'age' => 'required|integer',
            'photo' => 'required|image|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        StudentInfo::create($data);
        return redirect()->route('students.index')->with('success', 'Student created successfully');
    }

    public function show(StudentInfo $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(StudentInfo $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, StudentInfo $student)
    {
        $request->validate([
            'full_name' => 'required',
            'coures' => 'required',
            'age' => 'required|integer',
            'photo' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $student->update($data);
        return redirect()->route('students.index')->with('success', 'Student updated successfully');
    }

    public function destroy(StudentInfo $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully');
    }
}
