<?php

namespace App\Http\Controllers;

use App\Models\{Agenda, Document, Documentation, Download, Kinerja, LaporanKinerja, Pengumuman, RealisasiAnggaran, TargetKinerja, Regulasi, Video};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Storage};
use Illuminate\Support\Str;

class DataController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function data_perdagangan()
    {
        $data=[
            'files' => Download::where('bidang','=','Perdagangan')->get(),
        ];
        return view('/adminpanel/informasi/data/perdagangan',$data);
    }

    public function perdagangan_upload()
    {
        return view('/adminpanel/informasi/data/perdagangan-upload');
    }
    public function perdagangan_store(Request $request, Download $download)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'required|mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        $path = $request->file('filename')->storeAs('/assets/documents/perdagangan',Str::slug($request->deskripsi).'.pdf');
        $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        $attr['slug'] = Str::slug($request->deskripsi);
        $download->create($attr);
        return redirect('/adminpanel/data/perdagangan');
    }
    public function perdagangan_edit(Download $download)
    {
        return view('/adminpanel/informasi/data/perdagangan-edit', compact('download'));
    }
    public function perdagangan_update(Request $request, Download $download)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        if(request()->file('filename')){
            Storage::delete('/assets/documents/perdagangan/'.$download->filename);
            $path = $request->file('filename')->storeAs('/assets/documents/perdagangan',Str::slug($request->deskripsi).'.pdf');
            $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        } else {
            $file = $download->filename;
        }
        $attr['slug'] = Str::slug($request->deskripsi);
        $download->update($attr);
        return redirect('/adminpanel/data/perdagangan');
    }
    public function perdagangan_delete(Download $download){
        Storage::delete('/assets/documents/perdagangan/'.$download->filename);
        $download->delete();
        return redirect('/adminpanel/data/perdagangan');
    }


    public function data_perindustrian()
    {
        $data=[
            'files' => Download::where('bidang','=','Perindustrian')->get(),
        ];
        return view('/adminpanel/informasi/data/perindustrian',$data);
    }

    public function perindustrian_upload()
    {
        return view('/adminpanel/informasi/data/perindustrian-upload');
    }
    public function perindustrian_store(Request $request, Download $download)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'required|mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        $path = $request->file('filename')->storeAs('/assets/documents/perindustrian',Str::slug($request->deskripsi).'.pdf');
        $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        $attr['slug'] = Str::slug($request->deskripsi);
        $download->create($attr);
        return redirect('/adminpanel/data/perindustrian');
    }
    public function perindustrian_edit(Download $download)
    {
        return view('/adminpanel/informasi/data/perindustrian-edit', compact('download'));
    }
    public function perindustrian_update(Request $request, Download $download)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        if(request()->file('filename')){
            Storage::delete('/assets/documents/perindustrian/'.$download->filename);
            $path = $request->file('filename')->storeAs('/assets/documents/perindustrian',Str::slug($request->deskripsi).'.pdf');
            $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        } else {

            $file = $download->filename;

        }

        $attr['slug'] = Str::slug($request->deskripsi);
        $download->update($attr);
        return redirect('/adminpanel/data/perindustrian');
    }

    public function perindustrian_delete(Download $download){
        Storage::delete('/assets/documents/perindustrian/'.$download->filename);
        $download->delete();
        return redirect('/adminpanel/data/perindustrian');
    }

    public function data_kemetrologian()
    {
        $data=[
            'files' => Download::where('bidang','=','Kemetrologian')->get(),
        ];
        return view('/adminpanel/informasi/data/kemetrologian',$data);
    }

    public function kemetrologian_upload()
    {
        return view('/adminpanel/informasi/data/kemetrologian-upload');
    }
    public function kemetrologian_store(Request $request, Download $download)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'required|mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        $path = $request->file('filename')->storeAs('/assets/documents/kemetrologian',Str::slug($request->deskripsi).'.pdf');
        $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        $attr['slug'] = Str::slug($request->deskripsi);
        $download->create($attr);
        return redirect('/adminpanel/data/kemetrologian');
    }
    public function kemetrologian_edit(Download $download)
    {
        return view('/adminpanel/informasi/data/kemetrologian-edit', compact('download'));
    }
    public function kemetrologian_update(Request $request, Download $download)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        if(request()->file('filename')){
            Storage::delete('/assets/documents/kemetrologian/'.$download->filename);
            $path = $request->file('filename')->storeAs('/assets/documents/kemetrologian',Str::slug($request->deskripsi).'.pdf');
            $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        } else {
            $file = $download->filename;
        }
        $attr['slug'] = Str::slug($request->deskripsi);
        $download->update($attr);
        return redirect('/adminpanel/data/kemetrologian');
    }

    public function kemetrologian_delete(Download $download){
        Storage::delete('/assets/documents/kemetrologian/'.$download->filename);
        $download->delete();
        return redirect('/adminpanel/data/kemetrologian');
    }

    //-----------------------------------------------------------------------------------------------------------------------------------------
    public function data_kinerja()
    {
        $data=[
            'files' => Kinerja::get(),
        ];
        return view('/adminpanel/informasi/data/kinerja',$data);
    }

    public function kinerja_upload()
    {
        return view('/adminpanel/informasi/data/kinerja-upload');
    }
    public function kinerja_store(Request $request, Kinerja $kinerja)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'required|mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        $path = $request->file('filename')->storeAs('/assets/documents/kinerja',Str::slug($request->deskripsi).'.pdf');
        $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        $attr['slug'] = Str::slug($request->deskripsi);
        $kinerja->create($attr);
        return redirect('/adminpanel/data/kinerja');
    }
    public function kinerja_edit(Kinerja $kinerja)
    {
        return view('/adminpanel/informasi/data/kinerja-edit', compact('kinerja'));
    }
    public function kinerja_update(Request $request, Kinerja $kinerja)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        if(request()->file('filename')){
            Storage::delete('/assets/documents/kinerja/'.$kinerja->filename);
            $path = $request->file('filename')->storeAs('/assets/documents/kinerja',Str::slug($request->deskripsi).'.pdf');
            $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        } else {
            $file = $kinerja->filename;
        }
        $attr['slug'] = Str::slug($request->deskripsi);
        $kinerja->update($attr);
        return redirect('/adminpanel/data/kinerja');
    }

    public function kinerja_delete(Kinerja $kinerja){
        Storage::delete('/assets/documents/kinerja/'.$kinerja->filename);
        $kinerja->delete();
        return redirect('/adminpanel/data/kinerja');
    }

    //-----------------------------------------------------------------------------------------------------------------------------------------
    public function data_regulasi()
    {
        $data=[
            'files' => Regulasi::get(),
        ];
        return view('/adminpanel/informasi/data/regulasi',$data);
    }

    public function regulasi_upload()
    {
        return view('/adminpanel/informasi/data/regulasi-upload');
    }
    public function regulasi_store(Request $request, Regulasi $regulasi)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'required|mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        $path = $request->file('filename')->storeAs('/assets/documents/regulasi',Str::slug($request->deskripsi).'.pdf');
        $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        $attr['slug'] = Str::slug($request->deskripsi);
        $regulasi->create($attr);
        return redirect('/adminpanel/data/regulasi');
    }
    public function regulasi_edit(Regulasi $regulasi)
    {
        return view('/adminpanel/informasi/data/regulasi-edit', compact('regulasi'));
    }
    public function regulasi_update(Request $request, Regulasi $regulasi)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        if(request()->file('filename')){
            Storage::delete('/assets/documents/regulasi/'.$regulasi->filename);
            $path = $request->file('filename')->storeAs('/assets/documents/regulasi',Str::slug($request->deskripsi).'.pdf');
            $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        } else {
            $file = $regulasi->filename;
        }
        $attr['slug'] = Str::slug($request->deskripsi);
        $regulasi->update($attr);
        return redirect('/adminpanel/data/regulasi');
    }

    public function regulasi_delete(Regulasi $regulasi){
        Storage::delete('/assets/documents/regulasi/'.$regulasi->filename);
        $regulasi->delete();
        return redirect('/adminpanel/data/regulasi');
    }

    public function pengumuman()
    {
        $data = [
            'pengumuman'    =>  Pengumuman::first(),
        ];
        return view('/adminpanel/informasi/data/pengumuman',$data);
    }
    public function pengumuman_edit(Pengumuman $pengumuman)
    {
        return view('/adminpanel/informasi/data/pengumuman-edit',compact('pengumuman'));
    }
    public function pengumuman_update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'gambar'    => 'image|mimes:jpeg,png,jpg,svg',
            ]);
        if(request()->file('gambar')){
            Storage::delete($pengumuman->gambar);
            $picture = request()->file('gambar')->store("/assets/images/pengumuman");
        } else {
            $picture = $pengumuman->gambar;
        }
        $attr = $request->all();
        $attr['gambar']=$picture;
        $attr['slug'] = Str::slug($request->id);
        $pengumuman->update($attr);
        return redirect('/adminpanel/data/pengumuman');
;
    }

    //----------------------------------------------------------------------------------------------------------------
    public function documentation()
    {
        $data = [
            'documentation'    =>  Documentation::get(),
        ];
        return view('/adminpanel/informasi/dokumentasi/documentation',$data);
    }
    public function documentation_create()
    {
        return view('/adminpanel/informasi/dokumentasi/documentation-create');
    }
    public function documentation_store(Request $request, Documentation $documentation)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'gambar'    => 'image|mimes:jpeg,png,jpg,svg',
            ]);
        $attr = $request->all();
        $picture = request()->file('gambar')->store("/assets/images/documentation");
        $attr['gambar']=$picture;
        $attr['slug']=Str::slug($request->deskripsi);
        $documentation::create($attr);

        return redirect('/adminpanel/data/documentation');
    }

    public function documentation_edit(Documentation $documentation)
    {
        return view('/adminpanel/informasi/dokumentasi/documentation-edit',compact('documentation'));
    }

    public function documentation_update(Request $request, Documentation $documentation)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'gambar'    => 'image|mimes:jpeg,png,jpg,svg',
            ]);

        if(request()->file('gambar')){
            Storage::delete($documentation->gambar);
            $gambar = request()->file('gambar')->store("/assets/images/documentation");
        } else {
            $gambar = $documentation->gambar;
        }
        $attr = $request->all();
        $attr['gambar']=$gambar;
        $attr['slug'] = Str::slug($request->deskripsi);
        $documentation->update($attr);
        return redirect('/adminpanel/data/documentation');
    }

    public function documentation_delete(Documentation $documentation){
        Storage::delete($documentation->gambar);
        $documentation->delete();
        return redirect('/adminpanel/data/documentation');
    }

    public function data_document()
    {
        $data=[
            'doc'   =>  Document::get(),
        ];
        return view('/adminpanel/document/document-data', $data);
    }

    public function document_upload()
    {
        return view('/adminpanel/document/document-create');
    }

    public function document_store(Request $request, Document $document)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'required|mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        $path = $request->file('filename')->storeAs('/assets/documents/document',Str::slug($request->deskripsi).'.pdf');
        $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        $attr['slug'] = Str::slug($request->deskripsi);
        $document->create($attr);
        return redirect('/adminpanel/e-doc');
    }

    public function document_edit(Document $document)
    {
        return view('/adminpanel/document/document-edit', compact('document'));
    }
    public function document_update(Request $request, Document $document)
    {
        $request->validate([
            'deskripsi' => 'required|min:4',
            'filename'  => 'mimetypes:application/pdf'
            ]);
        $attr = $request->all();
        if(request()->file('filename')){
            Storage::delete('/assets/documents/document/'.$document->filename);
            $path = $request->file('filename')->storeAs('/assets/documents/document',Str::slug($request->deskripsi).'.pdf');
            $attr['filename']=Str::slug($request->deskripsi).'.pdf';
        } else {
            $file = $document->filename;
        }
        $attr['slug'] = Str::slug($request->deskripsi);
        $document->update($attr);
        session()->flash('success','Dokumen sudah diupdate');
        return redirect('/adminpanel/e-doc');
    }

    public function document_delete(Document $document){
        Storage::delete('/assets/documents/document/'.$document->filename);
        $document->delete();
        session()->flash('success','Dokumen sudah dihapus');
        return redirect('/adminpanel/e-doc');
    }

    public function data_video()
    {
        $data=[
            'video'   =>  video::orderBy('updated_at','desc')->paginate(4)
        ];
        return view('/adminpanel/video/video-data', $data);
    }

    public function video_upload()
    {
        return view('/adminpanel/video/video-create');
    }

    public function video_store(Request $request, Video $video)
    {
        $request->validate([
        'deskripsi' => 'required|min:4',
        'video'     => 'required|mimes:mp4,mov,ogg,avi | max:200000'
        ]);

        $attr = $request->all();

        $vid = request()->file('video')->store("/assets/video");
        $attr['video']=$vid;
        $attr['slug']=Str::slug($request->deskripsi);
        $video::create($attr);
        return redirect('/adminpanel/video');
    }

    public function video_edit(Video $video)
    {
        return view('/adminpanel/video/video-edit', compact('video'));
    }
    public function video_update(Request $request, Video $video)
    {

        $request->validate([
            'deskripsi' => 'required|min:4',
            'video'     => 'mimes:mp4,mov,ogg,avi | max:200000'
            ]);

            $attr = $request->all();
        if(request()->file('video')){
            Storage::delete($video->video);
            $vid = request()->file('video')->store("/assets/video");
            $attr['video']=$vid;
        } else {
            $vid = $video->video;
        }
        $attr['video']=$vid;
        $attr['slug'] = Str::slug($request->deskripsi);
        $video->update($attr);
        session()->flash('success','video sudah diupdate');
        return redirect('/adminpanel/video');
    }

    public function video_delete(Video $video){
        Storage::delete($video->video);
        $video->delete();
        session()->flash('success','Video sudah dihapus');
        return redirect('/adminpanel/video');
    }

    //------------------------------------------------------------------------------------------------
    public function data_agenda()
    {
        $data=[
            'agenda'   =>  agenda::get()
        ];
        return view('/adminpanel/informasi/agenda/agenda', $data);
    }

    public function agenda_create()
    {
        return view('/adminpanel/informasi/agenda/agenda-create');
    }

    public function agenda_store(Request $request, Agenda $agenda)
    {
        $request->validate([
        'kegiatan'  => 'required|min:4',
        'tanggal'   => 'required',
        'kategori'   => 'required',

        ]);
        $attr = $request->all();
        $agenda::create($attr);
        return redirect('/adminpanel/agenda');
    }

    public function agenda_edit(Agenda $agenda)
    {
        return view('/adminpanel/informasi/agenda/agenda-edit', compact('agenda'));
    }
    public function agenda_update(Request $request, Agenda $agenda)
    {
        $request->validate([
        'kegiatan'  => 'required|min:4',
        'tanggal'   => 'required',
        'kategori'   => 'required',

        ]);

            $attr = $request->all();

        $agenda->update($attr);
        session()->flash('success','agenda sudah diupdate');
        return redirect('/adminpanel/agenda');
    }

    public function agenda_delete(Agenda $agenda){
        $agenda->delete();
        session()->flash('success','agenda sudah dihapus');
        return redirect('/adminpanel/agenda');
    }

    //------------------------------------------------------------------------------------------------------------------------------------

    public function persentase_kinerja()
    {
        $data=[
            'kinerja' => TargetKinerja::get()
        ];
        return view('/adminpanel/informasi/data/persentase-kinerja',$data);
    }
    public function persentase_kinerja_create()
    {
        return view('/adminpanel/informasi/data/persentase-kinerja-create');
    }

    public function persentase_kinerja_store(Request $request, TargetKinerja $TargetKinerja)
    {
        $request->validate([
            'tahun'     => 'required|numeric',
            'bulan'     => 'required',
            'target'    => 'required|numeric',
            'realisasi' => 'numeric',
        ]);
        $attr = $request->all();
        if (TargetKinerja::where('tahun', '=', $request->tahun)->count() > 0 && TargetKinerja::where('bulan','=',$request->bulan)->count() > 0){
            session()->flash('error','Data pada Tahun & Bulan yang diinput sudah ada, silahkan klik edit');
            return redirect('/adminpanel/persentase-kinerja');
        }else {
            session()->flash('success','Data sudah ditambahkan');

            $TargetKinerja::create($attr);
            return redirect('/adminpanel/persentase-kinerja');
        }
    }
    public function persentase_kinerja_delete(TargetKinerja $TargetKinerja){
        $TargetKinerja->delete();
        session()->flash('success','data sudah dihapus');
        return redirect('/adminpanel/persentase-kinerja');
    }
    public function persentase_kinerja_edit(TargetKinerja $TargetKinerja)
    {
        // dd($TargetKinerja->tahun);
        return view('/adminpanel/informasi/data/persentase-kinerja-edit',compact('TargetKinerja'));
    }
    public function persentase_kinerja_update(Request $request, TargetKinerja $TargetKinerja)
    {
        $request->validate([
            'tahun'     => 'required|numeric',
            'bulan'     => 'required',
            'target'    => 'required|numeric',
            'realisasi' => 'numeric',
        ]);
        $attr = $request->all();

        session()->flash('success','Data sudah diupdate');

        $TargetKinerja->update($attr);
        return redirect('/adminpanel/persentase-kinerja');

    }

    //------------------------------------------------------------------------------------------------------------------------------------

    public function realisasi_anggaran()
    {
        $data=[
            'realisasi' => RealisasiAnggaran::get()
        ];
        return view('/adminpanel/informasi/data/realisasi-anggaran',$data);
    }
    public function realisasi_anggaran_create()
    {
        return view('/adminpanel/informasi/data/realisasi-anggaran-create');
    }

    public function realisasi_anggaran_store(Request $request, RealisasiAnggaran $RealisasiAnggaran)
    {
        $request->validate([
        'uraian'    => 'required|min:3',
        'realisasi'   => 'numeric',
        'anggaran'   => 'numeric',
        'tahun'   => 'required|numeric',
        ]);
        $attr = $request->all();

        session()->flash('success','Data sudah ditambahkan');

        $RealisasiAnggaran::create($attr);
        return redirect('/adminpanel/realisasi-anggaran');

    }
    public function realisasi_anggaran_delete(RealisasiAnggaran $RealisasiAnggaran){
        $RealisasiAnggaran->delete();
        session()->flash('success','data sudah dihapus');
        return redirect('/adminpanel/realisasi-anggaran');
    }
    public function realisasi_anggaran_edit(RealisasiAnggaran $RealisasiAnggaran)
    {
        return view('/adminpanel/informasi/data/realisasi-anggaran-edit',compact('RealisasiAnggaran'));
    }
    public function realisasi_anggaran_update(Request $request, RealisasiAnggaran $RealisasiAnggaran)
    {
        $request->validate([
            'uraian'    => 'required|min:3',
            'realisasi'   => 'numeric',
            'anggaran'   => 'numeric',
            'tahun'   => 'required|numeric',
        ]);
        $attr = $request->all();

        $RealisasiAnggaran->update($attr);
        session()->flash('success','Data sudah diupdate');
        return redirect('/adminpanel/realisasi-anggaran');

    }

}
