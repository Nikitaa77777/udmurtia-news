@extends('layouts.app')

@section('title', $news->title . ' - Новости Удмуртии')

@section('content')
    <a href="{{ url('/') }}" class="btn btn-outline-dark mb-4">← Назад к новостям</a>

    <article class="card shadow-sm">
        @if($news->image)
            <img src="{{ asset('public/img/' . $news->image) }}" class="card-img-top" alt="{{ $news->title }}" style="max-height: 500px; object-fit: cover;">
        @endif

        <div class="card-body p-4 p-md-5">
            <div class="mb-3">
                <span class="badge bg-primary">{{ $news->category->name ?? 'Новости' }}</span>
                @if($news->district)
                    <span class="badge bg-secondary ms-1">{{ $news->district->name }}</span>
                @endif
                <span class="text-muted ms-2">{{ $news->created_at->format('d.m.Y H:i') }}</span>
            </div>

            <h1 class="card-title mb-4" style="font-weight: 800;">{{ $news->title }}</h1>
            @if($news->user)
                <div class="d-flex align-items-center mb-4 p-3 rounded" style="background: #f8f9fa;">
                    <div style="width: 50px; height: 50px; background: #e31e24; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: 800; flex-shrink: 0;">
                        {{ strtoupper(substr($news->user->name, 0, 1)) }}
                    </div>
                    <div class="ms-3">
                        <div class="fw-bold" style="font-size: 1rem;">{{ $news->user->name }}</div>
                        <div class="text-muted small">Опубликовано {{ $news->created_at->format('d.m.Y') }}</div>
                    </div>
                </div>
            @else
                <div class="d-flex align-items-center mb-4 p-3 rounded" style="background: #f8f9fa;">
                    <div style="width: 50px; height: 50px; background: #6c757d; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: 800; flex-shrink: 0;">
                        Р
                    </div>
                    <div class="ms-3">
                        <div class="fw-bold" style="font-size: 1rem;">Редакция</div>
                        <div class="text-muted small">Опубликовано {{ $news->created_at->format('d.m.Y') }}</div>
                    </div>
                </div>
            @endif

            <div class="card-text" style="font-size: 1.1rem; line-height: 1.8;">
                {!! nl2br(e($news->text)) !!}
            </div>
        </div>
    </article>
@endsection
