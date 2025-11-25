@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header">Edit Teacher</div>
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
                    <form method="POST" action="{{ route('teacher.update', ['id' => $teacher->id]) }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Subjects Taught</label>
                            <input type="text" name="subjects_taught" class="form-control" value="{{ old('subjects_taught', $teacher->subjects_taught) }}"/>
                        </div>
                        <div class="form-group mb-3">
                            <label>Contact Details</label>
                            <input type="text" name="contact_details" class="form-control" value="{{ old('contact_details', $teacher->contact_details) }}"/>
                        </div>
                        <button class="btn btn-primary" type="submit">Save</button>
                        <a href="{{ route('teacher') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

