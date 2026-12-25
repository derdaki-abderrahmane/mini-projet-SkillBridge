@if (session('success'))
    <div class="alert alert-success border-0 rounded-4 d-flex align-items-center gap-2" role="alert"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger border-0 rounded-4" role="alert">{{ session('error') }}</div>
@endif
