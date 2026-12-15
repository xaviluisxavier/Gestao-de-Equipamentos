@extends('layouts.main')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-center mb-4">Criar Conta</h4>
                    <form method="POST" action="{{ route('register') }}">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nome Completo</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control toggle-target" required>
                                    <button class="btn btn-outline-secondary toggle-btn" type="button">
                                        <i class="bi bi-eye toggle-icon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Confirmar Password</label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" class="form-control toggle-target" required>
                                    <button class="btn btn-outline-secondary toggle-btn" type="button">
                                        <i class="bi bi-eye toggle-icon"></i>
                                    </button>
                                </div>
                            </div>

                        <button type="submit" class="btn btn-success w-100">Registar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
