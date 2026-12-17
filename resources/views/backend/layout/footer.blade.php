<footer class="admin-footer d-flex flex-wrap justify-content-between align-items-center gap-2 py-4 mt-4 text-muted small">
    <span>&copy; {{ now()->year }} {{ $settings['site_name'] ?? 'RSF Israel' }}</span>
    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="text-muted">
        View website <i class="bi bi-box-arrow-up-right ms-1"></i>
    </a>
</footer>
