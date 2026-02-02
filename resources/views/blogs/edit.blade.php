@extends('layouts.app')
@section('content')
    <div class="container mt-5 card p-3">
        <h2>Update New Blog Post</h2>
        <form action="{{ route('blogs.update',$blog->id ) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" @error('title') is-invalid @enderror id="title" name="title"
                 value="{{ old('title',$blog->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>

                @enderror
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" @error('content') is-invalid @enderror id="content" name="content" rows="5" required>
                    {{ old('content',$blog->content)}}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                @if ($blog->image)
                    <div class="mb-2">
                        <img src="{{Storage::url($blog->image)}}" alt="Current Image" style="max-width: 200px; height: auto;">
                    </div>
                @endif
                <input type="file" class="form-control" @error('image') is-invalid @enderror id="image" name="image" >
                <small class="form-text  text-muted">leave empty to keep the current image</small>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Update Post</button>
                <a href="{{route('blogs.index')}}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection