@extends('layouts.app')

@section('title', 'Новости - Админ-панель')

@section('content')
    <h1 class="mb-4" style="font-weight: 800;">Все новости</h1>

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

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Всего: {{ $news->total() }}</p>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            + Добавить новость
        </button>
    </div>
    <form method="GET" action="{{ route('admin.news.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Поиск по названию" value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search))
                    <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">✕</a>
                @endif
            </div>
        </div>
        @if(!empty($search))
            <div class="col-md-6 d-flex align-items-center">
                <span class="text-muted">Найдено: {{ $news->total() }}</span>
            </div>
        @endif
    </form>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Категория</th>
                    <th>Район</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th class="text-end">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse($news as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>
                            <a href="{{ url('/news/' . $item->id) }}" class="text-decoration-none fw-bold">
                                {{ Str::limit($item->title, 50) }}
                            </a>
                        </td>
                        <td>{{ $item->category->name ?? '—' }}</td>
                        <td>{{ $item->district->name ?? '—' }}</td>
                        <td>
                            @if($item->is_published)
                                <span class="badge bg-success">Опубликовано</span>
                            @else
                                <span class="badge bg-secondary">Черновик</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d.m.Y') }}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                Изменить
                            </button>
                            <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить эту новость?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                            </form>
                        </td>
                    </tr>
                    <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Редактировать новость #{{ $item->id }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('admin.news.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Заголовок</label>
                                            <input type="text" name="title" class="form-control" value="{{ $item->title }}" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Категория</label>
                                                <select name="category_id" class="form-select" required>
                                                    @foreach($categories as $cat)
                                                        <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Район</label>
                                                <select name="district_id" class="form-select">
                                                    <option value="">Не указан</option>
                                                    @foreach($districts as $district)
                                                        <option value="{{ $district->id }}" {{ $item->district_id == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Текст новости</label>
                                            <textarea name="text" class="form-control" rows="5" required>{{ $item->text }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Текущая картинка</label>
                                            @if($item->image)
                                                <div><img src="{{ asset('public/img/' . $item->image) }}" alt="" style="max-height: 120px; border-radius: 8px;"></div>
                                            @else
                                                <p class="text-muted mb-0">Картинки нет.</p>
                                            @endif
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Заменить картинку</label>
                                            <input type="file" name="image" class="form-control" accept="image/*">
                                        </div>

                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published_edit_{{ $item->id }}"
                                                {{ $item->is_published ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_published_edit_{{ $item->id }}">Опубликовано</label>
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
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            @if(!empty($search))
                                По запросу "{{ $search }}" новостей не найдено.
                            @else
                                Новостей пока нет.
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Добавить новость</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Заголовок</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Категория</label>
                                <select name="category_id" class="form-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Район</label>
                                <select name="district_id" class="form-select">
                                    <option value="">— Не указан (общая новость) —</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Текст новости</label>
                            <textarea name="text" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Картинка</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published_create">
                            <label class="form-check-label" for="is_published_create">Опубликовать сразу</label>
                        </div>

                        <div class="modal-footer px-0 pb-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                            <button type="submit" class="btn btn-primary">Создать</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $news->links('pagination::bootstrap-4') }}
    </div>
@endsection
