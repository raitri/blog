@extends('partials.layout')
@section('title', 'Home')
@section('content')
        {{ $posts->links('vendor.pagination.default') }}
        <div class="grid grid-cols-4 gap-2">
            @foreach ($posts as $post)
                @include('partials.post-card')
            @endforeach
        </div>
@endsection