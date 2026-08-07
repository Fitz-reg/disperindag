<?php

namespace App\Http\Controllers;

use App\Models\{Company, Layanan, Market, Renja, Rensra, Sejarah_singkat, Struktur_organisasi, Tupoksi, User, Visi_misi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Storage};
use Illuminate\Support\Str;

class AdminpanelController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('home');
    }

    public function ubah_profile(User $user)
    {   
        return view('adminpanel/users/user_edit', compact('user'));
    }

    public function update_profile (Request $request, User $user)
    {   
        $request->validate([
            'photo'    => 'image|mimes:jpeg,png,jpg,svg',
            'address'   => 'required|min:5',
            'name'     => 'required|min:4',
         ]);
        
        if(request()->file('photo')){
            Storage::delete($user->photo);
            $photo = request()->file('photo')->store("/assets/images/users"); 
        } else { 
            $photo = $user->photo;
        }
        
        $attr = $request->all();
        $attr['photo']=$photo;      
        $user->update($attr);
        session()->flash('success','user udah diubah');
        return redirect('/adminpanel');
    
    }

    public function edit_password(User $user)
    {   
        return view('adminpanel/users/edit_password', compact('user'));
    }
    
    public function update_password(Request $request, User $user)
    {   
        if (!(Hash::check($request->get('current_password'),Auth::user()->password))) {
            return back()->with('error','Password lama tidak sesuai');
        }
        if (strcmp($request->get('current_password'),$request->get('new_password')) == 0) {
            return back()->with('error','Password baru tidak boleh sama dengan password lama');
        }
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:6|confirmed',
        ]);
        
        $user->password = bcrypt($request->get('new_password'));
        $user->save();

        return back()->with('message','Password sudah diganti, silahkan klik kembali');

    }

    //----------------------------------------------------------------------------//
    public function profile_dinas()
    {
        $data = [
            'dinas'  => Company::where('id',1)->first(),            
        ];
        return view('/adminpanel/profile/profile-dinas',$data);
    }
    public function profile_dinas_update(Request $request, Company $company)    
    {
        $request->validate([
            'name'    => 'required',
            'address' => 'required',
        ]);
        $attr = $request->all();
        $company->update($attr);
        session()->flash('success','Profile sudah diupdate');
        return redirect('/adminpanel/profile-dinas');
    }

    public function visi_misi()
    {
        $data = [
            'vismis'  => Visi_misi::where('id',1)->first(),            
        ];
        return view('/adminpanel/profile/visi-misi',$data);
    }

    public function visi_misi_update(Request $request, Visi_misi $visi_misi)    
    {
        $request->validate([
            'vismis'    => 'required|min:10',
        ]);
        $attr = $request->all();
        $visi_misi->update($attr);
        session()->flash('success','Visi Misi sudah diupdate');
        return redirect('/adminpanel/visi-misi');
    }

    public function sejarah_singkat()
    {
        $data=[
            'sejarah' =>Sejarah_singkat::first(),
        ];
        return view('/adminpanel/profile/sejarah-singkat',$data);
    }

    public function sejarah_update(Request $request, Sejarah_singkat $sejarah)    
    {
        $request->validate([
            'body'    => 'required|min:10',
        ]);
        $attr = $request->all();
        $sejarah->update($attr);
        session()->flash('success','Sejarah Singkat sudah diupdate');
        return redirect('/adminpanel/sejarah-singkat');
    }

    public function tupoksi()
    {
        $data=[
            'tupoksi' =>Tupoksi::first(),
        ];
        return view('/adminpanel/profile/tupoksi',$data);
    }

    public function tupoksi_update(Request $request, Tupoksi $tupoksi)    
    {
        $request->validate([
            'body'    => 'required|min:10',
        ]);
        $attr = $request->all();
        $tupoksi->update($attr);
        session()->flash('success','Tupoksi sudah diupdate');
        return redirect('/adminpanel/tupoksi');
    }

    public function struktur()
    {
        $data=[
            'struktur' =>Struktur_organisasi::first(),
        ];
        return view('/adminpanel/profile/struktur-organisasi',$data);
    }

    public function struktur_update(Request $request, Struktur_organisasi $struktur)    
    {
        $request->validate([
            'struktur'    => 'image|mimes:jpeg,png,jpg,svg',
        ]);
  
        $attr = $request->all();                   
        if(request()->file('struktur')){
            Storage::delete($struktur->struktur);
            $file = request()->file('struktur')->store('/assets/images/struktur');
        } else {

            $file = $struktur->struktur;
        }
        $attr['struktur']=$file;
        $struktur->update($attr);
        session()->flash('success','Struktur Organisasi sudah diupdate');
        return redirect('/adminpanel/struktur-organisasi');
    }

    public function rensra()
    {
        $data=[
            'rensra' =>Rensra::first(),
        ];
        return view('/adminpanel/profile/rensra',$data);
    }

    public function rensra_update(Request $request, Rensra $rensra)    
    {
        $request->validate([
            'text'      => 'required|min:4',
            'deskripsi' => 'required|min:4',
            'dokumen'   => 'mimetypes:application/pdf'            
            ]);
        
        $attr = $request->all();


        if(request()->file('dokumen')){
            Storage::delete($rensra->dokumen);
            $path = $request->file('dokumen')->storeAs('/assets/documents',Str::slug($request->deskripsi).'.pdf');
        } else {

            $file = $rensra->dokumen;
        }
 
        $attr['dokumen']=Str::slug($request->deskripsi).'.pdf'; 

        $rensra->update($attr);
        session()->flash('success','Rencana Strategis sudah diupdate');    
        return redirect('/adminpanel/rensra');    
    }

    public function renja()
    {
        $data=[
            'renja' =>Renja::first(),
        ];
        return view('/adminpanel/profile/renja',$data);
    }

    public function renja_update(Request $request, Renja $renja)    
    {
        $request->validate([
            'text'      => 'required|min:4',
            'deskripsi' => 'required|min:4',
            'dokumen'   => 'mimetypes:application/pdf'            
            ]);
        
        $attr = $request->all();


        if(request()->file('dokumen')){
            Storage::delete($renja->dokumen);
            $path = $request->file('dokumen')->storeAs('/assets/documents',Str::slug($request->deskripsi).'.pdf');
        } else {

            $file = $renja->dokumen;
        }
 
        $attr['dokumen']=Str::slug($request->deskripsi).'.pdf'; 

        $renja->update($attr);
        session()->flash('success','Rencana Kerja sudah diupdate');    
        return redirect('/adminpanel/renja');    
    }
    public function layanan()
    {
        $data=[
            'layanan' =>Layanan::first(),
        ];
        return view('/adminpanel/profile/layanan',$data);
    }

    public function layanan_update(Request $request, Layanan $layanan)    
    {
        $request->validate([
            'text'    => 'required|min:10',
        ]);
        $attr = $request->all();
        $layanan->update($attr);
        session()->flash('success','layanan sudah diupdate');
        return redirect('/adminpanel/layanan');
    }    



}
