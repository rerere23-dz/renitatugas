<x-app-layout>

    <x-slot name="title">
        Data Peminjaman
    </x-slot>

    <div class="bg-white p-6 rounded shadow">

        <div class="flex justify-between mb-4">
            <h2 class="text-lg font-semibold">Borrowing List</h2>

            <a href="{{ route('borrowings.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                + Pinjam Barang
            </a>
        </div>

        {{-- table borrowing --}}
    </div>

</x-app-layout>
