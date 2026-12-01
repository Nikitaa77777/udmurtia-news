@extends('layouts.app')
@section('title', 'Главная - Новости Удмуртии')
@section('content')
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
            <button type="submit" class="btn btn-primary">Применить</button>
            @if(request()->hasAny(['category_id', 'sort']))
                <a href="{{ url('/') }}" class="btn btn-outline-dark">Сбросить</a>
            @endif
        </div>
    </form>
    <div class="row">
        @forelse($news as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 news-card">
                    @if($item->image)
                        <img src="{{ asset('public/img/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->title }}</h5>
                        <p class="card-text">{{ Str::limit($item->text, 100) }}</p>
                        <a href="{{ url('/news/' . $item->id) }}" class="btn btn-primary">Читать далее</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">По этой категории новостей пока нет.</p>
            </div>
        @endforelse
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $news->links('pagination::bootstrap-4') }}
    </div>
@endsection
