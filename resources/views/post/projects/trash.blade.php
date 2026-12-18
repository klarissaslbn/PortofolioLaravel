@extends('post.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">

    <h1 class="text-2xl font-bold mb-6">
        Trash Project
    </h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('projects.index') }}"
       class="inline-block px-4 py-2 bg-gray-500 text-white rounded mb-5">
        Kembali ke Projects
    </a>

    @forelse ($projects as $project)

        <div class="bg-white shadow rounded-lg p-5 mb-4">

            <h2 class="text-lg font-semibold mb-2">
                {{ $project->title }}
            </h2>

            <p class="text-gray-600 mb-4">
                {{ $project->description }}
            </p>

            <div class="flex gap-3">

                <form action="{{ route('projects.restore', $project->id) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded">
                        Restore
                    </button>
                </form>

                <form action="{{ route('projects.forceDelete', $project->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus permanen project ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded">
                        Hapus Permanen
                    </button>
                </form>

            </div>
        </div>

    @empty

        <p class="text-gray-500">
            Tidak ada project di Trash.
        </p>

    @endforelse

</div>
@endsection
