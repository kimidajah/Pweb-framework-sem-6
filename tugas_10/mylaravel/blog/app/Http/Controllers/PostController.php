<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Str;


class PostController extends Controller
{

    public function create() {
        return view('posts.create');
    }

    public function index() {
        $posts = \App\Models\Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string|max:155',
            'content' => 'required',
            'status' => 'required'
        ]);

        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'status' => $request->status,
            'slug' => Str::slug($request->title)
        ]);

        if ($post) {
            return redirect()
                ->route('post.index')
                ->with('success', 'Post berhasil disimpan');
        } else {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan post, coba lagi');
        }
    }

    // Tampilkan form edit
public function edit($id)
{
    $post = Post::findOrFail($id);
    return view('posts.edit', compact('post'));
}

// Simpan perubahan data post
public function update(Request $request, $id)
{
    $this->validate($request, [
        'title' => 'required|string|max:155',
        'content' => 'required',
        'status' => 'required'
    ]);

    $post = Post::findOrFail($id);

    $post->update([
        'title' => $request->title,
        'content' => $request->content,
        'status' => $request->status,
        'slug' => \Illuminate\Support\Str::slug($request->title)
    ]);

    return redirect()
        ->route('post.index')
        ->with('success', 'Post berhasil diupdate');
}

// Hapus data post
public function destroy($id)
{
    $post = Post::findOrFail($id);
    $post->delete();

    return redirect()
        ->route('post.index')
        ->with('success', 'Post berhasil dihapus');
}


}
