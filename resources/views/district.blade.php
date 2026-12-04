@extends('layouts.app')

@section('title', $district->name . ' - Новости Удмуртии')

@section('content')
    <a href="{{ url('/districts') }}" class="btn btn-outline-dark mb-4"> Назад к районам</a>

    <h1 class="mb-4" style="font-weight: 800;">Новости: {{ $district->name }}</h1>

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
                <p class="text-muted">В этом районе пока нет новостей.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $news->links('pagination::bootstrap-4') }}
    </div>
@endsection
