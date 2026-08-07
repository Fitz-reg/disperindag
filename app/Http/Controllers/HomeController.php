<?php

namespace App\Http\Controllers;

use App\Models\{Agenda, Bidang, Company, Document, Documentation, Download, Kinerja, LaporanKinerja, Market, Pengumuman, Post, Price, RealisasiAnggaran, TargetKinerja, Regulasi, Slide, Video};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class HomeController extends Controller
{
    public function home()
    {
        $data =[
            'dinas'     => Company::first(),
            'slide'     => Slide::get(),
            'harga'     => Price::where('market_id', '=', 1)
                                ->leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->get(),
            'video'     => Video::orderBy('updated_at','desc')->first(),
            'berita'    => Post::orderBy('updated_at','desc')->limit(2)->get(),
            'kinerja'   => TargetKinerja::where('tahun','=',date('Y'))->get(),
            'realisasi' => RealisasiAnggaran::where('tahun','=',date('Y'))->get(),
            'galeri'    => Documentation::get(),
        ];
        // dd($data);
        return view('dashboard',$data);
    }

    public function berita()
    {
        $data=[
            'news'  => Post::orderBy('updated_at', 'desc')->paginate(3),
            'dinas' => Company::first(),
            'post'  => Post::inRandomOrder()->limit(3)->get(),
        ];
        return view('page.berita', $data);
    }
    public function view_berita(Post $post)
    {
        $data = [
            'news'  =>$post,
            'post'  => Post::inRandomOrder()->limit(3)->get(),
            'dinas' => Company::first(),
        ];
        return view('page.view-berita', $data);
    }

    public function sekretariat()
    {
        $data = [
            'dinas'             => Company::first(),
            'sekretariat'       => Bidang::where('slug','sekretariat')->first(),
            'subbagprogram'     => Bidang::where('slug','sub-bagian-program')->first(),
            'subbagkeuangan'    => Bidang::where('slug','sub-bagian-keuangan')->first(),
            'subbagumum'        => Bidang::where('slug','sub-bagian-umum-dan-kepegawaian')->first(),
        ];
        return view('page/sekretariat',$data);
    }
    public function perindustrian()
    {
        $data = [
            'dinas'               => Company::first(),
            'perindustrian'       => Bidang::where('slug','perindustrian')->first(),
            'seksiagroindustri'   => Bidang::where('slug','seksi-agro-industri-dan-hasil-hutan')->first(),
            'seksiindustrilogam'  => Bidang::where('slug','seksi-industri-logam-mesin-dan-kimia')->first(),
            'seksianekaindustri'  => Bidang::where('slug','seksi-aneka-industri')->first(),
        ];
        return view('page/perindustrian',$data);
    }
    public function perdagangan()
    {
        $data = [
            'dinas'                     => Company::first(),
            'perdagangan'               => Bidang::where('slug','perdagangan')->first(),
            'seksipengembanganusaha'    => Bidang::where('slug','seksi-pengembangan-usaha-perdagangan')->first(),
            'seksipengadaan'            => Bidang::where('slug','seksi-pengadaan-dan-penyaluran')->first(),
            'seksiperlindungankonsumen' => Bidang::where('slug','seksi-perlindungan-konsumen')->first(),
        ];
        return view('page/perdagangan',$data);
    }
    public function pengelolaan_pasar()
    {
        $data = [
            'dinas'                     => Company::first(),
            'pengelolaan_pasar' => Bidang::where('slug','pengelolaan-pasar')->first(),
            'seksiretribusi'    => Bidang::where('slug','seksi-retribusi-pasar')->first(),
            'seksikebersihan'   => Bidang::where('slug','seksi-kebersihan-dan-keamanan-pasar')->first(),
        ];
        return view('page/pengelolaan-pasar',$data);
    }
    public function kemetrologian()
    {
        $data = [
            'dinas'             => Company::first(),
            'kemetrologian'     => Bidang::where('slug','kemetrologian')->first(),
            'seksipelayanantera'    => Bidang::where('slug','seksi-pelayanan-tera-dan-tera-ulang')->first(),
            'seksistandarisasikemetrologian'            => Bidang::where('slug','seksi-standarisasi-kemetrologian')->first(),
            'seksipengawasan' => Bidang::where('slug','seksi-pengawasan')->first(),

        ];
        return view('page/kemetrologian',$data);
    }

    //-----------------------------------------------------------------PASAR ----------------------------------------------------------------------------------------
    public function pasar()
    {
        $data=[
            'dinas' => Company::first(),
        ];
        return view('/page/daftar-pasar',$data);
    }

    public function pasar_rangkasbitung()
    {
        $data=[
            'dinas'    => Company::first(),
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->where('name','Pasar Rangkasbitung')->take(1000)->get(),
            'pasar'    =>Market::where('name','Pasar Rangkasbitung')->first(),
        ];
        return view('/page/pasar-rangkasbitung',$data);
    }
    public function pasar_maja()
    {
        $data=[
            'dinas'    => Company::first(),
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->where('name','Pasar Maja')->take(1000)->get(),
            'pasar'    =>Market::where('name','Pasar Maja')->first(),
        ];
        return view('/page/pasar-maja',$data);
    }
    public function pasar_muncang()
    {
        $data=[
            'dinas'    => Company::first(),
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->where('name','Pasar Muncang')->take(500)->get(),
            'pasar'    =>Market::where('name','Pasar Muncang')->first(),
        ];
        return view('/page/pasar-muncang',$data);
    }
    public function pasar_sampay()
    {
        $data=[
            'dinas'    => Company::first(),
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->where('name','Pasar Sampay')->take(1000)->get(),
            'pasar'    =>Market::where('name','Pasar Sampay')->first(),
        ];
        return view('/page/pasar-sampay',$data);
    }
    public function pasar_banjarsari()
    {
        $data=[
            'dinas'    => Company::first(),
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->where('name','Pasar Banjarsari')->take(1000)->get(),
            'pasar'    =>Market::where('name','Pasar Banjarsari')->first(),
        ];
        return view('/page/pasar-banjarsari',$data);
    }
    public function pasar_malingping()
    {
        $data=[
            'dinas'    => Company::first(),
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->where('name','Pasar Malingping')->take(1000)->get(),
            'pasar'    =>Market::where('name','Pasar Malingping')->first(),
        ];
        return view('/page/pasar-malingping',$data);
    }
    public function pasar_bayah()
    {
        $data=[
            'dinas'    => Company::first(),
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->where('name','Pasar Bayah')->take(1000)->get(),
            'pasar'    =>Market::where('name','Pasar Bayah')->first(),
        ];
        return view('/page/pasar-bayah',$data);
    }
    public function pasar_citeras()
    {
        $data=[
            'dinas'    => Company::first(),
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->where('name','Pasar Citeras')->take(1000)->get(),
            'pasar'    =>Market::where('name','Pasar Citeras')->first(),
        ];
        return view('/page/pasar-citeras',$data);
    }



    //-------------------------------------------------------------------------------- document----------------------------------------------------------------------

    public function renja_2020()
    {
        return view('/e-Book-Renja-2020');
    }
    public function renja_2021()
    {
        return view('/e-Book-Renja-2021');
    }
    public function perubahan_renja_2020()
    {
        return view('/e-Book-Renja-Perubahan-2020');
    }

    public function download_files($slug)
    {
        $file='./assets/documents/document/'.$slug.'.pdf';
        return Response::download($file);
    }
    public function data_perdagangan()
    {
        $data=[
            'dinas' => Company::first(),
            'files' => Download::where('bidang','Perdagangan')->get()
        ];
        return view('/page/data-perdagangan',$data);
    }
    public function perdagangan_download($slug)
    {
        $file='./assets/documents/perdagangan/'.$slug.'.pdf';
        return Response::download($file);
    }
    public function data_perindustrian()
    {
        $data=[
            'dinas' => Company::first(),
            'files' => Download::where('bidang','Perindustrian')->get()
        ];
        return view('/page/data-perindustrian',$data);
    }
    public function perindustrian_download($slug)
    {
        $file='./assets/documents/perindustrian/'.$slug.'.pdf';
        return Response::download($file);
    }
    public function data_kemetrologian()
    {
        $data=[
            'dinas' => Company::first(),
            'files' => Download::where('bidang','Kemetrologian')->get()
        ];
        return view('/page/data-kemetrologian',$data);
    }
    public function kemetrologian_download($slug)
    {
        $file='./assets/documents/kemetrologian/'.$slug.'.pdf';
        return Response::download($file);
    }

    public function kinerja()
    {
        $data=[
            'dinas' => Company::first(),
            'files' => Kinerja::get()
        ];
        return view('/page/kinerja',$data);
    }
    public function kinerja_download($slug)
    {
        $file='./assets/documents/kinerja/'.$slug.'.pdf';
        return Response::download($file);
    }

    //------------------------------------------------------------------------------------------------------------------------------------------------------------------

    public function contact()
    {
        $data=[
            'dinas' => Company::first(),
        ];
        return view('/page/contact',$data);
    }

    public function dokumentasi()
    {
        $data=[
            'dinas' => Company::first(),
            'foto'   =>Documentation::get()
        ];
        return view('/page/gallery',$data);
    }

    public function pengumuman()
    {
        $data=[
            'dinas'         => Company::first(),
            'pengumuman'    =>  Pengumuman::first(),
        ];
        return view('/page/pengumuman',$data);
    }
    public function regulasi()
    {
        $data=[
            'dinas'     =>  Company::first(),
            'files'     =>  Regulasi::get(),
        ];
        return view('/page/regulasi',$data);
    }
    public function regulasi_view(Regulasi $regulasi)
    {
        $data=[
            'dinas'     =>  Company::first(),
            'regulasi'  =>  $regulasi,
        ];
        return view('/page/regulasi-view',$data);
    }
    public function regulasi_download($filename)
    {
        $file='assets/documents/regulasi/'.$filename.'.pdf';
        return Response::download($file);
    }
    public function agenda()
    {
        $data=[
            'dinas'     =>  Company::first(),
            'agenda'    =>  Agenda::get(),
        ];
        return view('/page/agenda',$data);
    }
}
