@extends('post.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold mb-6">
        Pesan Masuk
    </h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="w-full text-left border-collapse">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 border">No</th>
                    <th class="p-3 border">Nama</th>
                    <th class="p-3 border">Email</th>
                    <th class="p-3 border">Subject</th>
                    <th class="p-3 border">Pesan</th>
                    <th class="p-3 border">Status</th>
                    <th class="p-3 border">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($contacts as $contact)
                    <tr>
                        <td class="p-3 border">
                            {{ $loop->iteration + ($contacts->currentPage() - 1) * $contacts->perPage() }}
                        </td>

                        <td class="p-3 border">
                            {{ $contact->name }}
                        </td>

                        <td class="p-3 border">
                            {{ $contact->email }}
                        </td>

                        <td class="p-3 border">
                            {{ $contact->subject ?? '-' }}
                        </td>

                        <td class="p-3 border">
                            {{ $contact->message }}
                        </td>

                        <td class="p-3 border">
                            {{ $contact->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                        </td>

                        <td class="p-3 border">
                            {{ $contact->created_at->format('d-m-Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center">
                            Belum ada pesan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-4">
        {{ $contacts->links() }}
    </div>

</div>
@endsection