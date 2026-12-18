<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Profile Saya
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm rounded-lg">

                <h1 class="text-2xl font-bold mb-4">
                    Informasi Pengguna
                </h1>

                <p class="mb-2">
                    <strong>Nama:</strong>
                    {{ Auth::user()->name }}
                </p>

                <p class="mb-2">
                    <strong>Email:</strong>
                    {{ Auth::user()->email }}
                </p>

            </div>

        </div>
    </div>

</x-app-layout>