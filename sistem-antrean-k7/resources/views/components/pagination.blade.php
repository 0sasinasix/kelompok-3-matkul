@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman hasil">
        {{ $paginator->links() }}
    </nav>
@endif
