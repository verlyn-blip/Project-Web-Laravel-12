@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title">Form Data Masyarakat</h4>
                  <div>
                    <a href="{{route('Masyarakat.index')}}">Kembali</a>
                  </div>
            </div>
            <div class="card-body">
                <form action="{{ route('Masyarakat.update', $Masyarakat->id ) }}" method="POST">
                   @csrf
                   @method('PUT')
                    <div class="form-group my-3">
                        <label for="nomor_kk">Nomor KK</label>
                        <input type="text" name="nomor_kk" id="nomor_kk"
                            class="form-control @error('nomor_kk')
                            is-invalid @enderror" 
                            value="{{$Masyarakat->nomor_kk}} "autofocus>
                        @error('nomor_kk')
                          <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group my-3">
                        <label for="nomor_ktp">Nomor KTP</label>
                        <input type="text" name="nomor_ktp" id="nomor_ktp" 
                        class="form-control @error('nomor_ktp')
                            is-invalid @enderror" 
                            value="{{$Masyarakat->nomor_ktp}} "autofocus>
                        @error('nomor_kk')
                          <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group my-3">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" id="nama" 
                        class="form-control @error('nama')
                            is-invalid @enderror" 
                            value="{{$Masyarakat->nama}} "autofocus>
                        @error('nama')
                          <small class="text-danger">{{ $message }}</small>
                        @enderror 
                    </div>           
                    <div class="form-group my-3">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" cols="30" rows="10"
                             class="form-control @error('alamat') is-invalid @enderror"
                             autofocus>{{ $Masyarakat->alamat }}</textarea>
                        @error('alamat')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group my-3">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin"
                              class="form-control @error('jenis_kelamin') is-invalid @enderror">
                              <option value="">Pilih Jenis Kelamin</option>
                              <option value="perempuan" {{ $Masyarakat->jenis_kelamin == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                              <option value="laki-laki"{{  $Masyarakat->jenis_kelamin == 'laki-laki' ? 'selected' : '' }}> Laki-Laki</option>
                        </select>
                        @error('jenis_kelamin')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="my-3 d-flex justify-content-end">
                        <button class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </card>
        </div>
    </div>

@endsection


