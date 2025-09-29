@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add Occasion</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <form action="{{ route('occasions.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Occasion Tag</label>
                    <input name="occasion_tag" class="form-control" value="{{ old('occasion_tag') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Occasion Name</label>
                    <input name="occasion_name" class="form-control" value="{{ old('occasion_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="occasion_description" class="form-control">{{ old('occasion_description') }}</textarea>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <button class="btn btn-success">Save</button>
                <a href="{{ route('occasions.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
