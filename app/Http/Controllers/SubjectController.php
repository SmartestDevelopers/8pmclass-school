<?php

namespace App\Http\Controllers;

use App\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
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
        $subjects = Subject::when($q, function($query) use ($q) {
                $query->where('name','like',"%$q%")
                      ->orWhere('subject_code','like',"%$q%");
            })
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->appends(['q'=>$q,'sort'=>$sort,'dir'=>$dir]);
        $deleted = Subject::onlyTrashed()->orderBy('deleted_at','desc')->paginate(10);
        return view('subject', compact('subjects','deleted','q','sort','dir'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_code' => ['required','string','max:50','unique:subjects,subject_code'],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'credit_hours' => ['required','integer','min:0','max:12'],
        ]);
        Subject::create($validated);
        return redirect()->route('subject')->with('status','Subject created successfully');
    }

    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        return view('subject_edit', compact('subject'));
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);
        $validated = $request->validate([
            'subject_code' => ['required','string','max:50','unique:subjects,subject_code,'.$subject->id],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'credit_hours' => ['required','integer','min:0','max:12'],
        ]);
        $subject->update($validated);
        return redirect()->route('subject')->with('status','Subject updated successfully');
    }

    public function confirmDelete($id)
    {
        $subject = Subject::findOrFail($id);
        return view('subject_delete', compact('subject'));
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        // prerequisite check placeholder (e.g., ensure no classes depend on this subject)
        $subject->delete();
        return redirect()->route('subject')->with('status','Subject deleted (soft) successfully');
    }

    public function restore($id)
    {
        $subject = Subject::onlyTrashed()->findOrFail($id);
        $subject->restore();
        return redirect()->route('subject')->with('status','Subject restored successfully');
    }
}

