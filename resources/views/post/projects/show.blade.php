@extends('post.layouts.app')

@section('page-header', 'Detail Project')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Notifikasi --}}
    @if (session('success'))

        <div class="bg-green-100 text-green-800
                    border border-green-300
                    p-4 rounded-lg">

            {{ session('success') }}

        </div>

    @endif


    {{-- Informasi Project --}}
    <div class="bg-white rounded-xl shadow-sm
                border border-gray-100 p-6">

        {{-- Header --}}
        <div class="flex flex-wrap justify-between
                    items-center gap-4 mb-6">

            <h1 class="text-2xl font-bold text-gray-800 break-words">

                {{ $project->title }}

            </h1>

            @if ($project->status === 'published')

                <span class="bg-green-100 text-green-700
                             px-4 py-1 rounded-full
                             text-sm font-semibold">

                    Published

                </span>

            @else

                <span class="bg-yellow-100 text-yellow-700
                             px-4 py-1 rounded-full
                             text-sm font-semibold">

                    Draft

                </span>

            @endif

        </div>


        {{-- Thumbnail --}}
        @if ($project->thumbnail)

            <div class="mb-6">

                <img
                    src="{{ asset('storage/' . $project->thumbnail) }}"
                    alt="{{ $project->title }}"
                    class="w-full max-h-96 object-contain
                           bg-gray-50 rounded-xl border"
                >

            </div>

        @endif


        {{-- Deskripsi --}}
        <div class="mb-6">

            <h2 class="text-lg font-semibold
                       text-gray-800 mb-2">

                Deskripsi Project

            </h2>

            <p class="text-gray-600 leading-relaxed whitespace-pre-line break-words">{{ $project->description ?: 'Tidak ada deskripsi.' }}</p>

        </div>


        {{-- Informasi Tambahan --}}
        <div class="grid grid-cols-1 md:grid-cols-2
                    gap-6 border-t pt-6">

            {{-- Kategori --}}
            <div>

                <h3 class="font-semibold text-gray-800 mb-2">

                    Kategori Project

                </h3>

                <span class="inline-block bg-blue-100
                             text-blue-700 px-3 py-1
                             rounded-full text-sm">

                    {{ $project->category?->name ?? 'Tanpa Kategori' }}

                </span>

            </div>


            {{-- Skills --}}
            <div>

                <h3 class="font-semibold text-gray-800 mb-2">

                    Skills

                </h3>

                <div class="flex flex-wrap gap-2">

                    @forelse ($project->skills->unique('id') as $skill)

                        <span class="bg-indigo-100 text-indigo-700
                                     px-3 py-1 rounded-full text-sm">

                            {{ $skill->name }}

                        </span>

                    @empty

                        <span class="text-gray-500 text-sm">

                            Belum ada skill

                        </span>

                    @endforelse

                </div>

            </div>


            {{-- Tanggal Dibuat --}}
            <div>

                <h3 class="font-semibold text-gray-800 mb-2">

                    Tanggal Dibuat

                </h3>

                <p class="text-gray-600">

                    {{ $project->created_at?->format('d-m-Y H:i') ?? '-' }}

                </p>

            </div>


            {{-- Terakhir Diperbarui --}}
            <div>

                <h3 class="font-semibold text-gray-800 mb-2">

                    Terakhir Diperbarui

                </h3>

                <p class="text-gray-600">

                    {{ $project->updated_at?->format('d-m-Y H:i') ?? '-' }}

                </p>

            </div>

        </div>


        {{-- Tombol Aksi --}}
        <div class="flex flex-wrap gap-3 mt-6 pt-6 border-t">

            <a href="{{ route('projects.index') }}"
               class="bg-gray-500 hover:bg-gray-600
                      text-white px-5 py-2 rounded-lg">

                Kembali

            </a>

            <a href="{{ route('projects.edit', $project->id) }}"
               class="bg-yellow-500 hover:bg-yellow-600
                      text-white px-5 py-2 rounded-lg">

                Edit Project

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
                           text-white px-5 py-2 rounded-lg">

                    Hapus Project

                </button>

            </form>

        </div>

    </div>


    {{-- Gallery Project --}}
    <div class="bg-white rounded-xl shadow-sm
                border border-gray-100 p-6">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-xl font-bold text-gray-800">

                Gallery Project

            </h2>

            <span class="bg-indigo-100 text-indigo-700
                         px-3 py-1 rounded-full text-sm">

                {{ $project->images->count() }} Gambar

            </span>

        </div>


        {{-- Form Upload Gallery --}}
        <form
            action="{{ route('projects.gallery.store', $project->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="bg-gray-50 border border-gray-200
                   rounded-xl p-5 mb-6"
        >

            @csrf

            <label for="images"
                   class="block font-semibold text-gray-700 mb-3">

                Upload Gambar Gallery

            </label>

            <input
                type="file"
                id="images"
                name="images[]"
                accept="image/*"
                multiple
                required
                class="w-full border border-gray-300
                       bg-white rounded-lg p-3"
            >

            <p class="text-sm text-gray-500 mt-2">

                Anda dapat memilih beberapa gambar sekaligus.

            </p>

            @error('images')

                <p class="text-red-600 text-sm mt-2">

                    {{ $message }}

                </p>

            @enderror

            @error('images.*')

                <p class="text-red-600 text-sm mt-2">

                    {{ $message }}

                </p>

            @enderror

            <button
                type="submit"
                class="mt-4 bg-indigo-600 hover:bg-indigo-700
                       text-white px-5 py-2 rounded-lg">

                Upload Gambar

            </button>

        </form>


        {{-- Daftar Gambar --}}
        <div class="grid grid-cols-1 sm:grid-cols-2
                    lg:grid-cols-3 gap-5">

            @forelse ($project->images as $image)

                <div class="border border-gray-200
                            rounded-xl overflow-hidden">

                    {{-- Preview Gambar --}}
                    <a href="{{ asset('storage/' . $image->image) }}"
                       target="_blank"
                       rel="noopener noreferrer">

                        <img
                            src="{{ asset('storage/' . $image->image) }}"
                            alt="Gallery {{ $project->title }}"
                            class="w-full h-48 object-contain bg-gray-50"
                        >

                    </a>


                    {{-- Tombol Gallery --}}
                    <div class="flex justify-between
                                items-center p-3">

                        <a href="{{ asset('storage/' . $image->image) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="text-blue-600 hover:underline text-sm">

                            Lihat Gambar

                        </a>

                        <form
                            action="{{ route('projects.gallery.destroy', [$project->id, $image->id]) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus gambar ini secara permanen?')"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="bg-red-600 hover:bg-red-700
                                       text-white px-3 py-1
                                       rounded-lg text-sm">

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="col-span-full text-center
                            py-10 bg-gray-50 rounded-xl">

                    <p class="text-gray-500">

                        Belum ada gambar gallery.

                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection