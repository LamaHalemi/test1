@extends('layouts.app')


@section('content')
    <div class="container mb-5 bg-secondary-subtle border border-secondary ">
        <div class="row blog-header py-3 border-bottom border-secondary">
            <div class="col-lg-12">

                <div class="row d-flex align-items-center">
                    <div class="col-md-6">
                        <h2>Blog Posts</h2>
                    </div>
                    <div class="col-md-6 d-flex justify-content-end">


                        <a href="{{route('blogs.create')}}" class="btn btn-primary ">Create New Post</a>
                    </div>
                </div>

            </div>
        </div>


        <!-- Blog Post Grid -->
        <div class="container py-2">
            {{-- منشان رسائل النجاح تطلع بالاخضر --}}
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>

            @endif
            <div class="row g-2">

                @foreach ($blogs as $blog )
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <img src="{{Storage::url($blog->image)}}" class="card-img-top" alt="Post 2">
                        <div class="card-body">
                            <h5 class="card-title">{{$blog->title}}</h5>
                            <p class="card-text">{{Str::limit($blog->content,100)}}</p>
                            <div class="d-flex justify-content-between ">

                                <a href="{{route('blogs.show',$blog->id)}}" class="btn btn-primary btn-sm">view</a>
                                {{-- @if (!Auth::user()->is_admin && $blog->user_id  === Auth::id()  ) --}}
                                @if (Auth::user()->is_admin || $blog->user_id === Auth::id())


                                <a href="{{route('blogs.edit',$blog->id)}}" class="btn  btn-warning btn-sm">edit</a>
                                @if (Auth::user()->is_admin)
                                <form action="{{route('blogs.destroy', $blog->id)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"class='btn btn-danger btn-sm' onclick="return confirm('are you sure')" >Delete</button>
                                </form>
                                @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach




            </div>
        </div>
    </div>
@endsection
