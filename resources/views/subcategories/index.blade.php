@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Sub-categories</h2>
        <a href="{{ route('subcategories.create') }}" class="btn btn-primary">Add Sub-category</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle" id="subCategoryTable">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Tag</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Home</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subcategories as $sub)
                <tr>
                    <td>{{ $sub->id }}</td>
                    <td>{{ $sub->category?->cat_name }}</td>
                    <td>{{ $sub->sub_cat_tag }}</td>
                    <td>{{ $sub->sub_cat_name }}</td>
                    <td>{{ Str::limit($sub->sub_cat_desc, 80) }}</td>
                    <td>
                        @if($sub->is_home_render)
                            <span class="badge bg-info">Yes</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </td>
                    <td>
                        @if($sub->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('subcategories.edit', $sub->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <button class="btn btn-sm btn-danger sub-delete-btn" data-id="{{ $sub->id }}" data-name="{{ $sub->sub_cat_name }}">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="subDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete <strong id="subName"></strong>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmSubDeleteBtn">Delete</button>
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
    $('.sub-delete-btn').click(function() {
        deleteId = $(this).data('id');
        $('#subName').text($(this).data('name'));
        var modal = new bootstrap.Modal(document.getElementById('subDeleteModal'));
        modal.show();
    });

    $('#confirmSubDeleteBtn').click(function() {
        if (!deleteId) return;
        $.ajax({
            url: '{{ url("subcategories") }}/' + deleteId,
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: '{{ csrf_token() }}'
            },
            success: function() {
                location.reload();
            },
            error: function() {
                alert('Error deleting sub-category');
            }
        });
    });
});
</script>
@endpush
