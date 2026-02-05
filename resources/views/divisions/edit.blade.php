<x-admin-layout>
    <h1 class="text-2xl font-bold mb-4">Edit User</h1>

    <form method="POST"
          action="{{ route('divisions.update', $division) }}"
          class="bg-white p-6 rounded shadow w-1/2">
        @csrf
        @method('PUT')

        <label class="block mb-2">Nama Division</label>
        <input type="text" name="name"
               value="{{ $division->name }}"
               class="w-full border p-2 rounded mb-4">

        <button class="bg-indigo-600 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</x-admin-layout>
