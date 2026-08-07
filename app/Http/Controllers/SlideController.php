<?php

namespace App\Http\Controllers;

use App\Models\{Slide};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Storage};
use Illuminate\Support\Str;
class SlideController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function slide()
    {
        $data =[
            'slide' =>Slide::get()
        ];
        return view('adminpanel/slides/slide', $data);
    }
    public function slide_create()
    {       
        return view('adminpanel/slides/slide_create');
    }
    public function slide_store(Request $request, Slide $slide)
    {
        $request->validate([
            'photo'          => 'image|mimes:jpeg,png,jpg,svg',
         ]);


        $attr = $request->all();
  
        $photo = request()->file('photo')->store("/assets/images/slides");   
        $attr['photo']=$photo;  
        $attr['slug']=Str::slug($request->deskripsi);  
        $slide::create($attr);

        return redirect('/adminpanel/slide-show');   
    }

    public function slide_edit(Slide $slide)
    {       
        return view('adminpanel/slides/slide_edit', compact('slide'));
    }

    public function slide_update(Request $request, Slide $slide)
    {
        $request->validate([
            'photo'          => 'image|mimes:jpeg,png,jpg,svg',
         ]);

        $attr = $request->all();
        if(request()->file('photo')){
            Storage::delete($slide->photo);
            $photo = request()->file('photo')->store('/assets/images/slides');
        } else {

            $photo = $slide->photo;
        }

        $attr['photo']=$photo;  
        $attr['slug']=Str::slug($request->deskripsi);  
        $slide->update($attr);       
        
        session()->flash('success','Slide sudah diupdate');
        return redirect('/adminpanel/slide-show');   
    }
    public function slide_delete(Slide $slide)
    {
        
        Storage::delete($slide->photo);
        $slide->delete();

        session()->flash('success','Slide sudah dihapus');
        return redirect('/adminpanel/slide-show');   
   
    }
}
