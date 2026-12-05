<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — LIBRABOOK</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#102E68',
                        royal: '#1760B5',
                        accent: '#4B91E3',
                        ice: '#F3F7FC',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen bg-ice font-sans text-slate-800">

<div class="min-h-screen grid lg:grid-cols-2">

    <!-- LEFT PANEL -->
    <section class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-navy p-12 text-white">

        <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
            <img src="{{ asset('image/logo librabook.jpg') }}"
                 alt="Logo LIBRABOOK"
                 class="h-12 w-12 object-contain">

            <span class="font-heading text-3xl font-bold tracking-wide">
                LIBRABOOK
            </span>
        </a>

        <div class="relative z-10 max-w-lg">

            <span class="mb-5 inline-block rounded-full bg-white/10 px-4 py-2 text-sm">
                Digital Library Platform
            </span>

            <h1 class="mb-6 font-heading text-5xl font-bold leading-tight">
                Mulai Perjalanan Literasimu!
            </h1>

            <p class="text-lg leading-relaxed text-blue-100">
                Bergabunglah dengan LIBRABOOK dan jelajahi
                berbagai koleksi buku untuk memperluas
                wawasan serta pengetahuanmu.
            </p>

            <div class="mt-10 rounded-2xl border border-white/10 bg-white/10 p-6">
                <div class="text-5xl">📚</div>

                <p class="mt-4 font-heading text-xl font-semibold">
                    Temukan Dunia dalam Setiap Halaman
                </p>

                <p class="mt-2 text-sm text-blue-100">
                    Daftar sekarang dan mulai perjalanan membaca.
                </p>
            </div>

        </div>

        <p class="text-sm text-blue-200">
            © {{ date('Y') }} LIBRABOOK. All rights reserved.
        </p>

        <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-blue-400/10 blur-3xl"></div>
        <div class="absolute -top-32 -left-20 h-80 w-80 rounded-full bg-blue-300/10 blur-3xl"></div>

    </section>

    <!-- RIGHT PANEL -->
    <main class="flex min-h-screen items-center justify-center px-6 py-12 sm:px-12">

        <div class="w-full max-w-md">

            <!-- MOBILE LOGO -->
            <a href="{{ route('home') }}"
               class="mb-8 flex items-center justify-center gap-3 lg:hidden">

                <img src="{{ asset('image/logo librabook.jpg') }}"
                     alt="Logo LIBRABOOK"
                     class="h-12 w-12 object-contain">

                <span class="font-heading text-2xl font-bold text-navy">
                    LIBRABOOK
                </span>
            </a>

            <!-- REGISTER CARD -->
            <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50 sm:p-10">

                <div class="mb-8">
                    <h2 class="font-heading text-3xl font-bold text-navy">
                        Buat Akun
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Lengkapi informasi berikut untuk membuat akun LIBRABOOK.
                    </p>
                </div>

                <!-- ERROR MESSAGE -->
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- NAME -->
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 text-sm outline-none transition focus:border-royal focus:ring-2 focus:ring-royal/20"
                        >
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 text-sm outline-none transition focus:border-royal focus:ring-2 focus:ring-royal/20"
                        >
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Password
                        </label>

                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Buat password"
                                autocomplete="new-password"
                                required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3.5 pr-16 text-sm outline-none transition focus:border-royal focus:ring-2 focus:ring-royal/20"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password', this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-royal hover:text-navy"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Konfirmasi Password
                        </label>

                        <div class="relative">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3.5 pr-16 text-sm outline-none transition focus:border-royal focus:ring-2 focus:ring-royal/20"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password_confirmation', this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-royal hover:text-navy"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <!-- SUBMIT -->
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-royal py-3.5 font-semibold text-white shadow-lg shadow-royal/20 transition hover:bg-navy focus:outline-none focus:ring-4 focus:ring-royal/20"
                    >
                        Daftar Sekarang
                    </button>

                </form>

                <!-- LOGIN LINK -->
                <div class="mt-8 text-center text-sm text-slate-500">
                    Sudah memiliki akun?

                    <a href="{{ route('login') }}"
                       class="font-semibold text-royal hover:text-navy">
                        Masuk Sekarang
                    </a>
                </div>

            </div>

            <p class="mt-8 text-center text-xs text-slate-400">
                © {{ date('Y') }} LIBRABOOK
            </p>

        </div>

    </main>

</div>

<script>
    function togglePassword(id, button) {
        const password = document.getElementById(id);

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'Sembunyi';
        } else {
            password.type = 'password';
            button.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
