<x-app-layout> 
    <x-slot name="title"> Manajemen Akun </x-slot> 
    <div class="card"> <div class="card-header d-flex justify-content-between"> 
        <h5>Daftar Divisi</h5> <a href="{{ route('divisions.create') }}" class="btn btn-primary"> 
            + Tambah </a> </div> <div class="card-body"> <table class="table table-bordered"> 
                <thead> <tr> <th>No</th> <th>Nama</th><th width="150">Aksi</th>
             </tr> </thead> <tbody> @foreach($divisions as $division) <tr> 
                <td>{{ $loop->iteration }}</td> <td>{{ $division->name }}</td> <td> 
                    <a href="{{ route('divisions.edit',$division) }}" 
                    class="btn btn-sm btn-warning"> Edit </a> <form action="{{ route('divisions.destroy',$division) }}" method="POST" style="display:inline"> @csrf @method('DELETE') 
                        <button class="btn btn-sm btn-danger"> Hapus </button> </form> </td> </tr> @endforeach </tbody> </table> </div> </div> </x-app-layout>