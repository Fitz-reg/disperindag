<?php

namespace App\Http\Controllers;

use App\Models\{Bidang};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Storage};
use Illuminate\Support\Str;

class BidangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function sekretariat()
    {
        $data = [
            'sekretariat'       => Bidang::where('slug','sekretariat')->first(),
            'subbagprogram'     => Bidang::where('slug','sub-bagian-program')->first(),
            'subbagkeuangan'    => Bidang::where('slug','sub-bagian-keuangan')->first(),
            'subbagumum'        => Bidang::where('slug','sub-bagian-umum-dan-kepegawaian')->first(),
        ];
        return view('/adminpanel/bidang/sekretariat', $data);
    }

    public function sekretariat_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/sekretariat');
    }
    public function subbagprogram_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/sekretariat');
    }
    public function subbagkeuangan_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/sekretariat');
    }
    public function subbagumum_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/sekretariat');
    }

    public function perindustrian()
    {
        $data = [
            'perindustrian'       => Bidang::where('slug','perindustrian')->first(),
            'seksiagroindustri'   => Bidang::where('slug','seksi-agro-industri-dan-hasil-hutan')->first(),
            'seksiindustrilogam'  => Bidang::where('slug','seksi-industri-logam-mesin-dan-kimia')->first(),
            'seksianekaindustri'  => Bidang::where('slug','seksi-aneka-industri')->first(),
        ];
         return view('/adminpanel/bidang/perindustrian', $data);
    }

    public function perindustrian_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/perindustrian');
    }
    public function seksiagroindustri_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/perindustrian');
    }
    public function seksiindustrilogam_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/perindustrian');
    }
    public function seksianekaindustri_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/perindustrian');
    }

    public function perdagangan()
    {
        $data = [
            'perdagangan'               => Bidang::where('slug','perdagangan')->first(),
            'seksipengembanganusaha'    => Bidang::where('slug','seksi-pengembangan-usaha-perdagangan')->first(),
            'seksipengadaan'            => Bidang::where('slug','seksi-pengadaan-dan-penyaluran')->first(),
            'seksiperlindungankonsumen' => Bidang::where('slug','seksi-perlindungan-konsumen')->first(),
        ];
        return view('/adminpanel/bidang/perdagangan', $data);
    }

    public function perdagangan_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/perdagangan');
    }
    public function seksipengembanganusaha_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/perdagangan');
    }
    public function seksipengadaan_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/perdagangan');
    }
    public function seksiperlindungankonsumen_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/perdagangan');
    }

    public function pengelolaan_pasar()
    {
        $data = [
            'pengelolaan_pasar' => Bidang::where('slug','pengelolaan-pasar')->first(),
            'seksiretribusi'    => Bidang::where('slug','seksi-retribusi-pasar')->first(),
            'seksikebersihan'   => Bidang::where('slug','seksi-kebersihan-dan-keamanan-pasar')->first(),

        ];
        return view('/adminpanel/bidang/pengelolaan-pasar', $data);
    }

    public function pengelolaan_pasar_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/pengelolaan-pasar');
    }
    public function seksiretribusi_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/pengelolaan-pasar');
    }
    public function seksikebersihan_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/pengelolaan-pasar');
    }

    public function kemetrologian()
    {
        $data = [
            'kemetrologian'     => Bidang::where('slug','kemetrologian')->first(),
            'seksipelayanantera'    => Bidang::where('slug','seksi-pelayanan-tera-dan-tera-ulang')->first(),
            'seksistandarisasikemetrologian'            => Bidang::where('slug','seksi-standarisasi-kemetrologian')->first(),
            'seksipengawasan' => Bidang::where('slug','seksi-pengawasan')->first(),
        ];
        return view('/adminpanel/bidang/kemetrologian', $data);
    }

    public function kemetrologian_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/kemetrologian');
    }

    public function seksipelayanantera_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/kemetrologian');
    }
    public function seksistandarisasikemetrologian_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/kemetrologian');
    }
    public function seksipengawasan_update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'tugas'     => 'required',
            ]);
        $attr = $request->all();
        $attr['slug']=Str::slug($bidang->nama_bidang);
        $bidang->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/bidang/kemetrologian');
    }
}
