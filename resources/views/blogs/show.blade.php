@extends('layouts.app')
@section('content')
    <div class="container mb-5 bg-secondary-subtle border border-secondary w-50 ">
        <div class="row blog-header py-3 border-bottom border-secondary">
            <div class="col-lg-12">

                <div class="row d-flex align-items-center ">
                    <div class="col-md-12">
                        <h2>View Blog Posts</h2>
                    </div>
                    <div class="col-md-6 d-flex justify-content-end">
                    </div>
                </div>

            </div>
        </div>


        <!-- Blog Post Grid -->
        <div class="container py-2">
            <div class="row g-2">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <img src="{{Storage::url($blog->image)}}" class="card-img-top" alt="Post 2">
                        <div class="card-body">
                            <h5 class="card-title">{{$blog->title}}</h5>
                            <p class="card-text">{{($blog->content)}}</p>

                        </div>

                    </div>
                </div>





            </div>
        </div>
        <div class="d-flex justify-content-between p-3 ">
            <a href="{{route('blogs.index')}}" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
@endsection
