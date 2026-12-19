{{-- Simple search box: pass $action (list URL) and $placeholder --}}
<form method="GET" action="{{ $action }}" class="row g-2 mb-3">
    <div class="col-md-6 col-lg-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ $placeholder }}">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary"><i class="bi bi-search me-1"></i>Search</button>
        @if(request()->has('q'))
            <a href="{{ $action }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </div>
</form>
