@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header">Edit Fee</div>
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
                    <form method="POST" action="{{ route('fees.update', ['id' => $fee->id]) }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Student ID</label>
                            <input type="number" name="student_id" class="form-control" value="{{ old('student_id', $fee->student_id) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Payment Period</label>
                            <input type="text" name="payment_period" class="form-control" value="{{ old('payment_period', $fee->payment_period) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $fee->amount) }}" required/>
                        </div>
                        <div class="form-group mb-2">
                            <label>Due Date</label>
                            <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $fee->due_date) }}"/>
                        </div>
                        <div class="form-group mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="unpaid" {{ old('status', $fee->status) === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ old('status', $fee->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <button class="btn btn-primary" type="submit">Save</button>
                        <a href="{{ route('fees') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

