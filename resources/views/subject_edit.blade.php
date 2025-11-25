@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header">Edit Subject</div>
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
                    <form method="POST" action="{{ route('subject.update', ['id' => $subject->id]) }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Subject Code</label>
                            <input type="text" name="subject_code" class="form-control" value="{{ old('subject_code', $subject->subject_code) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $subject->name) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Description</label>
                            <textarea name="description" class="form-control">{{ old('description', $subject->description) }}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label>Credit Hours</label>
                            <input type="number" name="credit_hours" class="form-control" min="0" max="12" value="{{ old('credit_hours', $subject->credit_hours) }}" required/>
                        </div>
                        <button class="btn btn-primary" type="submit">Save</button>
                        <a href="{{ route('subject') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

