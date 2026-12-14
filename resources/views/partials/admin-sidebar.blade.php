<nav class="d-flex flex-column gap-1">
    <a href="{{ route('perabot.index') }}" class="sidebar-link {{ request()->routeIs('perabot.index') ? 'active' : '' }}">
        <i class="bi bi-table"></i> Data Perabot
    </a>
    <a href="{{ route('perabot.create') }}" class="sidebar-link {{ request()->routeIs('perabot.create') ? 'active' : '' }}">
        <i class="bi bi-plus-circle"></i> Tambah Perabot
    </a>
    <a href="{{ route('perabot.export.pdf') }}" class="sidebar-link">
        <i class="bi bi-file-earmark-pdf"></i> Export PDF
    </a>
</nav>