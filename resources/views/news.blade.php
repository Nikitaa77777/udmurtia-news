@extends('layouts.app')

@section('title', $news->title . ' - Новости Удмуртии')

@section('content')
    <a href="{{ url('/') }}" class="btn btn-outline-dark mb-4"> Назад к новостям</a>

    <article class="card shadow-sm">
        @if($news->image)
            <img src="{{ asset('public/img/' . $news->image) }}" class="card-img-top" alt="{{ $news->title }}" style="max-height: 500px; object-fit: cover;">
        @endif

        <div class="card-body p-4 p-md-5">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="mb-3">
                <span class="badge bg-primary">{{ $news->category->name ?? 'Новости' }}</span>
                @if($news->district)
                    <span class="badge bg-secondary ms-1">{{ $news->district->name }}</span>
                @endif
                <span class="text-muted ms-2">{{ $news->created_at->format('d.m.Y H:i') }}</span>
                <span class="text-muted ms-2">{{ $news->views }} просмотров</span>
            </div>

            <h1 class="card-title mb-4" style="font-weight: 800;">{{ $news->title }}</h1>

            @if($news->user)
                <div class="d-flex align-items-center mb-4 p-3 rounded" style="background: #f8f9fa;">
                    <div style="width: 50px; height: 50px; background: #e31e24; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: 800; flex-shrink: 0;">
                        {{ strtoupper(substr($news->user->name, 0, 1)) }}
                    </div>
                    <div class="ms-3">
                        <div class="fw-bold">{{ $news->user->name }}</div>
                        <div class="text-muted small">Опубликовано {{ $news->created_at->format('d.m.Y') }}</div>
                    </div>
                </div>
            @else
                <div class="d-flex align-items-center mb-4 p-3 rounded" style="background: #f8f9fa;">
                    <div style="width: 50px; height: 50px; background: #6c757d; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: 800; flex-shrink: 0;">
                        Р
                    </div>
                    <div class="ms-3">
                        <div class="fw-bold">Редакция</div>
                        <div class="text-muted small">Опубликовано {{ $news->created_at->format('d.m.Y') }}</div>
                    </div>
                </div>
            @endif

                <div class="card-text mb-4" style="font-size: 1.1rem; line-height: 1.8; text-align: justify;">
                    {!! nl2br(e($news->text)) !!}
                </div>

            <div class="d-flex align-items-center mb-4">
                @auth
                    <form method="POST" action="{{ route('news.like', $news->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn {{ $isLiked ? 'btn-danger' : 'btn-outline-danger' }} me-2">
                            {{ $isLiked ? 'Вам нравится' : ' Нравится' }}
                            <span class="badge {{ $isLiked ? 'bg-white text-danger' : 'bg-secondary' }}">
                                {{ $news->likes->count() }}
                            </span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-danger me-2">
                        Нравится <span class="badge bg-secondary">{{ $news->likes->count() }}</span>
                    </a>
                @endauth
            </div>

            <hr>

            <h4 class="fw-bold mb-3">Комментарии ({{ $news->comments->count() }})</h4>

            @auth
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('news.comment', $news->id) }}" class="mb-4">
                    @csrf
                    <div class="mb-3">
                        <textarea name="text" class="form-control" rows="3" placeholder="Напишите комментарий..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить</button>
                </form>
            @else
                <p class="text-muted">
                    <a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.
                </p>
            @endauth

            @forelse($news->comments as $comment)
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center">
                                <div style="width: 36px; height: 36px; background: #e31e24; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0;">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>
                                <div class="ms-2">
                                    <div class="fw-bold">{{ $comment->user->name }}</div>
                                    <div class="text-muted small">{{ $comment->created_at->format('d.m.Y H:i') }}</div>
                                </div>
                            </div>
                            @if(auth()->check() && auth()->id() === $comment->user_id)
                                <form action="{{ route('comment.delete', $comment->id) }}" method="POST" onsubmit="return confirm('Удалить комментарий?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                </form>
                            @endif
                        </div>
                        <p class="mb-0 mt-2">{{ $comment->text }}</p>
                    </div>
                </div>
            @empty
                <p class="text-muted">Пока нет комментариев. Будь первым!</p>
            @endforelse
        </div>
    </article>
@endsection
