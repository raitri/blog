@extends('partials.layout')
@section('title', $post->title)
@section('content')
    @include('partials.post-card', ['full' => true])

    <div class="my-6">
        <h2 class="text-xl font-semibold mb-4">Comments ({{ $post->comments_count }})</h2>

        @auth
            <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-6">
                @csrf
                <textarea
                    name="body"
                    class="textarea textarea-bordered w-full"
                    rows="3"
                    placeholder="Write a comment…"
                    required
                >{{ old('body') }}</textarea>
                @error('body')
                    <p class="text-error text-sm mt-1">{{ $message }}</p>
                @enderror
                <button type="submit" class="btn btn-primary mt-2">Post comment</button>
            </form>
        @else
            <p class="mb-4 text-base-content/60">
                <a href="{{ route('login') }}" class="link">Log in</a> to leave a comment.
            </p>
        @endauth

        @forelse ($post->comments as $comment)
            <div class="card bg-base-300 shadow-sm my-2">
                <div class="card-body">
                    <p>{{ $comment->body }}</p>
                    <div class="flex justify-between items-center mt-2">
                        <p class="text-base-content/50 text-sm">{{ $comment->user->name }} · {{ $comment->created_at->diffForHumans() }}</p>
                        @if (auth()->id() === $comment->user_id)
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-ghost text-error">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-base-content/50">No comments yet. Be the first!</p>
        @endforelse
    </div>
@endsection