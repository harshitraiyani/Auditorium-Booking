@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-key me-2"></i>Forgot password</div>
            <div class="card-body">
                <p class="text-body-secondary">Enter your email. We will send you a link to choose a new password.</p>
                <form action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-primary">Send reset link</button>
                    <a href="{{ route('login') }}" class="btn btn-link">Back to login</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
