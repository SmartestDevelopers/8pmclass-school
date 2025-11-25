@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header">Edit Student</div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('student.update', ['id' => $stud->id]) }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Student Name</label>
                            <input class="form-control" type="text" name="student_name" value="{{ old('student_name', $stud->student_name) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Father Name</label>
                            <input class="form-control" type="text" name="father_name" value="{{ old('father_name', $stud->father_name) }}"/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Gender</label>
                            <input class="form-control" type="text" name="gender" value="{{ old('gender', $stud->gender) }}"/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Contact Info</label>
                            <input class="form-control" type="text" name="contact_info" value="{{ old('contact_info', $stud->contact_info) }}"/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Enrollment Date</label>
                            <input class="form-control" type="date" name="enrollment_date" value="{{ old('enrollment_date', $stud->enrollment_date) }}"/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Class Name</label>
                            <input class="form-control" type="text" name="class_name" value="{{ old('class_name', $stud->class_name) }}"/>
                        </div>
                        <div class="form-group mb-3">
                            <label>Section</label>
                            <input class="form-control" type="text" name="section" value="{{ old('section', $stud->section) }}"/>
                        </div>
                        <button class="btn btn-primary" type="submit">Save</button>
                        <a href="{{ route('student') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

