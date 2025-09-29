<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;



class StudentController extends Controller
{

    public function create()
    {
        return view('student.create');
    }
    public function store(Request $request)
    {
        // Validate form data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:students,email',
            'age' => 'required|integer|min:7',
            'course' => 'required|string|max:255',
        ]);

        // Store student data (you can replace this with actual database logic)
        Student::create(
            [
                'name' => $request->name,
                'email' => $request->email,
                'age' => $request->age,
                'course' => $request->course,
            ]
            );
        // For demonstration, we'll just return a success message
        return redirect()->route('dashboard.show')->with('success', 'Student created successfully!');
    }
    //edit//
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('student.edit', compact('student'));
    }
    public function update(Request $request, $id)
    {
        // Validate form data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:students,email,' . $id,
            'age' => 'required|integer|min:7',
            'course' => 'required|string|max:255',
        ]);

        // Update student data
        $student = Student::findOrFail($id);
        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
            'course' => $request->course,
        ]);

        return redirect()->route('dashboard.show')->with('success', 'Student updated successfully!');
    }
    //delete//
    public function delete($id)
    {
        $student = Student::findOrFail($id);


        $student->delete();

        return redirect()->route('dashboard.show')->with('success', 'Student deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->get('query');
    
        $students = Student::when($query, function($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%")
              ->orWhere('age', 'like', "%{$query}%")
              ->orWhere('course', 'like', "%{$query}%");
        })->limit(10)->get();
    
        if ($request->ajax()) {
            return response()->json($students);
        }
    
        return view('student.index', compact('students'));
    }
    
}
