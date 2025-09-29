@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Category</h4>
        </div>
        <div class="card-body">

            <!-- Success message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Validation errors -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="cat_tag" class="form-label">Category Tag</label>
                    <input type="text" class="form-control" id="cat_tag" name="cat_tag" value="{{ old('cat_tag', $category->cat_tag) }}" required>
                </div>

                <div class="mb-3">
                    <label for="cat_name" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="cat_name" name="cat_name" value="{{ old('cat_name', $category->cat_name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="cat_description" class="form-label">Description</label>
                    <textarea class="form-control" id="cat_description" name="cat_description">{{ old('cat_description', $category->cat_description) }}</textarea>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ $category->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <button type="submit" class="btn btn-primary">Update Category</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
