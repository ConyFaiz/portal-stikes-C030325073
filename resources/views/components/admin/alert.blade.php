@if (session('status'))
    <div class="mb-4 rounded-lg border border-brand/30 bg-brand-soft px-4 py-3 text-sm font-medium text-brand" role="status">
        {{ session('status') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded-lg border border-accent/40 bg-white px-4 py-3 text-sm font-medium text-accent" role="alert">
        {{ session('error') }}
    </div>
@endif
