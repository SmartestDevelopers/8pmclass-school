<?php

namespace App\Http\Controllers;

use App\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $q = trim((string)$request->query('q'));
        $sort = $request->query('sort','date');
        $dir = $request->query('dir','desc');
        $records = Attendance::when($q, function($query) use ($q) {
                $query->where('status','like',"%$q%")
                      ->orWhere('reason','like',"%$q%");
            })
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->appends(['q'=>$q,'sort'=>$sort,'dir'=>$dir]);
        $deleted = Attendance::onlyTrashed()->orderBy('deleted_at','desc')->paginate(10);
        return view('attendance', compact('records','deleted','q','sort','dir'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required','integer'],
            'date' => ['required','date'],
            'status' => ['required','string','in:present,absent'],
            'reason' => ['nullable','string','max:255'],
        ]);
        Attendance::create($validated);
        return redirect()->route('attendance')->with('status','Attendance recorded successfully');
    }

    public function edit($id)
    {
        $rec = Attendance::findOrFail($id);
        return view('attendance_edit', compact('rec'));
    }

    public function update(Request $request, $id)
    {
        $rec = Attendance::findOrFail($id);
        $validated = $request->validate([
            'student_id' => ['required','integer'],
            'date' => ['required','date'],
            'status' => ['required','string','in:present,absent'],
            'reason' => ['nullable','string','max:255'],
        ]);
        $rec->update($validated);
        return redirect()->route('attendance')->with('status','Attendance updated successfully');
    }

    public function confirmDelete($id)
    {
        $rec = Attendance::findOrFail($id);
        return view('attendance_delete', compact('rec'));
    }

    public function destroy($id)
    {
        $rec = Attendance::findOrFail($id);
        $rec->delete();
        return redirect()->route('attendance')->with('status','Attendance deleted (soft) successfully');
    }

    public function restore($id)
    {
        $rec = Attendance::onlyTrashed()->findOrFail($id);
        $rec->restore();
        return redirect()->route('attendance')->with('status','Attendance restored successfully');
    }
}

