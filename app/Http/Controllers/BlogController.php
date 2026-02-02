<?php

namespace App\Http\Controllers;

use id;
use App\Models\Blog;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use function Symfony\Component\String\b;
use Illuminate\Support\Facades\Auth;


class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // $this->middleware('auth')->except(['index', 'show']);
        $this->middleware('admin')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // if(Auth::user()->is_admin){
        //     $blogs = Blog::all();
        // }else{
        //     $blogs = Blog::where('user_id', Auth::id())->get();
        // }
        // return view('blogs.index', compact('blogs'));
        $blogs = Blog::all();
        return view('blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blogs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required','string','max:255',
            'content' => 'required','string',
            'image' => 'nullable','image','max:255','mimes:jpg,jpeg,png,webp',
        ]);
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
             //store in 'public' disk && 'blogs' folder . رح يجي ركوست في فايل الاسم الي الو امج
        }else{
            $imagePath = null;
        }
        Blog::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $blog = Blog::findOrFail($id);
        return view('blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blog = Blog::findOrFail($id);
        if(!Auth ::user()->is_admin && $blog->user_id !== Auth::id()){
            return redirect()->route('blogs.index')->with('error', 'You are not authorized to edit this blog.');
        }
        return view('blogs.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);
         if(!Auth ::user()->is_admin && $blog->user_id !== Auth::id()){
            return redirect()->route('blogs.index')->with('error', 'You are not authorized to edit this blog.');
        }
        $request->validate([
            'title' => 'required','string','max:255',
            'content' => 'required','string',
            'image' => 'nullable','image','max:255','mimes:jpg,jpeg,png,webp',
        ]);
        $blog = Blog::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($blog->image && Storage::disk(name:'public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $blog->image = $request->file('miage')->store('blogs', 'public');
    }
        $blog->title = $request->title;
        $blog->content = $request->content;
        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);
          if(!Auth ::user()->is_admin && $blog->user_id !== Auth::id()){
            return redirect()->route('blogs.index')->with('error', 'You are not authorized to edit this blog.');
        }
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }
        $blog->delete();
        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    }
}