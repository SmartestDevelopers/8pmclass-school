@extends('layouts.app')

@section('content')


<div class="container">


<div class="row">
    @if (session('status'))
        <div class="col-12">
            <div class="alert alert-success" role="status" aria-live="polite">{{ session('status') }}</div>
        </div>
    @endif
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header">Class Form</div>
            <div class="card-body">
                <form action="{{ url('insertclass') }}" method="POST" class="mt-3">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="class_name" class="form-label">Class Name</label>
                        <input type="text" class="form-control" id="class_name" name="class_name" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">Classes Table</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" aria-label="Classes">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Class Name</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($classes as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>{{ $row->class_name }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ url('editclass',$row->id )}}" aria-label="Edit class {{ $row->class_name }}">Edit</a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#confirmDeleteModal" data-class-id="{{ $row->id }}" data-class-name="{{ $row->class_name }}" aria-label="Delete class {{ $row->class_name }}">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    {{ $classes->links() }}
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header">Trash (Soft Deleted)</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" aria-label="Deleted Classes">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Class Name</th>
                                <th scope="col">Deleted At</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($deletedClasses as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>{{ $row->class_name }}</td>
                                <td>{{ $row->deleted_at }}</td>
                                <td>
                                    <form method="POST" action="{{ route('class.restore', ['id' => $row->id]) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" aria-label="Restore class {{ $row->class_name }}">Restore</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No deleted classes</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                    {{ $deletedClasses->links() }}
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteTitle">Confirm Deletion</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p id="deleteMessage">Are you sure you want to delete this class?</p>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="cascadeDelete">
                            <label class="form-check-label" for="cascadeDelete">Also soft delete related students</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="deleteForm" method="POST" action="#" class="d-inline">
                            @csrf
                            <input type="hidden" name="cascade" id="cascadeField" value="0">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var deleteUrlBase = "{{ url('class') }}"; // e.g. http://localhost/class
                $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                    var button = $(event.relatedTarget);
                    var classId = button.data('class-id');
                    var className = button.data('class-name');
                    $('#deleteMessage').text('Are you sure you want to delete "' + className + '"?');
                    var action = deleteUrlBase + '/' + classId + '/delete';
                    $('#deleteForm').attr('action', action);
                });
                $('#cascadeDelete').on('change', function() {
                    $('#cascadeField').val(this.checked ? '1' : '0');
                });
            });
        </script>
    </div>



</div>

</div>

@endsection
