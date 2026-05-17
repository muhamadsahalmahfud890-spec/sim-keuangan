<nav class="nav flex-column">
    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'kasir')
    <a class="nav-link {{ request()->routeIs('cashier.*') ? 'active' : '' }}" href="{{ route('cashier.index') }}">
        <i class="bi bi-cash-stack"></i> Kasir
    </a>
    @endif

    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'staff')
    <a class="nav-link {{ request()->routeIs('incomes.*') ? 'active' : '' }}" href="{{ route('incomes.index') }}">
        <i class="bi bi-graph-up-arrow"></i> Pemasukan
    </a>
    <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
        <i class="bi bi-graph-down-arrow"></i> Pengeluaran
    </a>
    @endif

    @if(auth()->user()->role == 'admin')
    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
        <i class="bi bi-box-seam"></i> Produk
    </a>
    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
        <i class="bi bi-tags"></i> Kategori
    </a>
    @endif

    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.stock') }}">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok
    </a>

    @if(auth()->user()->role == 'admin')
    <a class="nav-link" href="#">
        <i class="bi bi-people"></i> Pengguna
    </a>
    <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
        <i class="bi bi-gear"></i> Pengaturan
    </a>
    @endif
</nav>
