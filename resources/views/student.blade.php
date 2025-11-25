@extends('layouts.app')

@section('content')


<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">Student Form</div>
                <div class="card-body">
                    <form action="{{ route('student.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Student Name</label>
                            <input class="form-control" type="text" name="student_name" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Father Name</label>
                            <input class="form-control" type="text" name="father_name"/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Gender</label>
                            <input class="form-control" type="text" name="gender"/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Contact Info</label>
                            <input class="form-control" type="text" name="contact_info"/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Enrollment Date</label>
                            <input class="form-control" type="date" name="enrollment_date"/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Class Name</label>
                            <input class="form-control" type="text" name="class_name"/>
                        </div>
                        <div class="form-group mb-3">
                            <label>Section</label>
                            <input class="form-control" type="text" name="section"/>
                        </div>

                        <input class="btn btn-primary" type="submit" value="Insert Student"/>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">Students</div>
                <div class="card-body">
                    <form class="form-inline mb-3" method="GET" action="{{ route('student') }}" aria-label="Search students">
                        <input type="text" class="form-control mr-2" name="q" value="{{ $q ?? '' }}" placeholder="Search by name" aria-label="Search"/>
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" aria-label="Students">
                            <thead>
                                <tr>
                                    <th><a href="?sort=id&dir={{ $dir==='asc'?'desc':'asc' }}">ID</a></th>
                                    <th><a href="?sort=student_name&dir={{ $dir==='asc'?'desc':'asc' }}">Student Name</a></th>
                                    <th>Father Name</th>
                                    <th>Gender</th>
                                    <th>Class</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>
                                    <td>{{ $row->student_name }}</td>
                                    <td>{{ $row->father_name }}</td>
                                    <td>{{ $row->gender }}</td>
                                    <td>{{ $row->class_name }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('student.edit', ['id'=>$row->id]) }}">Edit</a>
                                        <a class="btn btn-sm btn-outline-danger" href="{{ route('student.delete', ['id'=>$row->id]) }}">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $students->links() }}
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
                                    <th>Student Name</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deleted as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>
                                    <td>{{ $row->student_name }}</td>
                                    <td>{{ $row->deleted_at }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('student.restore', ['id'=>$row->id]) }}" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success" type="submit">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">No deleted students</td></tr>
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
