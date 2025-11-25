@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">Teacher Form</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('teacher.store') }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Subjects Taught</label>
                            <input type="text" name="subjects_taught" class="form-control"/>
                        </div>
                        <div class="form-group mb-3">
                            <label>Contact Details</label>
                            <input type="text" name="contact_details" class="form-control"/>
                        </div>
                        <button class="btn btn-primary" type="submit">Add Teacher</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">Teachers</div>
                <div class="card-body">
                    <form class="form-inline mb-3" method="GET" action="{{ route('teacher') }}">
                        <input type="text" class="form-control mr-2" name="q" value="{{ $q ?? '' }}" placeholder="Search by name"/>
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Subjects</th>
                                    <th>Contact</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teachers as $t)
                                <tr>
                                    <td>{{ $t->id }}</td>
                                    <td>{{ $t->name }}</td>
                                    <td>{{ $t->subjects_taught }}</td>
                                    <td>{{ $t->contact_details }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.edit',['id'=>$t->id]) }}">Edit</a>
                                        <a class="btn btn-sm btn-outline-danger" href="{{ route('teacher.delete',['id'=>$t->id]) }}">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $teachers->links() }}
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
                                    <th>Name</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deleted as $t)
                                <tr>
                                    <td>{{ $t->id }}</ }}</td>
                                    <td>{{ $t->name }}</td>
                                    <td>{{ $t->deleted_at }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('teacher.restore',['id'=>$t->id]) }}" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success" type="submit">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">No deleted teachers</td></tr>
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

