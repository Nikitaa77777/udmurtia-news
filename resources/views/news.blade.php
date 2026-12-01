@extends('layouts.app')

@section('title', $news->title . ' - Новости Удмуртии')

@section('content')
    <a href="{{ url('/') }}" class="btn btn-outline-dark mb-4">&larr; Назад к новостям</a>

    <article class="card shadow-sm">
        @if($news->image)
            <img src="{{ asset('public/img/' . $news->image) }}" class="card-img-top" alt="{{ $news->title }}" style="max-height: 500px; object-fit: cover;">
        @endif

        <div class="card-body p-4 p-md-5">
            <div class="mb-3">
                <span class="badge bg-primary">{{ $news->category->name ?? 'Новости' }}</span>
                <span class="text-muted ms-2">{{ $news->created_at->format('d.m.Y H:i') }}</span>
            </div>

            <h1 class="card-title mb-4" style="font-weight: 800;">{{ $news->title }}</h1>

            <div class="card-text" style="font-size: 1.1rem; line-height: 1.8;">
                {!! nl2br(e($news->text)) !!}
            </div>
        </div>
    </article>
@endsection
