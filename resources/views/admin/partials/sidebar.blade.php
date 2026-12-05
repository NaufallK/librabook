<aside id="admin-sidebar" class="admin-sidebar">

    <!-- Admin Navigation Links -->
    <nav aria-label="Menu Admin" class="flex flex-col gap-1 p-gutter-md">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           @if(request()->routeIs('dashboard')) aria-current="page" @endif
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors duration-state-change ease-state-change
           {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
            <span>Dashboard</span>
        </a>

        <!-- Katalog Buku -->
        <a href="{{ route('books.index') }}"
           @if(request()->routeIs('books.*')) aria-current="page" @endif
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors duration-state-change ease-state-change
           {{ request()->routeIs('books.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
            <span>Katalog Buku</span>
        </a>

        <!-- Kategori Buku -->
        <a href="{{ route('categories.index') }}"
           @if(request()->routeIs('categories.*')) aria-current="page" @endif
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors duration-state-change ease-state-change
           {{ request()->routeIs('categories.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">category</span>
            <span>Kategori Buku</span>
        </a>

        <!-- Rak Buku -->
        <a href="{{ route('shelves.index') }}"
        @if(request()->routeIs('shelves.*')) aria-current="page" @endif
        class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors duration-state-change ease-state-change
        {{ request()->routeIs('shelves.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">shelves</span>
            <span>Rak Buku</span>
        </a>

        <!-- Data Anggota -->
        <a href="#"
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
            <span>Data Anggota</span>
        </a>

        <!-- Reservasi Buku -->
        <a href="#"
           class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2 rounded-md font-label text-label-md text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
            <span class="flex items-center gap-gutter-md">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">bookmark_added</span>
                <span>Reservasi Buku</span>
            </span>
            <span class="px-2 py-0.5 rounded-full bg-status-borrowed-bg text-on-status-borrowed font-label text-label-sm tabular-nums">18</span>
        </a>

        <!-- Peminjaman -->
        <a href="#"
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">library_books</span>
            <span>Peminjaman</span>
        </a>

        <!-- Pengembalian -->
        <a href="#"
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">assignment_return</span>
            <span>Pengembalian</span>
        </a>

        <!-- Riwayat Transaksi -->
        <a href="#"
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
            <span>Riwayat Transaksi</span>
        </a>

        <!-- Laporan -->
        <a href="#"
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">bar_chart</span>
            <span>Laporan</span>
        </a>

        <!-- Notifikasi -->
        <a href="#"
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            <span>Notifikasi</span>
        </a>

        <!-- Pengaturan -->
        <a href="#"
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">settings</span>
            <span>Pengaturan</span>
        </a>

    </nav>

    <!-- Bottom Logout -->
    <div class="mt-auto p-gutter-md border-t border-white/20">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="w-full flex items-center gap-gutter-md px-gutter-md py-2.5 rounded-md text-red-200 hover:bg-white/10 hover:text-white font-label text-label-md transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>
