@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header">Edit Attendance</div>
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
                    <form method="POST" action="{{ route('attendance.update', ['id' => $rec->id]) }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Student ID</label>
                            <input type="number" name="student_id" class="form-control" value="{{ old('student_id', $rec->student_id) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', $rec->date) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="present" {{ old('status', $rec->status) === 'present' ? 'selected' : '' }}>Present</option>
                                <option value="absent" {{ old('status', $rec->status) === 'absent' ? 'selected' : '' }}>Absent</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label>Reason</label>
                            <input type="text" name="reason" class="form-control" value="{{ old('reason', $rec->reason) }}"/>
                        </div>
                        <button class="btn btn-primary" type="submit">Save</button>
                        <a href="{{ route('attendance') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

