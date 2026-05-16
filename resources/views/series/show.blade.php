@extends('layout')

@section('content')
<div class="row mt-4">
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 text-center bg-transparent">
            @if($series->poster)
                <img src="{{ asset('storage/' . $series->poster) }}" 
                     class="img-fluid rounded shadow-lg" 
                     alt="{{ $series->title }}"
                     style="max-height: 600px; width: auto; object-fit: contain;">
            @else
                <img src="https://via.placeholder.com/400x600/1f1f1f/ffffff?text={{ urlencode($series->title) }}" 
                     class="img-fluid rounded shadow" 
                     alt="Постер відсутній">
            @endif
            
            <div class="card-body px-0">
                <h1 class="fw-bold mt-2 text-white">{{ $series->title }}</h1>
                <span class="badge bg-danger fs-6 px-3 py-2">{{ $series->streaming_service }}</span>
            </div>
        </div>
        <a href="/" class="btn btn-outline-light mt-3 w-100">Повернутися до списку</a>
    </div>

    <div class="col-md-8 text-white">
        <div class="p-4 rounded shadow-sm" style="background-color: #1f1f1f;">
            <h2>Про серіал</h2>
            <p class="lead text-muted">{{ $series->description }}</p>

            <div class="mt-4 p-3 rounded" style="background-color: #2a2a2a; border: 1px solid #3d3d3d;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="text-warning mb-0">
                            ⭐ Рейтинг: <span class="fw-bold">{{ $series->averageRating() }}</span>
                        </h4>
                        <small class="text-muted">На основі оцінок користувачів</small>
                    </div>

                    @auth
                        <form action="{{ route('series.rate', $series->id) }}" method="POST" class="d-flex align-items-center">
                            @csrf
                            <select name="score" class="form-select form-select-sm bg-dark text-white border-secondary me-2" style="width: auto;">
                                <option value="5">5 - Шедевр</option>
                                <option value="4">4 - Круто</option>
                                <option value="3" selected>3 - Норм</option>
                                <option value="2">2 - Слабенько</option>
                                <option value="1">1 - Жах</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-warning fw-bold">Оцінити</button>
                        </form>
                    @endauth
                </div>
            </div>
            
            <hr class="my-4 border-secondary">

            <h4>🔔 Останні анонси:</h4>
            <div class="mt-3">
                @forelse($series->announcements as $news)
                    <div class="card mb-3 border-start border-danger border-4 shadow-sm" style="background-color: #2a2a2a;">
                        <div class="card-body">
                            <h5 class="fw-bold text-white">{{ $news->headline }}</h5>
                            <p class="mb-1 text-light">{{ $news->content }}</p>
                            <div class="text-end">
                                <small class="text-muted">
                                    Опубліковано: {{ $news->created_at->format('d.m.Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-dark text-center border-secondary">
                        Анонсів до цього серіалу поки немає.
                    </div>
                @endforelse
            </div>

            @auth
                <div class="card mt-5 border-danger shadow-sm" style="background-color: #2a2a2a;">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Додати свіжий анонс</h5>
                    </div>
                    <div class="card-body text-light">
                        <form action="{{ route('series.announcements.store', $series->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Заголовок</label>
                                <input type="text" name="headline" class="form-control bg-dark text-white border-secondary" placeholder="Коротко про головне" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Текст</label>
                                <textarea name="content" class="form-control bg-dark text-white border-secondary" rows="3" placeholder="Деталі новини..." required></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-danger px-4">Опублікувати</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection