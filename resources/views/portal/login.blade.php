@extends('layouts.portal')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Customer Login</div>
            <div class="card-body">
                <form action="{{ route('portal.login') }}" method="POST">
                    @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
                    <button class="btn btn-primary">Login</button>
                    <a href="{{ route('portal.register') }}" class="btn btn-link">Create an account</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
