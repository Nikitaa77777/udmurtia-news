@extends('layouts.app')

@section('title', 'Пользователи - Админ-панель')

@section('content')
    <h1 class="mb-4" style="font-weight: 800;">Пользователи</h1>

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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Логин</th>
                    <th>Email</th>
                    <th>Роль</th>
                    <th>Комментариев</th>
                    <th>Регистрация</th>
                    <th class="text-end">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td class="fw-bold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->is_admin)
                                <span class="badge bg-danger">Админ</span>
                            @else
                                <span class="badge bg-secondary">Пользователь</span>
                            @endif
                        </td>
                        <td>
                            @if($user->comments_count > 0)
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#userComments{{ $user->id }}">
                                    {{ $user->comments_count }}
                                </button>
                            @else
                                <span class="text-muted">0</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d.m.Y') }}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editUser{{ $user->id }}">
                                Изменить
                            </button>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Удалить пользователя и все его данные?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                </form>
                            @else
                                <span class="text-muted">это вы</span>
                            @endif
                        </td>
                    </tr>

                    <div class="modal fade" id="editUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Редактировать: {{ $user->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Логин</label>
                                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Email</label>
                                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                        </div>

                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="is_admin" value="1" id="isAdmin_{{ $user->id }}"
                                                {{ $user->is_admin ? 'checked' : '' }} {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                            <label class="form-check-label" for="isAdmin_{{ $user->id }}">Администратор</label>
                                            @if($user->id === auth()->id())
                                                <div class="form-text">Себя нельзя понизить из админов.</div>
                                            @endif
                                        </div>

                                        <div class="modal-footer px-0 pb-0">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                            <button type="submit" class="btn btn-primary">Обновить</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="userComments{{ $user->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Комментарии: {{ $user->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    @forelse($user->comments as $comment)
                                        <div class="card mb-2">
                                            <div class="card-body py-2">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <div class="text-muted small mb-1">
                                                            {{ $comment->created_at->format('d.m.Y H:i') }}
                                                            @if($comment->news)
                                                                <a href="{{ url('/news/' . $comment->news->id) }}" target="_blank" class="text-decoration-none">
                                                                    к новости: {{ Str::limit($comment->news->title, 40) }}
                                                                </a>
                                                            @endif
                                                        </div>
                                                        <div>{{ $comment->text }}</div>
                                                    </div>
                                                    <form action="{{ route('admin.comment.destroy', $comment->id) }}" method="POST"
                                                          onsubmit="return confirm('Удалить комментарий?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted mb-0">Комментариев нет.</p>
                                    @endforelse
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Пользователей нет.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $users->links('pagination::bootstrap-4') }}
    </div>
@endsection
