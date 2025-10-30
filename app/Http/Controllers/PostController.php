<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller{




    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }


    public function create()
    {
        return view('posts.create');
    }

 public function store(Request $request)
{
    $validated = $request->validate([
        'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        'title' => ['required', 'string'],
        'body' => ['required', 'string'],
        'published' => ['nullable', 'boolean'],
    ]);

    // 🧩 Generate slug
    $slug = $this->makeUniqueSlug(Str::slug($validated['title']));

    // 🖼️ Store uploaded image
    $imagePath = $request->file('image')->store('posts/images', 'public');

    // 📝 Create post
    $post = Post::create([
        'image' => $imagePath,
        'title' => $validated['title'],
        'slug' => $slug,
        'body' => $validated['body'],
        'user_id' => $request->user()->id,
        'published_at' => $request->boolean('published') ? now() : null,
    ]);

    return redirect()->route('posts.index')->with('status', 'Post created.');
}


    // public function show(Post $post)
    // {
    //     return view('posts.show', compact('post'));
    // }

    public function edit(Post $post)
    {
        $this->authorizeOwner($post);
        return view('posts.edit', compact('post'));
    }

public function update(Request $request, Post $post)
{
    $this->authorizeOwner($post);

    $validated = $request->validate([
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        'title' => ['required', 'string', 'max:255'],
        'body' => ['required', 'string'],
        'published' => ['nullable', 'boolean'],
    ]);

    if ($validated['title'] !== $post->title) {
        $post->slug = $this->makeUniqueSlug(Str::slug($validated['title']), $post->id);
    }

    // 🖼️ Handle new image upload if exists
    if ($request->hasFile('image')) {
        // Delete old image if stored
        if ($post->image && \Storage::disk('public')->exists($post->image)) {
            \Storage::disk('public')->delete($post->image);
        }

        $post->image = $request->file('image')->store('posts/images', 'public');
    }

    $post->title = $validated['title'];
    $post->body = $validated['body'];
    $post->published_at = $request->boolean('published') ? ($post->published_at ?? now()) : null;
    $post->save();

    return redirect()->route('posts.index')->with('status', 'Post updated.');
}

    public function destroy(Post $post)
    {
        $this->authorizeOwner($post);
        $post->delete();

        return redirect()->route('posts.index')->with('status', 'Post deleted.');
    }

    protected function makeUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $baseSlug ?: 'post';
        $original = $slug;
        $counter = 1;

        while (
            Post::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original.'-'.$counter++;
        }

        return $slug;
    }

    protected function authorizeOwner(Post $post): void
    {
        if (auth()->id() !== $post->user_id) {
            abort(403, 'You are not allowed to modify this post.');
        }
    }
}

