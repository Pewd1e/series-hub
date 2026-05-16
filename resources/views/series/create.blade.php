@extends('layout')

@section('content')
<h1>Додати серіал</h1>

<form action="{{ route('series.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">Назва</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Постер серіалу</label>
        <input type="file" name="poster" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label class="form-label">Опис</label>
        <textarea name="description" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Стрімінг</label>
        <input type="text" name="streaming_service" class="form-control" placeholder="Netflix, HBO...">
    </div>
    <button type="submit" class="btn btn-primary">Зберегти</button>
</form>
@endsection