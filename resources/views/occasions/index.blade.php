@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Occasions</h2>
        <a href="{{ route('occasions.create') }}" class="btn btn-primary">Add Occasion</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle" id="occasionTable">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Tag</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($occasions as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->occasion_tag }}</td>
                    <td>{{ $o->occasion_name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($o->occasion_description, 100) }}</td>
                    <td>
                        @if($o->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('occasions.edit', $o->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <button class="btn btn-sm btn-danger occ-delete-btn" data-id="{{ $o->id }}" data-name="{{ $o->occasion_name }}">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="occDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete <strong id="occName"></strong>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmOccDeleteBtn">Delete</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    let deleteId = null;
    $('.occ-delete-btn').click(function() {
        deleteId = $(this).data('id');
        $('#occName').text($(this).data('name'));
        var modal = new bootstrap.Modal(document.getElementById('occDeleteModal'));
        modal.show();
    });

    $('#confirmOccDeleteBtn').click(function() {
        if (!deleteId) return;
        $.ajax({
            url: '{{ url("occasions") }}/' + deleteId,
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: '{{ csrf_token() }}'
            },
            success: function() {
                location.reload();
            },
            error: function() {
                alert('Error deleting occasion');
            }
        });
    });
});
</script>
@endpush
