@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Sub-category</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <form action="{{ route('subcategories.update', $subcategory->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="cat_id" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ (old('cat_id', $subcategory->cat_id) == $c->id) ? 'selected' : '' }}>
                                {{ $c->cat_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sub-category Tag</label>
                    <input name="sub_cat_tag" class="form-control" value="{{ old('sub_cat_tag', $subcategory->sub_cat_tag) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sub-category Name</label>
                    <input name="sub_cat_name" class="form-control" value="{{ old('sub_cat_name', $subcategory->sub_cat_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="sub_cat_desc" class="form-control">{{ old('sub_cat_desc', $subcategory->sub_cat_desc) }}</textarea>
                </div>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_home_render" id="is_home_render" {{ old('is_home_render', $subcategory->is_home_render) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_home_render">Render on Home</label>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', $subcategory->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('subcategories.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
