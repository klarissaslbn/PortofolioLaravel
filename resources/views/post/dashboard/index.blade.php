@extends('post.layouts.app')

@section('page-header', 'Dashboard')

@section('content')

    <div class="space-y-6">

        {{-- Notifikasi Berhasil --}}
        @if (session('success'))

            <div class="bg-green-100 border border-green-300
                        text-green-800 px-4 py-3 rounded-lg">

                {{ session('success') }}

            </div>

        @endif


        {{-- Informasi Pengguna --}}
        <div class="bg-white p-6 rounded-lg shadow">

            <h2 class="text-2xl font-bold text-gray-800">
                Selamat Datang, {{ Auth::user()->name }}!
            </h2>

            <p class="text-gray-500 mt-2">
                Anda login sebagai
                <span class="font-semibold capitalize">
                    {{ Auth::user()->role }}
                </span>.
            </p>

        </div>


        {{-- Akses Cepat Admin --}}
        @if (Auth::user()->role === 'admin')

            <div class="flex flex-wrap gap-3">

                <a href="{{ route('projects.create') }}"
                   class="bg-blue-600 hover:bg-blue-700
                          text-white px-4 py-2 rounded-lg
                          text-sm font-medium">

                    + Tambah Project

                </a>

                <a href="{{ route('projects.index') }}"
                   class="bg-indigo-600 hover:bg-indigo-700
                          text-white px-4 py-2 rounded-lg
                          text-sm font-medium">

                    Kelola Project

                </a>

                <a href="{{ route('projects.trash') }}"
                   class="bg-gray-600 hover:bg-gray-700
                          text-white px-4 py-2 rounded-lg
                          text-sm font-medium">

                    Trash

                </a>

                <a href="{{ route('contacts.index') }}"
                   class="bg-green-600 hover:bg-green-700
                          text-white px-4 py-2 rounded-lg
                          text-sm font-medium">

                    Pesan Masuk

                </a>

            </div>

        @endif


        {{-- Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2
                    lg:grid-cols-4 gap-6">

            {{-- Total Messages --}}
            <div class="bg-white p-6 rounded-lg shadow
                        border-l-4 border-blue-500">

                <h3 class="text-gray-500 text-sm font-medium">
                    Total Messages
                </h3>

                <p class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $totalMessages }}
                </p>

            </div>


            {{-- Total Projects --}}
            <div class="bg-white p-6 rounded-lg shadow
                        border-l-4 border-indigo-500">

                <h3 class="text-gray-500 text-sm font-medium">
                    Total Projects
                </h3>

                <p class="text-3xl font-bold text-indigo-600 mt-2">
                    {{ $totalProjects }}
                </p>

            </div>


            {{-- Total Categories --}}
            <div class="bg-white p-6 rounded-lg shadow
                        border-l-4 border-green-500">

                <h3 class="text-gray-500 text-sm font-medium">
                    Total Categories
                </h3>

                <p class="text-3xl font-bold text-green-600 mt-2">
                    {{ $totalCategories }}
                </p>

            </div>


            {{-- Total Skills --}}
            <div class="bg-white p-6 rounded-lg shadow
                        border-l-4 border-yellow-500">

                <h3 class="text-gray-500 text-sm font-medium">
                    Total Skills
                </h3>

                <p class="text-3xl font-bold text-yellow-600 mt-2">
                    {{ $totalSkills }}
                </p>

            </div>

        </div>


        {{-- Cache Status --}}
        <div class="bg-white p-6 rounded-lg shadow">

            <div class="flex flex-wrap justify-between
                        items-center gap-3 mb-6">

                <h3 class="text-lg font-bold text-gray-800">
                    Cache Status
                </h3>

                {{-- Clear Cache Khusus Admin --}}
                @if (Auth::user()->role === 'admin')

                    <form
                        action="{{ route('post.dashboard.clear-cache') }}"
                        method="POST"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="bg-red-600 hover:bg-red-700
                                   text-white px-4 py-2 rounded-lg
                                   text-sm font-medium"
                        >
                            Clear Cache
                        </button>

                    </form>

                @endif

            </div>


            <div class="space-y-4">

                {{-- Categories Cache --}}
                <div class="flex justify-between items-center
                            border-b pb-3">

                    <span class="text-gray-700">
                        Categories Cache
                    </span>

                    @if ($cacheStatus['categories'])

                        <span class="bg-green-100 text-green-700
                                     px-3 py-1 rounded-full
                                     text-xs font-semibold">
                            Cached
                        </span>

                    @else

                        <span class="bg-red-100 text-red-700
                                     px-3 py-1 rounded-full
                                     text-xs font-semibold">
                            Not Cached
                        </span>

                    @endif

                </div>


                {{-- Skills Cache --}}
                <div class="flex justify-between items-center
                            border-b pb-3">

                    <span class="text-gray-700">
                        Skills Cache
                    </span>

                    @if ($cacheStatus['skills'])

                        <span class="bg-green-100 text-green-700
                                     px-3 py-1 rounded-full
                                     text-xs font-semibold">
                            Cached
                        </span>

                    @else

                        <span class="bg-red-100 text-red-700
                                     px-3 py-1 rounded-full
                                     text-xs font-semibold">
                            Not Cached
                        </span>

                    @endif

                </div>


                {{-- Latest Projects Cache --}}
                <div class="flex justify-between items-center">

                    <span class="text-gray-700">
                        Latest Projects Cache
                    </span>

                    @if ($cacheStatus['latest_projects'])

                        <span class="bg-green-100 text-green-700
                                     px-3 py-1 rounded-full
                                     text-xs font-semibold">
                            Cached
                        </span>

                    @else

                        <span class="bg-red-100 text-red-700
                                     px-3 py-1 rounded-full
                                     text-xs font-semibold">
                            Not Cached
                        </span>

                    @endif

                </div>

            </div>

        </div>


        {{-- Queue Status --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Pending Jobs --}}
            <div class="bg-white p-6 rounded-lg shadow">

                <h3 class="text-gray-500 text-sm font-medium">
                    Pending Jobs
                </h3>

                <p class="text-3xl font-bold text-yellow-600 mt-2">
                    {{ $pendingJobs }}
                </p>

            </div>


            {{-- Failed Jobs --}}
            <div class="bg-white p-6 rounded-lg shadow">

                <h3 class="text-gray-500 text-sm font-medium">
                    Failed Jobs
                </h3>

                <p class="text-3xl font-bold text-red-600 mt-2">
                    {{ $failedJobs }}
                </p>

            </div>

        </div>


        {{-- Latest Projects --}}
        <div class="bg-white p-6 rounded-lg shadow">

            <div class="flex justify-between items-center mb-5">

                <h3 class="text-lg font-bold text-gray-800">
                    Latest Projects
                </h3>

                @if (Auth::user()->role === 'admin')

                    <a href="{{ route('projects.index') }}"
                       class="text-blue-600 hover:underline text-sm">

                        Lihat Semua

                    </a>

                @endif

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="px-4 py-3">
                                No
                            </th>

                            <th class="px-4 py-3">
                                Project Title
                            </th>

                            <th class="px-4 py-3">
                                Status
                            </th>

                            @if (Auth::user()->role === 'admin')

                                <th class="px-4 py-3">
                                    Action
                                </th>

                            @endif

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($latestProjects as $project)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="px-4 py-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $project->title }}
                                </td>

                                <td class="px-4 py-3">

                                    @if ($project->status === 'published')

                                        <span class="bg-green-100
                                                     text-green-700
                                                     px-3 py-1
                                                     rounded-full text-xs">
                                            Published
                                        </span>

                                    @else

                                        <span class="bg-yellow-100
                                                     text-yellow-700
                                                     px-3 py-1
                                                     rounded-full text-xs">
                                            Draft
                                        </span>

                                    @endif

                                </td>


                                @if (Auth::user()->role === 'admin')

                                    <td class="px-4 py-3">

                                        <a href="{{ route('projects.show', $project->id) }}"
                                           class="text-blue-600 hover:underline">

                                            Detail

                                        </a>

                                    </td>

                                @endif

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="{{ Auth::user()->role === 'admin' ? 4 : 3 }}"
                                    class="text-center py-6 text-gray-500"
                                >
                                    Belum ada project.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection