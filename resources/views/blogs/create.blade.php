@extends('layouts.app')

@section('content')
    <div class="container mt-5 card p-3">
        <h2>Create New Blog Post</h2>
        <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" @error('title') is-invalid @enderror id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>

                @enderror
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" @error('content') is-invalid @enderror id="content" name="content" rows="5" required>{{ old('content')}}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" @error('image') is-invalid @enderror id="image" name="image" >
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Create Post</button>
                <a href="{{route('blogs.index')}}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection