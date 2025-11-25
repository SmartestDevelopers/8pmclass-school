@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">Fee Form</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('fees.store') }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Student ID</label>
                            <input type="number" name="student_id" class="form-control" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Payment Period</label>
                            <input type="text" name="payment_period" class="form-control" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Due Date</label>
                            <input type="date" name="due_date" class="form-control"/>
                        </div>
                        <div class="form-group mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="unpaid">Unpaid</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                        <button class="btn btn-primary" type="submit">Add Fee</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">Fees</div>
                <div class="card-body">
                    <form class="form-inline mb-3" method="GET" action="{{ route('fees') }}">
                        <input type="text" class="form-control mr-2" name="q" value="{{ $q ?? '' }}" placeholder="Search by period or status"/>
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Student ID</th>
                                    <th>Period</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fees as $f)
                                <tr>
                                    <td>{{ $f->id }}</td>
                                    <td>{{ $f->student_id }}</td>
                                    <td>{{ $f->payment_period }}</td>
                                    <td>{{ $f->amount }}</td>
                                    <td>{{ $f->status }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('fees.edit',['id'=>$f->id]) }}">Edit</a>
                                        <a class="btn btn-sm btn-outline-danger" href="{{ route('fees.delete',['id'=>$f->id]) }}">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $fees->links() }}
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
                                    <th>Period</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deleted as $f)
                                <tr>
                                    <td>{{ $f->id }}</td>
                                    <td>{{ $f->payment_period }}</td>
                                    <td>{{ $f->deleted_at }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('fees.restore',['id'=>$f->id]) }}" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success" type="submit">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">No deleted fees</td></tr>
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
