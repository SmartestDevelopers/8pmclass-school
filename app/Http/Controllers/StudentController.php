<?php

namespace App\Http\Controllers;

use App\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $q = trim((string)$request->query('q'));
        $sort = $request->query('sort','id');
        $dir = $request->query('dir','desc');
        $students = Student::when($q, function($query) use ($q) {
                $query->where('student_name','like',"%$q%");
            })
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->appends(['q'=>$q,'sort'=>$sort,'dir'=>$dir]);

        $deleted = Student::onlyTrashed()->orderBy('deleted_at','desc')->paginate(10);
        return view('student', compact('students','deleted','q','sort','dir'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => ['required','string','max:255'],
            'father_name' => ['nullable','string','max:255'],
            'gender' => ['nullable','string','max:50'],
            'contact_info' => ['nullable','string','max:255'],
            'enrollment_date' => ['nullable','date'],
            'class_name' => ['nullable','string','max:255'],
            'section' => ['nullable','string','max:100'],
        ]);
        $stud = Student::create($validated);
        return redirect()->route('student')->with('status','Student created successfully');
    }

    public function edit($id)
    {
        $stud = Student::findOrFail($id);
        return view('student_edit', compact('stud'));
    }

    public function update(Request $request, $id)
    {
        $stud = Student::findOrFail($id);
        $validated = $request->validate([
            'student_name' => ['required','string','max:255'],
            'father_name' => ['nullable','string','max:255'],
            'gender' => ['nullable','string','max:50'],
            'contact_info' => ['nullable','string','max:255'],
            'enrollment_date' => ['nullable','date'],
            'class_name' => ['nullable','string','max:255'],
            'section' => ['nullable','string','max:100'],
        ]);
        $stud->update($validated);
        return redirect()->route('student')->with('status','Student updated successfully');
    }

    public function confirmDelete($id)
    {
        $stud = Student::findOrFail($id);
        return view('student_delete', compact('stud'));
    }

    public function destroy($id)
    {
        $stud = Student::findOrFail($id);
        $stud->delete();
        return redirect()->route('student')->with('status','Student deleted (soft) successfully');
    }

    public function restore($id)
    {
        $stud = Student::onlyTrashed()->findOrFail($id);
        $stud->restore();
        return redirect()->route('student')->with('status','Student restored successfully');
    }
}

