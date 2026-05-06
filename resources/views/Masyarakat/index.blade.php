@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title">Data Masyarakat</h4>
                  <div>
                    <a href="{{route('Masyarakat.create')}}"class="btn btn-primary">
                        Tambah Data
                    </a>
                  </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="table">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>Nomor KK</th>
                            <th>Nomor KTP</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Jenis Kelamin</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Masyarakat as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nomor_kk }}</td>
                                <td>{{ $item->nomor_ktp }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->jenis_kelamin }}</td>
                                <td>
                                    <div class="dropdown">
                                      <a class="btn dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Aksi
                                      </a>

                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="{{route('Masyarakat.edit', $item->id)}}">Edit</a></li>
                                       <li><button type="button" class="btn text-danger" data-bs-toggle="modal" data-bs-target="#ConfirmDeleteModal{{$item->id}}">
                                            Delete Data
                                         </button>
                                        </li>
                                       </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach($Masyarakat as $item )
        <!-- Modal -->
<div class="modal fade" id="ConfirmDeleteModal{{$item->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Lanjutkan Penghapusan Data</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Data akan terhapus secara permanen, Klik <b>Lanjutkan</b> untuk menghapus data</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         <form action="{{route('Masyarakat.destroy', $item->id)}}" method="POST">
            @csrf
            @method('DELETE')
        <button type="submit" class="btn btn-danger">Lanjutkan</button>
        </form>
      </div>
    </div>
  </div>
</div>
    @endforeach

@endsection


