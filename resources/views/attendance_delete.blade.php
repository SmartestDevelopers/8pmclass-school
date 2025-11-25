@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header">Delete Attendance</div>
                <div class="card-body">
                    <p>Are you sure you want to delete attendance record #{{ $rec->id }}?</p>
                    <form method="POST" action="{{ route('attendance.destroy', ['id' => $rec->id]) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">Delete</button>
                        <a href="{{ route('attendance') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

