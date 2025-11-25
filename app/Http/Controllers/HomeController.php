<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\SchoolClass;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     * 
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function contact()
    {
        return view('contact');
    }



    public function class(){
        $classes = SchoolClass::orderBy('id', 'desc')->paginate(10);
        $deletedClasses = SchoolClass::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('class', compact('classes', 'deletedClasses'));
    }


    public function insertclass(Request $request){
        $this->ensureCan('edit');
        $validated = $request->validate([
            'class_name' => ['required','string','max:255']
        ]);

        $cls = new SchoolClass();
        $cls->class_name = strip_tags($validated['class_name']);
        $cls->version = 1;
        $cls->save();

        DB::table('class_versions')->insert([
            'class_id' => $cls->id,
            'version_number' => 1,
            'class_name' => $cls->class_name,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'action' => 'create',
            'model' => 'classes',
            'model_id' => $cls->id,
            'payload' => json_encode(['class_name' => $cls->class_name]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('status','Class created successfully');
    }


    public function deleteclass($id){
        $this->ensureCan('delete');
        $cls = SchoolClass::findOrFail($id);
        return view('class_delete', compact('cls'));
    }

    public function editclass($id){
        $this->ensureCan('edit');
        $cls = SchoolClass::findOrFail($id);
        $versions = DB::table('class_versions')
            ->where('class_id', $id)
            ->orderBy('version_number','desc')
            ->get();
        return view('class_edit', compact('cls','versions'));
    }

    public function updateclass(Request $request, $id){
        $this->ensureCan('edit');
        $cls = SchoolClass::findOrFail($id);
        $validated = $request->validate([
            'class_name' => ['required','string','max:255'],
            'version' => ['required','integer']
        ]);

        // optimistic concurrency control
        if ((int)$validated['version'] !== (int)$cls->version) {
            return redirect()->back()
                ->withErrors(['version' => 'The record has been modified by someone else. Please review changes before saving.'])
                ->with('error', 'Version conflict: please refresh and review changes')
                ->withInput();
        }

        $cls->class_name = strip_tags($validated['class_name']);
        $cls->version = $cls->version + 1;
        $cls->save();

        DB::table('class_versions')->insert([
            'class_id' => $cls->id,
            'version_number' => $cls->version,
            'class_name' => $cls->class_name,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'action' => 'update',
            'model' => 'classes',
            'model_id' => $cls->id,
            'payload' => json_encode(['class_name' => $cls->class_name, 'version' => $cls->version]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('class')->with('status','Class updated successfully');
    }

    public function performDelete(Request $request, $id){
        $this->ensureCan('delete');
        $cascade = (bool)$request->input('cascade', false);
        $cls = SchoolClass::findOrFail($id);
        $cls->delete();

        if ($cascade) {
            DB::table('students')->where('class_name', $cls->class_name)->update(['deleted_at' => now()]);
        }

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'action' => 'delete',
            'model' => 'classes',
            'model_id' => $cls->id,
            'payload' => json_encode(['cascade' => $cascade]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('class')->with('status','Class deleted (soft) successfully');
    }

    public function restoreclass($id){
        $this->ensureCan('delete');
        $cls = SchoolClass::onlyTrashed()->findOrFail($id);
        $cls->restore();

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'action' => 'restore',
            'model' => 'classes',
            'model_id' => $cls->id,
            'payload' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('class')->with('status','Class restored successfully');
    }

    public function revertVersion($id, $version){
        $this->ensureCan('edit');
        $cls = SchoolClass::findOrFail($id);
        $ver = DB::table('class_versions')
            ->where(['class_id' => $id, 'version_number' => $version])
            ->first();

        if (!$ver) {
            return redirect()->back()->withErrors(['version' => 'Version not found']);
        }

        $cls->class_name = $ver->class_name;
        $cls->version = $cls->version + 1;
        $cls->save();

        DB::table('class_versions')->insert([
            'class_id' => $cls->id,
            'version_number' => $cls->version,
            'class_name' => $cls->class_name,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'action' => 'revert',
            'model' => 'classes',
            'model_id' => $cls->id,
            'payload' => json_encode(['reverted_to' => $version]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('editclass', ['id' => $id])->with('status','Reverted to selected version');
    }

    private function ensureCan($action)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }
        // Allow all authenticated users to delete/restore
        if ($action === 'delete') {
            return;
        }
        if ($action === 'edit' && !in_array($user->role, ['admin','editor'])) {
            abort(403, 'Insufficient permissions');
        }
    }

    public function student(){
        return view('student');
    }

    public function insertstudentMethod(Request $request){


        //echo "Line 82";

        $data = $request->all();
        //print_r($data);

         $student_name = $data['student_name'];
         $father_name = $data['father_name'];
         $gender = $data['gender'];
         $class_name = $data['class_name'];

         DB::table('students')->insert([
                'student_name' => $student_name,
                'father_name' => $father_name,
                'gender' => $gender,
                'class_name' => $class_name,
         ]);
         
         return redirect()->back();


    }


    public function teacher(){
        return view('teacher');
    }
    public function subject(){
        return view('subject');
    }

    public function fees(){
        return view('fees');
    }
    public function attendance(){
        return view('attendance');
    }
    

    
}
