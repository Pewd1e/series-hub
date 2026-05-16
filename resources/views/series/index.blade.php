@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold text-white">Популярні серіали</h1>
    {{-- Кнопка "Додати" тільки для адміна --}}
    @if(auth()->check() && auth()->user()->is_admin)
        <a href="{{ route('series.create') }}" class="btn btn-primary shadow-sm">+ Додати серіал</a>
    @endif
</div>

<div class="row mb-5">
    <div class="col-md-6">
        <form action="{{ route('series.index') }}" method="GET" class="d-flex shadow-sm">
            <input type="text" name="search" class="form-control bg-dark text-white border-secondary" 
                   placeholder="Пошук за назвою або описом..." value="{{ request('search') }}">
            <button class="btn btn-danger ms-2" type="submit">Знайти</button>
            @if(request('search'))
                <a href="{{ route('series.index') }}" class="btn btn-outline-secondary ms-2">Скинути</a>
            @endif
        </form>
    </div>
</div>

<div class="row">
    @forelse($series as $item)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow border-0">
                @if($item->poster)
                    <img src="{{ asset('storage/' . $item->poster) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 350px; object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/300x450/1f1f1f/ffffff?text={{ urlencode($item->title) }}" class="card-img-top" alt="Постер">
                @endif
                
                <div class="card-body d-flex flex-column bg-dark text-white">
                    <h5 class="card-title fw-bold">
                        {{ $item->title }}
                        {{-- Мітка NEW для свіжих серіалів --}}
                        @if($item->created_at->gt(now()->subDay()))
                            <span class="badge rounded-pill bg-danger" style="font-size: 0.6rem; vertical-align: middle;">NEW</span>
                        @endif
                    </h5>
                    
                    <p class="card-text text-muted small">{{ Str::limit($item->description, 80) }}</p>
                    
                    <div class="mt-auto">
                        <span class="badge bg-secondary mb-2">{{ $item->streaming_service }}</span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('series.show', $item->id) }}" class="btn btn-sm btn-outline-light w-100">Деталі</a>
                            
                            {{-- Кнопка видалення тільки для адміна --}}
                            @if(auth()->check() && auth()->user()->is_admin)
                                <form action="{{ route('series.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Ви впевнені?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">🗑</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center mt-5">
            <h3 class="text-muted">На жаль, за запитом "{{ request('search') }}" нічого не знайдено 🔍</h3>
            <a href="{{ route('series.index') }}" class="btn btn-link text-danger">Повернутися до всього списку</a>
        </div>
    @endforelse
</div>
@endsection