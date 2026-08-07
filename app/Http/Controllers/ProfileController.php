<?php

namespace App\Http\Controllers;

use App\Models\{Company, Layanan, Renja, Rensra, Sejarah_singkat, Struktur_organisasi, Tupoksi, Visi_misi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ProfileController extends Controller
{
    public function visi_misi()
    {
        $data=[
            'visi_misi' => Visi_misi::first(),
            'dinas' => Company::first(),

        ];
        return view('profile.visi-misi',$data);
    }
    public function sejarah()
    {
        $data=[
            'histori' => Sejarah_singkat::first(),
            'dinas' => Company::first(),
        ];
        return view('profile.sejarah-singkat',$data);
    }
    public function tupoksi()
    {
        $data=[
            'tupoksi' => Tupoksi::first(),
            'dinas' => Company::first(),
        ];
        return view('profile.tupoksi',$data);
    }
    public function struktur()
    {
        $data=[
            'struktur' => Struktur_organisasi::first(),
            'dinas' => Company::first(),
        ];
        return view('profile.struktur-organisasi',$data);
    }
    public function rensra()
    {
        $data=[
            'rensra' => Rensra::first(),
            'dinas' => Company::first(),
        ];
        return view('profile.rensra',$data);
    }
    public function rensra_download($dokumen)
    {
        $file='assets/documents/'.$dokumen;
        return Response::download($file);
    }
    public function renja()
    {
        $data=[
            'renja' => Renja::first(),
            'dinas' => Company::first(),
        ];
        return view('profile.renja',$data);
    }
    public function renja_download($dokumen)
    {
        $file='assets/documents/'.$dokumen;
        return Response::download($file);
    }
    public function layanan()
    {
        $data=[
            'layanan' => Layanan::first(),
            'dinas' => Company::first(),
        ];
        return view('profile.layanan',$data);
    }
}
