<?php

namespace App\Http\Controllers;

use App\Fee;
use Illuminate\Http\Request;

class FeesController extends Controller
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
        $fees = Fee::when($q, function($query) use ($q) {
                $query->where('payment_period','like',"%$q%")
                      ->orWhere('status','like',"%$q%");
            })
            ->orderBy($sort,$dir)
            ->paginate(10)
            ->appends(['q'=>$q,'sort'=>$sort,'dir'=>$dir]);
        $deleted = Fee::onlyTrashed()->orderBy('deleted_at','desc')->paginate(10);
        return view('fees', compact('fees','deleted','q','sort','dir'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required','integer'],
            'payment_period' => ['required','string','max:100'],
            'amount' => ['required','numeric','min:0'],
            'due_date' => ['nullable','date'],
            'status' => ['required','string','in:paid,unpaid'],
        ]);
        Fee::create($validated);
        return redirect()->route('fees')->with('status','Fee record created successfully');
    }

    public function edit($id)
    {
        $fee = Fee::findOrFail($id);
        return view('fees_edit', compact('fee'));
    }

    public function update(Request $request, $id)
    {
        $fee = Fee::findOrFail($id);
        $validated = $request->validate([
            'student_id' => ['required','integer'],
            'payment_period' => ['required','string','max:100'],
            'amount' => ['required','numeric','min:0'],
            'due_date' => ['nullable','date'],
            'status' => ['required','string','in:paid,unpaid'],
        ]);
        $fee->update($validated);
        return redirect()->route('fees')->with('status','Fee record updated successfully');
    }

    public function confirmDelete($id)
    {
        $fee = Fee::findOrFail($id);
        return view('fees_delete', compact('fee'));
    }

    public function destroy($id)
    {
        $fee = Fee::findOrFail($id);
        $fee->delete();
        return redirect()->route('fees')->with('status','Fee record deleted (soft) successfully');
    }

    public function restore($id)
    {
        $fee = Fee::onlyTrashed()->findOrFail($id);
        $fee->restore();
        return redirect()->route('fees')->with('status','Fee record restored successfully');
    }
}

