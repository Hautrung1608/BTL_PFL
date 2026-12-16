<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ $placeholder ?? 'Tìm kiếm...' }}">
        </div>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Tìm</button>
        @if (request()->query())<a href="{{ url()->current() }}" class="btn btn-outline-secondary">Xóa lọc</a>@endif
    </div>
</form>
