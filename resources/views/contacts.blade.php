@extends('layouts.app')

@section('title', 'Контакты - Новости Удмуртии')

@section('content')
    <h1 class="mb-4" style="font-weight: 800;">Контакты</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="card-title" style="font-weight: 700;">Связаться с нами</h5>
                    <p class="card-text">
                        Если у вас есть вопросы, предложения или вы хотите сообщить новость — напишите нам.
                    </p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><strong>Адрес:</strong> г. Ижевск, ул. Пушкинская 268</li>
                        <li class="mb-2"><strong>Телефон:</strong> +79501665533</li>
                        <li class="mb-2"><strong>Email:</strong> info@yandex.ru</li>
                        <li><strong>Режим работы:</strong> Пн-Пт, 9:00 - 18:00</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="card-title" style="font-weight: 700;">Напишите нам</h5>
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('contacts.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Ваше имя</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Сообщение</label>
                            <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" required>{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Отправить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <iframe
                src="https://yandex.ru/map-widget/v1/?ll=53.2045%2C56.8527&z=17&pt=53.2045,56.8527,pm2rdm"
                width="100%"
                height="400"
                frameborder="0"
                allowfullscreen
                style="border-radius: 8px;">
            </iframe>
        </div>
    </div>
@endsection
