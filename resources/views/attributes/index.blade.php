@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Attributes</h2>
        <a href="{{ route('attributes.create') }}" class="btn btn-primary">Add Attribute</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Sub Category</th>
                <th>Name</th>
                <th>Values</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attributes as $attr)
            <tr>
                <td>{{ $attr->id }}</td>
                <td>{{ $attr->attribute_name }}</td>
                <td>{{ $attr->subCategory->sub_cat_name ?? '-' }}</td>
                <td>
    @php
        $vals = json_decode($attr->values, true) ?? [];
    @endphp
    {{ implode(', ', $vals) }}
</td>
                <td>
                    @if($attr->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('attributes.edit', $attr->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('attributes.destroy', $attr->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete attribute?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
