@extends('layouts.app')

@section('title', 'Модерация комментариев - Админ-панель')

@section('content')
    <h1 class="mb-4" style="font-weight: 800;">Модерация комментариев</h1>

    <ul class="nav nav-pills mb-4">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Главная</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}" href="{{ route('admin.news.index') }}">Новости</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Категории</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Пользователи</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.moderate.*') ? 'active' : '' }}" href="{{ route('admin.moderate.index') }}">Модерация комментариев</a>
        </li>
    </ul>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Автор</th>
                    <th>Новость</th>
                    <th>Текст</th>
                    <th>Дата</th>
                    <th class="text-end">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse($comments as $comment)
                    <tr>
                        <td>{{ $comment->id }}</td>
                        <td class="fw-bold">{{ $comment->user->name }}</td>
                        <td>
                            @if($comment->news)
                                <a href="{{ url('/news/' . $comment->news->id) }}" target="_blank" class="text-decoration-none">
                                    {{ Str::limit($comment->news->title, 30) }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ Str::limit($comment->text, 50) }}</td>
                        <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.comment.approve', $comment->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success">Одобрить</button>
                            </form>
                            <form action="{{ route('admin.comment.reject', $comment->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Отклонить комментарий?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Отклонить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Комментариев на модерации нет.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
