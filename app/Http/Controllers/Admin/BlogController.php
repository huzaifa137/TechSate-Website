<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        // Get all blogs for admin (including drafts)
        $blogs = Blog::with('author')
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);
        
        $stats = [
            'total' => Blog::count(),
            'published' => Blog::where('status', 'Published')->count(),
            'draft' => Blog::where('status', 'Draft')->count(),
        ];
        
        return view('admin.blogs.index', compact('blogs', 'stats'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string',
            'status' => 'required|in:Draft,Published',
        ]);

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->title) . '-' . uniqid();
        $blog->excerpt = $request->excerpt ?? substr($request->content, 0, 150);
        $blog->content = $request->content;
        $blog->category = $request->category;
        $blog->status = $request->status;
        $blog->author_id = Auth::id();
        $blog->published_at = $request->status == 'Published' ? now() : null;
        $blog->save();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post created successfully!');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string',
            'status' => 'required|in:Draft,Published',
        ]);

        $blog->title = $request->title;
        $blog->excerpt = $request->excerpt ?? substr($request->content, 0, 150);
        $blog->content = $request->content;
        $blog->category = $request->category;
        $blog->status = $request->status;
        if ($request->status == 'Published' && $blog->status != 'Published') {
            $blog->published_at = now();
        }
        $blog->save();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post updated successfully!');
    }

    public function publish($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->status = 'Published';
        $blog->published_at = now();
        $blog->save();
        
        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post published successfully!');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();
        
        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post deleted successfully!');
    }
}