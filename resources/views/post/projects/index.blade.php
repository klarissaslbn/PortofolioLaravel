@extends('post.layouts.app')

@section('page-header', 'Daftar Project')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Daftar Project
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Kelola seluruh project portfolio Anda.
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('projects.trash') }}"
               class="bg-gray-600 hover:bg-gray-700
                      text-white px-4 py-2 rounded-lg">

                Trash

            </a>

            <a href="{{ route('projects.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700
                      text-white px-4 py-2 rounded-lg">

                + Tambah Project

            </a>

        </div>

    </div>


    {{-- Notifikasi --}}
    @if (session('success'))

        <div class="bg-green-100 border border-green-300
                    text-green-800 p-4 rounded-lg">

            {{ session('success') }}

        </div>

    @endif


    {{-- Search, Filter, dan Sorting --}}
    <div class="bg-white rounded-xl shadow-sm p-6">

        <form action="{{ route('projects.index') }}" method="GET">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                {{-- Search --}}
                <div>

                    <label for="search"
                           class="block text-sm font-semibold mb-2">

                        Cari Project

                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul project..."
                        class="w-full border-gray-300 rounded-lg
                               focus:ring-indigo-500
                               focus:border-indigo-500"
                    >

                </div>


                {{-- Filter Skill --}}
                <div>

                    <label for="skill_id"
                           class="block text-sm font-semibold mb-2">

                        Filter Skill

                    </label>

                    <select
                        id="skill_id"
                        name="skill_id"
                        class="w-full border-gray-300 rounded-lg
                               focus:ring-indigo-500
                               focus:border-indigo-500"
                    >

                        <option value="">
                            Semua Skill
                        </option>

                        @foreach ($skills as $skill)

                            <option
                                value="{{ $skill->id }}"
                                @selected(request('skill_id') == $skill->id)
                            >
                                {{ $skill->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Sorting --}}
                <div>

                    <label for="sort"
                           class="block text-sm font-semibold mb-2">

                        Urutkan

                    </label>

                    <select
                        id="sort"
                        name="sort"
                        class="w-full border-gray-300 rounded-lg
                               focus:ring-indigo-500
                               focus:border-indigo-500"
                    >

                        <option value="latest"
                            @selected(request('sort', 'latest') == 'latest')>
                            Terbaru
                        </option>

                        <option value="oldest"
                            @selected(request('sort') == 'oldest')>
                            Terlama
                        </option>

                        <option value="title_asc"
                            @selected(request('sort') == 'title_asc')>
                            Judul A-Z
                        </option>

                        <option value="title_desc"
                            @selected(request('sort') == 'title_desc')>
                            Judul Z-A
                        </option>

                    </select>

                </div>


                {{-- Tombol Filter --}}
                <div class="flex items-end gap-2">

                    <button
                        type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700
                               text-white px-5 py-2 rounded-lg">

                        Terapkan

                    </button>

                    <a href="{{ route('projects.index') }}"
                       class="bg-gray-200 hover:bg-gray-300
                              text-gray-700 px-5 py-2 rounded-lg">

                        Reset

                    </a>

                </div>

            </div>

        </form>

    </div>


    {{-- Jumlah Project --}}
    <div class="text-sm text-gray-500">

        Total {{ $projects->total() }} project ditemukan.

    </div>


    {{-- Daftar Project --}}
    <div class="grid grid-cols-1 md:grid-cols-2
                lg:grid-cols-3 gap-6">

        @forelse ($projects as $project)

            <div class="bg-white rounded-xl shadow-sm
                        border border-gray-100 overflow-hidden
                        flex flex-col hover:shadow-md transition">

                {{-- Thumbnail --}}
                @if ($project->thumbnail)

                    <img
                        src="{{ asset('storage/' . $project->thumbnail) }}"
                        alt="{{ $project->title }}"
                        class="w-full h-48 object-contain bg-gray-50"
                    >

                @else

                    <div class="w-full h-48 bg-gray-100
                                flex items-center justify-center
                                text-gray-400">

                        Belum ada thumbnail

                    </div>

                @endif


                {{-- Informasi Project --}}
                <div class="p-5 flex flex-col flex-1">

                    {{-- Status dan Kategori --}}
                    <div class="flex flex-wrap justify-between
                                items-center gap-2 mb-4">

                        @if ($project->status === 'published')

                            <span class="bg-green-100 text-green-700
                                         text-xs font-semibold
                                         px-3 py-1 rounded-full">

                                Published

                            </span>

                        @else

                            <span class="bg-yellow-100 text-yellow-700
                                         text-xs font-semibold
                                         px-3 py-1 rounded-full">

                                Draft

                            </span>

                        @endif

                        <span class="text-xs text-gray-500">

                            {{ $project->category?->name ?? 'Tanpa Kategori' }}

                        </span>

                    </div>


                    {{-- Judul --}}
                    <h2 class="text-xl font-bold text-gray-800
                               mb-2 break-words">

                        {{ $project->title }}

                    </h2>


                    {{-- Deskripsi --}}
                    <p class="text-gray-500 text-sm
                              mb-4 break-words">

                        {{ \Illuminate\Support\Str::limit(
                            $project->description ?? 'Tidak ada deskripsi.',
                            120
                        ) }}

                    </p>


                    {{-- Skills --}}
                    <div class="mb-5">

                        <p class="text-sm font-semibold
                                  text-gray-700 mb-2">

                            Skills

                        </p>

                        <div class="flex flex-wrap gap-2">

                            @forelse ($project->skills->unique('id') as $skill)

                                <span class="bg-indigo-100
                                             text-indigo-700
                                             text-xs font-medium
                                             px-3 py-1 rounded-full">

                                    {{ $skill->name }}

                                </span>

                            @empty

                                <span class="text-gray-400 text-sm">

                                    Belum ada skill

                                </span>

                            @endforelse

                        </div>

                    </div>


                    {{-- Tombol Aksi --}}
                    <div class="flex flex-wrap gap-2
                                mt-auto pt-4 border-t">

                        <a href="{{ route('projects.show', $project->id) }}"
                           class="bg-blue-600 hover:bg-blue-700
                                  text-white px-4 py-2
                                  rounded-lg text-sm">

                            Detail

                        </a>

                        <a href="{{ route('projects.edit', $project->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600
                                  text-white px-4 py-2
                                  rounded-lg text-sm">

                            Edit

                        </a>

                        <form
                            action="{{ route('projects.destroy', $project->id) }}"
                            method="POST"
                            onsubmit="return confirm('Pindahkan project ini ke Trash?')"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="bg-red-600 hover:bg-red-700
                                       text-white px-4 py-2
                                       rounded-lg text-sm">

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-span-full bg-white rounded-xl
                        shadow-sm p-12 text-center">

                <h3 class="text-lg font-semibold text-gray-700">

                    Project tidak ditemukan

                </h3>

                <p class="text-gray-500 mt-2 mb-6">

                    Tambahkan project baru atau ubah filter pencarian.

                </p>

                <a href="{{ route('projects.create') }}"
                   class="bg-indigo-600 hover:bg-indigo-700
                          text-white px-5 py-2 rounded-lg">

                    + Tambah Project

                </a>

            </div>

        @endforelse

    </div>


    {{-- Pagination --}}
    <div class="mt-6">

        {{ $projects->links() }}

    </div>

</div>

@endsection