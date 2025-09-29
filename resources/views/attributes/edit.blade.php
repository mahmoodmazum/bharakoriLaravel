@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Attribute</h4>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('attributes.update', $attribute->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Sub Category</label>
            <select name="sub_category_id" class="form-control" required>
                @foreach($subCategories as $sub)
                    <option value="{{ $sub->id }}" {{ $attribute->sub_category_id == $sub->id ? 'selected' : '' }}>{{ $sub->sub_cat_name }}</option>
                @endforeach
            </select>
        </div>
<div class="mb-3">
    <label for="attribute_name" class="form-label">Attribute Name</label>
    <input type="text" class="form-control" id="attribute_name" name="attribute_name" value="{{$attribute->attribute_name}}" required>
</div>
      <div class="mb-3">
    <label for="values" class="form-label">Values (comma separated)</label>
    <input type="text" class="form-control" id="values" name="values[]" 
        value="{{ isset($attribute) ? implode(',', json_decode($attribute->values, true)) : '' }}" required>
</div>


       

        <div class="form-check form-switch mb-3">
            <input type="checkbox" class="form-check-input" name="is_active" {{ $attribute->is_active ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('attributes.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
