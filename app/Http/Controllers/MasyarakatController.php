<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use Illuminate\Http\Request;


class MasyarakatController extends Controller
{
    public function index()
    {
    $Masyarakat = Masyarakat::all();    
    // dd($Masyarakat?->toArray());
    return view('Masyarakat.index', compact('Masyarakat'));
    // $masyarakat= Masyarakat::where ('jenis_kelamin', 'Laki-laki')->get();
    }

     public function create()
    {   
    return view('Masyarakat.create');
    }

    public function show(Masyarakat $masyarakat): Masyarakat
    {
      $masyarakat = Masyarakat::with('keluhans')->where('id',
          $masyarakat->id)->first();

      $keluhan = Keluhan::with('pelapor')->where('masyarakat_id', 
          $masyarakat->id)->first();
    }

     public function store(Request $request)
    {
    $request->validate([
     'nomor_kk'=>'required',
     'nomor_ktp'=>'required',
     'nama'=>'required',
     'alamat'=>'required',
     'jenis_kelamin'=>'required|in:laki-laki,perempuan',
    ],[
      'nomor_kk.required'=>'Nomor KK harus diisi',
      'nomor_ktp.required'=>'Nomor KTP harus diisi',
      'nama.required'=>'Nama harus diisi',
      'alamat.required'=>'Alamat harus diisi',  
      'jenis_kelamin.required'=>'Jenis Kelamin harus diisi',  
    ]);

    Masyarakat::create([
        'nomor_kk' => $request->nomor_kk,
        'nomor_ktp' => $request->nomor_ktp,
        'nama' => $request->nama,
        'alamat' => $request->alamat,
        'jenis_kelamin' => $request->jenis_kelamin,
    ]);

    return redirect()->route('Masyarakat.index');
    }

    public function edit(String $id){
        $Masyarakat = Masyarakat::find($id);
        return view('Masyarakat.edit', compact('Masyarakat'));
    }

    public function update(Request $request, Masyarakat $Masyarakat){
     $request->validate([
     'nomor_kk'=>'required|numeric|unique:Masyarakats,nomor_kk,'.$Masyarakat->id,
     'nomor_ktp'=>'required',
     'nama'=>'required',
     'alamat'=>'required',
     'jenis_kelamin'=>'required|in:laki-laki,perempuan',
],[
      'nomor_kk.required'=>'Nomor KK harus diisi',
      'nomor_ktp.required'=>'Nomor KTP harus diisi',
      'nama.required'=>'Nama harus diisi',
      'alamat.required'=>'Alamat harus diisi',  
      'jenis_kelamin.required'=>'Jenis Kelamin harus diisi', 
    ]);

    $Masyarakat->update($request->all());
    return redirect()->route('Masyarakat.index');

  }
  public function destroy(String $id){
    Masyarakat::destroy($id);
    return redirect()->route('Masyarakat.index')->with('success','Data berhasil dihapus');
  }
}


