<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class BiodataMahasiswaController extends Controller{
    public function index(){
        $biodatamhs = DB::table('mahasiswa')->get();
        return view('indexmhs', ['biodatamhs'=>$biodatamhs]);
    }
    public function tambah(){
        return view('tambahmhs');
    }
    public function store(Request $request){
        DB::table('mahasiswa')->insert([
            'nama'=> $request->nama,
            'nim'=> $request->nim,
            'jurusan'=> $request->jurusan,
            'prodi'=> $request->prodi,
            'alamat'=> $request->alamat,
        ]);
        return redirect('/biodatamhs');
    }
    public function edit($id){
        $biodatamhs = DB::table('mahasiswa')->where('mahasiswa_id', $id)->get();

        return view('editmhs', ['biodatamhs'=>$biodatamhs]);
    }
    public function update(Request $request){
        DB::table('mahasiswa')->where('mahasiswa_id', $request->id)->update([
            'nama'=> $request->nama,
            'nim'=> $request->nim,
            'jurusan'=> $request->jurusan,
            'prodi'=> $request->prodi,
            'alamat'=> $request->alamat,
        ]);
        return redirect('/biodatamhs');
    }
    public function hapus($id){
        DB::table('mahasiswa')->where('mahasiswa_id', $id)->delete();
        return redirect('/biodatamhs');
    }
    public function laporan(){
        $biodatamhs = DB::table('mahasiswa')->get();
        return view('laporanmhs', ['biodatamhs'=>$biodatamhs]);
    }
}
?>