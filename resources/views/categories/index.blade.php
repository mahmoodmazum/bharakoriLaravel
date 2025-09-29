@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Categories</h2>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Add Category</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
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
                @foreach($categories as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>
                    <td>{{ $cat->cat_tag }}</td>
                    <td>{{ $cat->cat_name }}</td>
                    <td>{{ $cat->cat_description }}</td>
                    <td>
                        @if($cat->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <button class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                data-id="{{ $cat->id }}">
                            Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this category?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

        <!-- NOTE: data-action-template holds a template for JS to replace :id -->
        <form id="deleteForm" method="POST" data-action-template="{{ url('categories') }}/:id">
            @csrf
            @method('DELETE')
            <button type="submit" id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
     console.log("Script loaded ✅");

  var deleteModalEl = document.getElementById('deleteModal');
  if (!deleteModalEl) return;

  // Bootstrap 5 modal show event (works without jQuery)
  deleteModalEl.addEventListener('show.bs.modal', function (event) {
    var triggerButton = event.relatedTarget; // the button that opened the modal
    if (!triggerButton) {
      console.warn('Delete modal opened but relatedTarget is null');
      return;
    }

    var id = triggerButton.getAttribute('data-id');
    if (!id) {
      console.warn('Trigger button missing data-id attribute');
      return;
    }

    var form = deleteModalEl.querySelector('#deleteForm');
    if (!form) {
      console.error('Delete form not found in modal');
      return;
    }

    // Use the template from data-action-template (Laravel-friendly)
    var template = form.getAttribute('data-action-template');
    if (template) {
      form.setAttribute('action', template.replace(':id', id));
    } else {
      // Fallback: build URL from base
      form.setAttribute('action', "{{ url('categories') }}/" + id);
    }
  });
});
</script>
@endpush
