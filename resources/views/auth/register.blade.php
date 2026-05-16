@extends('layout')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0" style="background-color: #1f1f1f;">
            <div class="card-header border-0 text-center pt-4" style="background-color: #1f1f1f;">
                <h3 class="fw-bold text-danger">РЕЄСТРАЦІЯ</h3>
            </div>

            <div class="card-body p-4 text-light">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Ім'я</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email адреса</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Підтвердження пароля</label>
                        <input type="password" name="password_confirmation" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary fw-bold py-2">СТВОРИТИ АККАУНТ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection