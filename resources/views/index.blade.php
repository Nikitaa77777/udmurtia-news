@extends('layouts.app')

@section('title', 'Главная - Новости Удмуртии')

@section('content')
    <style>
        .carousel-caption {
            background: rgba(0, 0, 0, 0.65);
            border-radius: 12px;
            padding: 18px 28px;
            bottom: 30px;
            left: 8%;
            right: 8%;
        }
    </style>

    @if($sliderNews->count() > 0)
        <div id="newsCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach($sliderNews as $index => $item)
                    <button type="button" data-bs-target="#newsCarousel" data-bs-slide-to="{{ $index }}"
                            class="{{ $index === 0 ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach($sliderNews as $index => $item)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ asset('public/img/' . $item->image) }}" class="d-block w-100" alt="{{ $item->title }}" style="height: 450px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>{{ $item->title }}</h5>
                            <p>{{ Str::limit($item->text, 120) }}</p>
                            <a href="{{ url('/news/' . $item->id) }}" class="btn btn-danger">Читать далее</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#newsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Предыдущий</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#newsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Следующий</span>
            </button>
        </div>
    @endif

    <h1 class="mb-4">Последние новости Удмуртии</h1>

    <form method="GET" action="{{ url('/') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <select name="category_id" class="form-select" onchange="this.form.submit()">
                <option value="">Все категории</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="new" {{ request('sort') == 'new' ? 'selected' : '' }}>Сначала новые</option>
                <option value="old" {{ request('sort') == 'old' ? 'selected' : '' }}>Сначала старые</option>
                <option value="az"  {{ request('sort') == 'az'  ? 'selected' : '' }}>Заголовок: от А до Я</option>
                <option value="za"  {{ request('sort') == 'za'  ? 'selected' : '' }}>Заголовок: от Я до А</option>
            </select>
        </div>

        <div class="col-md-4 d-flex align-items-center gap-2">
            <button type="submit" class="btn btn-danger">Применить</button>
            @if(request()->hasAny(['category_id', 'sort']))
                <a href="{{ url('/') }}" class="btn btn-outline-dark">Сбросить</a>
            @endif
        </div>
    </form>
    @if(isset($search) && $search)
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                <span class="text-muted ms-2">Найдено: {{ $news->total() }}</span>
            </div>
            <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary">Сбросить поиск</a>
        </div>
    @endif
    <div class="row">
        @forelse($news as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 news-card">
                    @if($item->image)
                        <img src="{{ asset('public/img/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}">
                    @endif
                    <div class="card-body">
                        @if($item->district)
                            <p class="text-muted small mb-1">Район: {{ $item->district->name }}</p>
                        @endif
                        <h5 class="card-title">{{ $item->title }}</h5>
                            <p class="card-text" style="text-align: justify;">{{ Str::limit($item->text, 100) }}</p>
                            <a href="{{ url('/news/' . $item->id) }}" class="btn btn-danger">Читать далее</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    @if(isset($search) && $search)
                        По запросу "{{ $search }}" ничего не найдено. Попробуйте изменить запрос.
                    @else
                        Новостей пока нет.
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $news->links('pagination::bootstrap-4') }}
    </div>
@endsection
