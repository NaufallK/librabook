<aside id="admin-sidebar" class="admin-sidebar">

    <!-- Logo Librabook -->
    <div class="px-gutter-md py-5 border-b border-white/20">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <img
                src="{{ asset('image/logo librabook.jpg') }}"
                alt="Logo Librabook"
                class="w-11 h-11 rounded-lg object-contain bg-white"
            >
            <div class="flex flex-col">
                <span class="font-headline text-title-lg font-bold text-white">
                    Librabook
                </span>
                <span class="font-body text-label-sm text-blue-100">
                    Digital Library
                </span>
            </div>
        </a>
    </div>

    <!-- Navigation -->
    <nav aria-label="Menu Navigasi" class="flex flex-col gap-1 p-gutter-md">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           @if(request()->routeIs('dashboard')) aria-current="page" @endif
           class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
           {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <span class="material-symbols-outlined text-title-md">dashboard</span>
            <span>Dashboard</span>
        </a>

        @if(auth()->user()->hasRole('petugas'))

            <!-- MENU PETUGAS -->

            <a href="{{ route('books.index') }}"
               @if(request()->routeIs('books.*')) aria-current="page" @endif
               class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
               {{ request()->routeIs('books.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-title-md">menu_book</span>
                <span>Katalog Buku</span>
            </a>

            <a href="{{ route('categories.index') }}"
               @if(request()->routeIs('categories.*')) aria-current="page" @endif
               class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
               {{ request()->routeIs('categories.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-title-md">category</span>
                <span>Kategori Buku</span>
            </a>

            <a href="{{ route('shelves.index') }}"
               @if(request()->routeIs('shelves.*')) aria-current="page" @endif
               class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
               {{ request()->routeIs('shelves.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-title-md">shelves</span>
                <span>Rak Buku</span>
            </a>

            <a href="{{ route('loans.index') }}"
               @if(request()->routeIs('loans.*')) aria-current="page" @endif
               class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
               {{ request()->routeIs('loans.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-title-md">library_books</span>
                <span>Peminjaman</span>
            </a>

            <a href="{{ route('handovers.index') }}"
               @if(request()->routeIs('handovers.*')) aria-current="page" @endif
               class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
               {{ request()->routeIs('handovers.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-title-md">assignment</span>
                <span>Serah Terima Buku</span>
            </a>

        @elseif(auth()->user()->hasRole('anggota'))

            <!-- MENU ANGGOTA -->

            <a href="{{ route('catalog.index') }}"
               @if(request()->routeIs('catalog.*')) aria-current="page" @endif
               class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
               {{ request()->routeIs('catalog.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-title-md">menu_book</span>
                <span>Katalog Buku</span>
            </a>

            <a href="{{ route('loans.index') }}"
               @if(request()->routeIs('loans.index')) aria-current="page" @endif
               class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
               {{ request()->routeIs('loans.index') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-title-md">library_books</span>
                <span>Peminjaman Saya</span>
            </a>

            <a href="{{ route('loans.create') }}"
               @if(request()->routeIs('loans.create')) aria-current="page" @endif
               class="flex items-center gap-gutter-md px-gutter-md py-2 rounded-md font-label text-label-md transition-colors
               {{ request()->routeIs('loans.create') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-title-md">add_circle</span>
                <span>Ajukan Peminjaman</span>
            </a>

        @endif

    </nav>

    <!-- Logout -->
    <div class="mt-auto p-gutter-md border-t border-white/20">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="w-full flex items-center gap-gutter-md px-gutter-md py-2.5 rounded-md text-red-200 hover:bg-white/10 hover:text-white font-label text-label-md transition-colors">
                <span class="material-symbols-outlined text-title-md">logout</span>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>
