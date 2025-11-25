@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">Subject Form</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('subject.store') }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Subject Code</label>
                            <input type="text" name="subject_code" class="form-control" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label>Credit Hours</label>
                            <input type="number" name="credit_hours" class="form-control" min="0" max="12" required/>
                        </div>
                        <button class="btn btn-primary" type="submit">Add Subject</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">Subjects</div>
                <div class="card-body">
                    <form class="form-inline mb-3" method="GET" action="{{ route('subject') }}">
                        <input type="text" class="form-control mr-2" name="q" value="{{ $q ?? '' }}" placeholder="Search by name/code"/>
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Credit</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subjects as $s)
                                <tr>
                                    <td>{{ $s->subject_code }}</td>
                                    <td>{{ $s->name }}</td>
                                    <td>{{ $s->credit_hours }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('subject.edit',['id'=>$s->id]) }}">Edit</a>
                                        <a class="btn btn-sm btn-outline-danger" href="{{ route('subject.delete',['id'=>$s->id]) }}">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $subjects->links() }}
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
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deleted as $s)
                                <tr>
                                    <td>{{ $s->subject_code }}</td>
                                    <td>{{ $s->name }}</td>
                                    <td>{{ $s->deleted_at }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('subject.restore',['id'=>$s->id]) }}" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success" type="submit">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">No deleted subjects</td></tr>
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
