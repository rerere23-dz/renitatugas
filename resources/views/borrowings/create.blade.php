<x-admin-layout>
    <h1 class="text-2xl font-bold mb-6">📦 Form Peminjaman Barang</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('borrowings.store') }}"
          class="bg-white p-6 rounded shadow max-w-xl">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 font-semibold">User</label>
            <select name="user_id" class="w-full border rounded p-2">
                @foreach($users as $user)
                    <option value="{{ $user->id }}">
                        {{ $user->name }} ({{ $user->division->name ?? '-' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Barang</label>
            <select name="inventory_id" class="w-full border rounded p-2">
                @foreach($inventories as $inventory)
                    <option value="{{ $inventory->id }}">
                        {{ $inventory->name }} (Stok: {{ $inventory->stock }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Jumlah</label>
            <input type="number"
                   name="quantity"
                   min="1"
                   class="w-full border rounded p-2"
                   required>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('borrowings.index') }}"
               class="px-4 py-2 border rounded hover:bg-gray-100">
                Batal
            </a>

            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Simpan
            </button>
        </div>
    </form>
</x-admin-layout>
