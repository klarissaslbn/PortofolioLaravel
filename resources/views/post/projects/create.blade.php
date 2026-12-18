@extends('post.layouts.app')

@section('page-header', 'Tambah Project')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">

    <h1 class="text-2xl font-bold mb-6">
        Tambah Project
    </h1>

    {{-- Pesan Error --}}
    @if ($errors->any())

        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">

            <ul class="list-disc list-inside">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- Form Tambah Project --}}
    <form action="{{ route('projects.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf


        {{-- Judul Project --}}
        <div class="mb-5">

            <label for="title"
                   class="block font-semibold mb-2">

                Judul Project

            </label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="Masukkan judul project"
                maxlength="200"
                required
                class="w-full border border-gray-300
                       rounded-lg px-4 py-2
                       focus:border-indigo-500
                       focus:ring-indigo-500"
            >

            @error('title')

                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>

            @enderror

        </div>


        {{-- Deskripsi Project --}}
        <div class="mb-5">

            <label for="description"
                   class="block font-semibold mb-2">

                Deskripsi

            </label>

            <textarea
                id="description"
                name="description"
                rows="5"
                required
                placeholder="Masukkan deskripsi project"
                class="w-full border border-gray-300
                       rounded-lg px-4 py-2
                       focus:border-indigo-500
                       focus:ring-indigo-500"
            >{{ old('description') }}</textarea>

            @error('description')

                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>

            @enderror

        </div>


        {{-- Status Project --}}
        <div class="mb-5">

            <label for="status"
                   class="block font-semibold mb-2">

                Status Project

            </label>

            <select
                id="status"
                name="status"
                required
                class="w-full border border-gray-300
                       rounded-lg px-4 py-2
                       focus:border-indigo-500
                       focus:ring-indigo-500"
            >

                <option value="draft"
                    @selected(old('status', 'draft') === 'draft')>

                    Draft

                </option>

                <option value="published"
                    @selected(old('status') === 'published')>

                    Published

                </option>

            </select>

            <p class="text-gray-500 text-sm mt-2">

                Draft tidak ditampilkan pada API publik.
                Published dapat diakses melalui API publik.

            </p>

            @error('status')

                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>

            @enderror

        </div>

        {{-- Kategori dan Skills --}}
        @include('post.projects._form-relasi')


        {{-- Thumbnail Project --}}
        <div class="mb-6">

            <label for="thumbnail"
                   class="block font-semibold mb-2">

                Thumbnail Project

            </label>

            <input
                type="file"
                id="thumbnail"
                name="thumbnail"
                accept=".jpg,.jpeg,.png,.webp"
                class="w-full border border-gray-300
                       rounded-lg p-3"
            >

            <p class="text-gray-500 text-sm mt-2">

                Format JPG, JPEG, PNG, atau WEBP.
                Maksimal 2 MB. Minimal 400 × 300 piksel.

            </p>

            @error('thumbnail')

                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>

            @enderror

        </div>


        {{-- Tombol Aksi --}}
        <div class="flex flex-wrap gap-3">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700
                       text-white px-5 py-2
                       rounded-lg transition"
            >

                Simpan Project

            </button>

            <a href="{{ route('projects.index') }}"
               class="bg-gray-500 hover:bg-gray-600
                      text-white px-5 py-2
                      rounded-lg transition">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection