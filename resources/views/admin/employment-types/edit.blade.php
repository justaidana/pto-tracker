@extends('layouts.app')

@section('title', 'Edit Employment Type')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit Employment Type</h1>
    </div>

    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ route('admin.employment-types.update', $employmentType) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $employmentType->name) }}" required>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-textarea">{{ old('description', $employmentType->description) }}</textarea>
                @error('description')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $employmentType->is_active) ? 'checked' : '' }}>
                    Active
                </label>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.employment-types.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
