@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Post</h2>
    

    <form action="{{ route('post.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" value="{{ $post->title }}">
        </div>
        
        <div class="mb-3">
            <label>Konten</label>
            <textarea name="content" class="form-control">{{ $post->content }}</textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" {{ $post->status == 1 ? 'selected' : '' }}>Published</option>
                <option value="0" {{ $post->status == 0 ? 'selected' : '' }}>Draft</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('post.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
