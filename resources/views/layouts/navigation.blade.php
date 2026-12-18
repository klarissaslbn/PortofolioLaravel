@php
    $user = auth()->user();
    $admin = $user?->role === 'admin';

    $start = $user
        ? ($admin ? 'post.dashboard' : 'dashboard')
        : 'home';

    $links = [
        $start => $user ? 'Dashboard' : 'Beranda'
    ];

    if ($admin) {
        $links += [
            'projects.index' => 'Projects',
            'projects.trash' => 'Trash',
            'contacts.index' => 'Pesan Masuk',
        ];
    } else {
        $links['contact'] = 'Contact';
    }

    if ($user) {
        $links['post.profile-saya'] = 'Profil Saya';
        $links['profile.edit'] = 'Pengaturan Profil';
    } else {
        $links['login'] = 'Login';

        if (Route::has('register')) {
            $links['register'] = 'Register';
        }
    }
@endphp

<nav class="bg-white border-b border-gray-200 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-wrap justify-between items-center py-4 gap-4">

            {{-- Logo dan Menu --}}
            <div class="flex flex-wrap items-center gap-6">

                {{-- Logo --}}
                <a href="{{ route($start) }}">
                    <x-application-logo
                        class="block h-9 w-auto fill-current text-gray-800"
                    />
                </a>

                {{-- Navigation Links --}}
                <div class="flex flex-wrap items-center gap-5">

                    @foreach ($links as $name => $label)

                        @php
                            $active = $name === 'projects.index'
                                ? request()->routeIs('projects.*')
                                    && !request()->routeIs('projects.trash')
                                : request()->routeIs($name);
                        @endphp

                        <x-nav-link
                            :href="route($name)"
                            :active="$active"
                        >
                            {{ $label }}
                        </x-nav-link>

                    @endforeach

                </div>

            </div>

            {{-- Informasi Pengguna --}}
            @auth

                <div class="flex items-center gap-4">

                    <div class="text-right">

                        <p class="text-sm font-semibold text-gray-800">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-xs text-gray-500 capitalize">
                            {{ Auth::user()->role }}
                        </p>

                    </div>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button
                            type="submit"
                            class="bg-red-600 hover:bg-red-700
                                   text-white text-sm font-medium
                                   px-4 py-2 rounded-lg transition"
                        >
                            Logout
                        </button>

                    </form>

                </div>

            @endauth

        </div>

    </div>

</nav>