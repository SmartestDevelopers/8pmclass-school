@extends('layouts.app')

@section('content')


<div class="container">


<div class="row">
    <div class="col-md-4">

    <h1>Class Form</h1>
    
    <form action="{{ route('class.store') }}" method="POST" class="mt-3">
        @csrf
        <div class="form-group mb-3">
            <label for="class_name" class="form-label">Class Name</label>
            <input type="text" class="form-control" id="class_name" name="class_name" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    </div>

    <div class="col-md-8">

    
    </div>



</div>

</div>

@endsection