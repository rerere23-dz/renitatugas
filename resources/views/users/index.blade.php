<x-app-layout>

<x-slot name="title">
Manajemen Akun
</x-slot>

<div class="card">

    <div class="card-header d-flex justify-content-between">
        <h5>Daftar Akun</h5>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Tambah
        </a>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Divisi</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        {{ $user->division->name ?? '-' }}
                    </td>

                    <td>
                        <a href="{{ route('users.edit',$user) }}"
                           class="btn btn-sm btn-warning">
                           Edit
                        </a>

                        <form action="{{ route('users.destroy',$user) }}"
                              method="POST"
                              style="display:inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin hapus data?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Data belum ada
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

</x-app-layout>
