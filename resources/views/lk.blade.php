@extends('layouts.app')

@section('title', 'Личный кабинет - Новости Удмуртии')

@section('content')
    <h1 class="mb-4" style="font-weight: 800;">Личный кабинет</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center p-4">
                    <div style="width: 100px; height: 100px; background: #e31e24; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 800; margin: 0 auto 15px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-1">{{ $user->email }}</p>
                    <p class="text-muted small">На сайте с {{ $user->created_at->format('d.m.Y') }}</p>
                    <hr>
                    <p class="mb-3"><strong>Мои новости:</strong> {{ $myNews->count() }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100">Выйти из аккаунта</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Мои публикации</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createNewsModal">
                    Опубликовать новость
                </button>
            </div>

            <div class="row">
                @forelse($myNews as $item)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 news-card">
                            @if($item->image)
                                <img src="{{ asset('public/img/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}">
                            @endif
                            <div class="card-body">
                                <h6 class="card-title fw-bold">{{ Str::limit($item->title, 40) }}</h6>
                                <p class="card-text small text-muted">{{ Str::limit($item->text, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">{{ $item->created_at->format('d.m.Y') }}</small>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editNews{{ $item->id }}">
                                            Изменить
                                        </button>
                                        <form action="{{ route('lk.destroy', $item->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Удалить эту новость?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="editNews{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Редактировать новость #{{ $item->id }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        @if($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <form method="POST" action="{{ route('lk.update', $item->id) }}" enctype="multipart/form-data">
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
                                                        @foreach(\App\Models\Category::all() as $cat)
                                                            <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Район (необязательно)</label>
                                                    <select name="district_id" class="form-select">
                                                        <option value="">— Не указан —</option>
                                                        @foreach(\App\Models\District::all() as $district)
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
                                                <label class="form-label fw-bold">Заменить картинку (необязательно)</label>
                                                <input type="file" name="image" class="form-control" accept="image/*">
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
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">Вы ещё не опубликовали ни одной новости.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="modal fade" id="createNewsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Опубликовать новость</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('lk.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Заголовок</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Категория</label>
                                <select name="category_id" class="form-select" required>
                                    @foreach(\App\Models\Category::all() as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Район (необязательно)</label>
                                <select name="district_id" class="form-select">
                                    <option value="">— Не указан —</option>
                                    @foreach(\App\Models\District::all() as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Текст новости</label>
                            <textarea name="text" class="form-control" rows="5" required>{{ old('text') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Картинка (необязательно)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="modal-footer px-0 pb-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                            <button type="submit" class="btn btn-primary">Опубликовать</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
