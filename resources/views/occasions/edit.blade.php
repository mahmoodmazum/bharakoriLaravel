@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Occasion</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <form action="{{ route('occasions.update', $occasion->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Occasion Tag</label>
                    <input name="occasion_tag" class="form-control" value="{{ old('occasion_tag', $occasion->occasion_tag) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Occasion Name</label>
                    <input name="occasion_name" class="form-control" value="{{ old('occasion_name', $occasion->occasion_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="occasion_description" class="form-control">{{ old('occasion_description', $occasion->occasion_description) }}</textarea>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', $occasion->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('occasions.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
