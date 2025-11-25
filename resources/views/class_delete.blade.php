@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header">Delete Class</div>
                <div class="card-body">
                    <p>Are you sure you want to delete "{{ $cls->class_name }}"?</p>
                    <form method="POST" action="{{ route('class.performDelete', ['id' => $cls->id]) }}">
                        @csrf
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" value="1" id="cascadeDelete" name="cascade">
                            <label class="form-check-label" for="cascadeDelete">Also soft delete related students</label>
                        </div>
                        <button type="submit" class="btn btn-danger">Delete</button>
                        <a href="{{ route('class') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

