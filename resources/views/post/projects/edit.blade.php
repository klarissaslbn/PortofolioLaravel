@extends('post.layouts.app')

@section('page-header', 'Edit Project')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">

    <h1 class="text-2xl font-bold mb-6">
        Edit Project
    </h1>

    <!-- Pesan Error -->
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Edit Project -->
    <form action="{{ route('projects.update', $project->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Judul Project -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Judul Project
            </label>

            <input
                type="text"
                name="title"
                value="{{ old('title', $project->title) }}"
                class="w-full border rounded p-2"
                placeholder="Masukkan judul project"
                required
            >

            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Deskripsi
            </label>

            <textarea
                name="description"
                rows="4"
                class="w-full border rounded p-2"
                placeholder="Masukkan deskripsi project"
            >{{ old('description', $project->description) }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


    <!-- Status Project -->
    <div class="mb-4">
        <label class="block font-semibold mb-2">
            Status Project
        </label>

        <select
            name="status"
            class="w-full border rounded p-2"
            required
        >
            <option value="draft"
                {{ old('status', $project->status) == 'draft' ? 'selected' : '' }}>
                Draft
            </option>

            <option value="published"
                {{ old('status', $project->status) == 'published' ? 'selected' : '' }}>
                Published
            </option>
        </select>

        @error('status')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kategori dan Skills --}}
    @include('post.projects._form-relasi')


        <!-- Thumbnail Saat Ini -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Thumbnail Saat Ini
            </label>

            @if ($project->thumbnail)
                <img
                    src="{{ asset('storage/' . $project->thumbnail) }}"
                    alt="Thumbnail Project"
                    class="w-48 rounded mb-3"
                >
            @else
                <p class="text-gray-500">Belum ada thumbnail.</p>
            @endif
        </div>

        <!-- Upload Thumbnail Baru -->
        <div class="mb-6">
            <label for="thumbnail" class="block font-semibold mb-2">
                Ganti Thumbnail
            </label>

            <input
                type="file"
                name="thumbnail"
                id="thumbnail"
                accept="image/jpeg,image/png,image/webp"
                class="w-full border rounded p-2"
            >

            @error('thumbnail')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <p class="text-sm text-gray-500 mt-1">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                Kosongkan jika tidak ingin mengganti thumbnail.
            </p>
        </div>

        <!-- Tombol -->
        <div class="flex gap-3">
            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan Perubahan
            </button>

            <a
                href="{{ route('projects.index') }}"
                class="bg-gray-500 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
