@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header">Edit Class</div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert" aria-live="polite">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('status'))
                        <div class="alert alert-success" role="status">{{ session('status') }}</div>
                    @endif

                    <form id="editForm" action="{{ route('updateclass', ['id' => $cls->id]) }}" method="POST" novalidate>
                        @csrf
                        <input type="hidden" name="version" value="{{ $cls->version }}">

                        <div class="form-group mb-3">
                            <label for="class_name" class="form-label">Class Name</label>
                            <input type="text" class="form-control" id="class_name" name="class_name" value="{{ old('class_name', $cls->class_name) }}" required maxlength="255">
                        </div>

                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#confirmSaveModal">Save Changes</button>
                        <a href="{{ route('class') }}" class="btn btn-secondary">Cancel</a>
                    </form>

                    <hr>
                    <h5>Versions</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Version</th>
                                    <th>Class Name</th>
                                    <th>Updated</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($versions as $ver)
                                    <tr>
                                        <td>{{ $ver->version_number }}</td>
                                        <td>{{ $ver->class_name }}</td>
                                        <td>{{ $ver->updated_at }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('class.revertVersion', ['id' => $cls->id, 'version' => $ver->version_number]) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-warning btn-sm" aria-label="Revert to version {{ $ver->version_number }}">Revert</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Save Confirmation Modal -->
    <div class="modal fade" id="confirmSaveModal" tabindex="-1" role="dialog" aria-labelledby="confirmSaveTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmSaveTitle">Confirm Save</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to save these changes?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmSaveButton">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('confirmSaveButton').addEventListener('click', function() {
                document.getElementById('editForm').submit();
            });
        });
    </script>
</div>
@endsection

