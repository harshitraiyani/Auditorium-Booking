@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-envelope-check me-2"></i>Verify your email</div>
            <div class="card-body">
                <p>We have sent a verification link to <b>{{ auth('customer')->user()->email }}</b>.
                   Please open the link in that email.</p>
                <form action="{{ route('verification.send') }}" method="POST">
                    @csrf
                    <button class="btn btn-primary">Send the link again</button>
                    <a href="{{ route('portal.home') }}" class="btn btn-link">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
