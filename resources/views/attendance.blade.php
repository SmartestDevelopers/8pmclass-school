@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">Attendance Form</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('attendance.store') }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Student ID</label>
                            <input type="number" name="student_id" class="form-control" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label>Reason</label>
                            <input type="text" name="reason" class="form-control"/>
                        </div>
                        <button class="btn btn-primary" type="submit">Record Attendance</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">Attendance</div>
                <div class="card-body">
                    <form class="form-inline mb-3" method="GET" action="{{ route('attendance') }}">
                        <input type="text" class="form-control mr-2" name="q" value="{{ $q ?? '' }}" placeholder="Search by status or reason"/>
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Student ID</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Reason</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($records as $r)
                                <tr>
                                    <td>{{ $r->id }}</td>
                                    <td>{{ $r->student_id }}</td>
                                    <td>{{ $r->date }}</td>
                                    <td>{{ $r->status }}</td>
                                    <td>{{ $r->reason }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('attendance.edit',['id'=>$r->id]) }}">Edit</a>
                                        <a class="btn btn-sm btn-outline-danger" href="{{ route('attendance.delete',['id'=>$r->id]) }}">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $records->links() }}
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mt-3">
                <div class="card-header">Trash</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deleted as $r)
                                <tr>
                                    <td>{{ $r->id }}</td>
                                    <td>{{ $r->date }}</td>
                                    <td>{{ $r->deleted_at }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('attendance.restore',['id'=>$r->id]) }}" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success" type="submit">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">No deleted records</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $deleted->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

