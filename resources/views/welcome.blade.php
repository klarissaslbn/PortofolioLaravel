<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Personal Portfolio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    @php
        $dashboardRoute = auth()->user()?->role === 'admin'
            ? 'post.dashboard'
            : 'dashboard';
    @endphp

    {{-- Navbar --}}
    <nav class="bg-white shadow-sm border-b border-gray-100">

        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="flex flex-wrap justify-between
                        items-center gap-4">

                {{-- Logo --}}
                <a href="{{ route('home') }}"
                   class="text-2xl font-bold text-indigo-600">

                    MyPortfolio.

                </a>

                {{-- Menu Navigasi --}}
                <div class="flex flex-wrap items-center gap-5">

                    <a href="{{ route('home') }}"
                       class="text-indigo-600 font-medium">

                        Beranda

                    </a>

                    <a href="#tentang"
                       class="text-gray-600 hover:text-indigo-600">

                        Tentang

                    </a>

                    <a href="{{ route('contact') }}"
                       class="text-gray-600 hover:text-indigo-600">

                        Contact

                    </a>

                    @auth

                        <a href="{{ route($dashboardRoute) }}"
                           class="bg-indigo-600 hover:bg-indigo-700
                                  text-white px-5 py-2
                                  rounded-lg text-sm font-medium">

                            Dashboard

                        </a>

                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button type="submit"
                                    class="text-red-600
                                           hover:text-red-800
                                           font-medium">

                                Logout

                            </button>

                        </form>

                    @else

                        <a href="{{ route('login') }}"
                           class="text-indigo-600 font-medium
                                  hover:text-indigo-800">

                            Login

                        </a>

                        @if (Route::has('register'))

                            <a href="{{ route('register') }}"
                               class="bg-indigo-600 hover:bg-indigo-700
                                      text-white px-5 py-2
                                      rounded-lg text-sm font-medium">

                                Register

                            </a>

                        @endif

                    @endauth

                </div>

            </div>

        </div>

    </nav>


    {{-- Hero Section --}}
    <section class="bg-white">

        <div class="max-w-7xl mx-auto px-6 py-20 md:py-28">

            <div class="grid grid-cols-1 md:grid-cols-2
                        gap-12 items-center">

                {{-- Deskripsi --}}
                <div>

                    <span class="inline-block bg-indigo-100
                                 text-indigo-700 text-sm font-medium
                                 px-4 py-2 rounded-full mb-6">

                        Personal Portfolio

                    </span>

                    <h1 class="text-4xl md:text-5xl
                               font-bold text-gray-900
                               leading-tight mb-5">

                        Halo, Saya

                        <span class="block text-indigo-600 mt-2">
                            Klarissa Dyta Silaban
                        </span>

                    </h1>

                    <p class="text-lg text-gray-500
                              leading-relaxed mb-8">

                        Selamat datang di website portofolio saya.
                        Website ini merupakan tempat untuk
                        mendokumentasikan berbagai project,
                        keterampilan, dan pengalaman saya
                        dalam pengembangan aplikasi web.

                    </p>

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-wrap gap-4">

                        @auth

                            <a href="{{ route($dashboardRoute) }}"
                               class="bg-indigo-600 hover:bg-indigo-700
                                      text-white font-medium
                                      px-6 py-3 rounded-lg transition">

                                Buka Dashboard

                            </a>

                        @else

                            <a href="{{ route('login') }}"
                               class="bg-indigo-600 hover:bg-indigo-700
                                      text-white font-medium
                                      px-6 py-3 rounded-lg transition">

                                Masuk

                            </a>

                        @endauth

                        <a href="{{ route('contact') }}"
                           class="border border-indigo-600
                                  text-indigo-600 hover:bg-indigo-50
                                  font-medium px-6 py-3
                                  rounded-lg transition">

                            Hubungi Saya

                        </a>

                    </div>

                </div>


                {{-- Kartu Profil --}}
                <div class="flex justify-center">

                    <div class="bg-indigo-50 rounded-3xl
                                p-10 w-full max-w-md">

                        <div class="bg-white rounded-2xl
                                    shadow-lg p-8 text-center">

                            {{-- Inisial Nama --}}
                            <div class="w-28 h-28 mx-auto
                                        bg-indigo-600 rounded-full
                                        flex items-center justify-center
                                        text-white text-4xl
                                        font-bold mb-6">

                                KD

                            </div>

                            <h2 class="text-2xl font-bold
                                       text-gray-800">

                                Klarissa Dyta Silaban

                            </h2>

                            <p class="text-gray-500 mt-2">
                                Web Development Enthusiast
                            </p>

                            <div class="border-t my-6"></div>

                            {{-- Teknologi --}}
                            <div class="flex flex-wrap
                                        justify-center gap-2">

                                <span class="bg-red-100 text-red-700
                                             px-3 py-1 rounded-full
                                             text-sm">
                                    Laravel
                                </span>

                                <span class="bg-blue-100 text-blue-700
                                             px-3 py-1 rounded-full
                                             text-sm">
                                    PHP
                                </span>

                                <span class="bg-green-100 text-green-700
                                             px-3 py-1 rounded-full
                                             text-sm">
                                    MySQL
                                </span>

                                <span class="bg-indigo-100
                                             text-indigo-700
                                             px-3 py-1 rounded-full
                                             text-sm">
                                    Tailwind CSS
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- Tentang Website --}}
    <section id="tentang" class="py-20 bg-gray-50">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-12">

                <h2 class="text-3xl font-bold text-gray-800">

                    Tentang Portfolio

                </h2>

                <p class="text-gray-500 mt-3">

                    Mengenal lebih dekat bidang yang saya pelajari.

                </p>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Card 1 --}}
                <div class="bg-white p-8 rounded-2xl
                            shadow-sm border border-gray-100">

                    <div class="text-indigo-600 text-3xl
                                font-bold mb-5">
                        01
                    </div>

                    <h3 class="text-xl font-bold mb-3">
                        Web Development
                    </h3>

                    <p class="text-gray-500 leading-relaxed">

                        Mengembangkan aplikasi web menggunakan
                        Laravel dengan menerapkan konsep MVC,
                        CRUD, authentication, dan authorization.

                    </p>

                </div>


                {{-- Card 2 --}}
                <div class="bg-white p-8 rounded-2xl
                            shadow-sm border border-gray-100">

                    <div class="text-indigo-600 text-3xl
                                font-bold mb-5">
                        02
                    </div>

                    <h3 class="text-xl font-bold mb-3">
                        Database Management
                    </h3>

                    <p class="text-gray-500 leading-relaxed">

                        Mengelola database menggunakan migration,
                        seeder, Eloquent ORM, serta relasi
                        antartabel dalam aplikasi.

                    </p>

                </div>


                {{-- Card 3 --}}
                <div class="bg-white p-8 rounded-2xl
                            shadow-sm border border-gray-100">

                    <div class="text-indigo-600 text-3xl
                                font-bold mb-5">
                        03
                    </div>

                    <h3 class="text-xl font-bold mb-3">
                        API Development
                    </h3>

                    <p class="text-gray-500 leading-relaxed">

                        Mengembangkan REST API dengan penerapan
                        rate limiting, caching, dan queue
                        dalam pengembangan aplikasi Laravel.

                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- Contact Section --}}
    <section class="bg-indigo-600 py-16">

        <div class="max-w-7xl mx-auto px-6 text-center">

            <h2 class="text-3xl font-bold text-white mb-4">

                Mari Terhubung

            </h2>

            <p class="text-indigo-100 mb-8">

                Silakan hubungi saya melalui formulir kontak
                yang tersedia.

            </p>

            <a href="{{ route('contact') }}"
               class="inline-block bg-white text-indigo-600
                      hover:bg-gray-100 px-6 py-3 rounded-lg
                      font-semibold transition">

                Hubungi Saya

            </a>

        </div>

    </section>


    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200">

        <div class="max-w-7xl mx-auto px-6 py-8 text-center">

            <p class="text-gray-500 text-sm">

                &copy; {{ date('Y') }} Klarissa Dyta Silaban.
                All Rights Reserved.

            </p>

            <p class="text-gray-400 text-sm mt-2">

                Praktikum Pemrograman Web 2 - Laravel Portofolio

            </p>

        </div>

    </footer>

</body>

</html>