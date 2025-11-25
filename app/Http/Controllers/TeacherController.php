<?php

namespace App\Http\Controllers;

use App\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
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
        $teachers = Teacher::when($q, function($query) use ($q) {
                $query->where('name','like',"%$q%");
            })
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->appends(['q'=>$q,'sort'=>$sort,'dir'=>$dir]);
        $deleted = Teacher::onlyTrashed()->orderBy('deleted_at','desc')->paginate(10);
        return view('teacher', compact('teachers','deleted','q','sort','dir'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'subjects_taught' => ['nullable','string','max:255'],
            'contact_details' => ['nullable','string','max:255'],
        ]);
        Teacher::create($validated);
        return redirect()->route('teacher')->with('status','Teacher created successfully');
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teacher_edit', compact('teacher'));
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'subjects_taught' => ['nullable','string','max:255'],
            'contact_details' => ['nullable','string','max:255'],
        ]);
        $teacher->update($validated);
        return redirect()->route('teacher')->with('status','Teacher updated successfully');
    }

    public function confirmDelete($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teacher_delete', compact('teacher'));
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        return redirect()->route('teacher')->with('status','Teacher deleted (soft) successfully');
    }

    public function restore($id)
    {
        $teacher = Teacher::onlyTrashed()->findOrFail($id);
        $teacher->restore();
        return redirect()->route('teacher')->with('status','Teacher restored successfully');
    }
}

