<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Contact Us
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Nama</label>
                        <input type="text" name="name"
                            value="{{ old('name') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('name')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('email')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Subject</label>
                        <input type="text" name="subject"
                            value="{{ old('subject') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('subject')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Pesan</label>
                        <textarea name="message" rows="5"
                            class="w-full border-gray-300 rounded-md shadow-sm">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700">
                        Kirim Pesan
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>