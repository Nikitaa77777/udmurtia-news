@extends('layouts.app')

@section('title', 'Районы Удмуртии')

@section('content')
    <h1 class="mb-4" style="font-weight: 800;">Районы Удмуртии</h1>
    <p class="text-muted mb-4">Выберите район, чтобы посмотреть местные новости.</p>

    <div class="row g-4">
        @forelse($districts as $district)
            <div class="col-md-4">
                <a href="{{ url('/district/' . $district->id) }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm category-card">
                        <div class="card-body">
                            <h5 class="card-title" style="font-weight: 700;">{{ $district->name }}</h5>
                            <p class="card-text text-muted mb-0">
                                {{ $district->news_count }} {{ $district->news_count == 1 ? 'новость' : 'новостей' }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Районы пока не добавлены.</div>
            </div>
        @endforelse
    </div>
@endsection
