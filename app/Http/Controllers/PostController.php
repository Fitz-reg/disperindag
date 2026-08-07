<?php

namespace App\Http\Controllers;

use App\Models\{Post};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Storage};
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data_news()
    {
        $data =[
            'posts' =>Post::orderBy('updated_at','desc')->paginate(4)
        ];
        return view('/adminpanel/news/data_news',$data);
    }

    public function data_news_create()
    {
        return view('adminpanel.news.news_create');
    }

    public function data_news_store(Request $request, Post $news)
    {   
        $request->validate([
            'title'     => 'required|min:4',
            'photo'     => 'required|image|mimes:jpeg,png,jpg,svg',
            'photo2'    => 'image|mimes:jpeg,png,jpg,svg',
            'body'      => 'required|min:50',
            ]);
            
        $attr = $request->all();
        
        $photo = request()->File('photo')->store('/assets/images/news');
        $photo2 = request()->File('photo2') ? request()->File('photo2')->store('/assets/images/news') : null;
        
        $attr['userid']=Auth::user()->id;
        $attr['writer']=Auth::user()->name;
        $attr['slug'] = Str::slug($request->title);  
        $attr['photo']=$photo;
        $attr['photo2']=$photo2;
        $news::create($attr);

        return redirect('/adminpanel/news/data-news');
    }

    public function data_news_edit(Post $news)
    {   
        return view('adminpanel.news.news_edit', compact('news'));
    }

    public function data_news_update(Request $request, Post $news)
    {   
        $request->validate([
            'title'     => 'required|min:4',
            'photo'     => 'image|mimes:jpeg,png,jpg,svg',
            'photo2'    => 'image|mimes:jpeg,png,jpg,svg',
            'body'      => 'required|min:50',
            ]);
        
        $attr = $request->all();    
                   
            if(request()->file('photo')){
                Storage::delete($news->photo);
                $photo = request()->file('photo')->store('/assets/images/news');
            } else {

                $photo = $news->photo;
            }

            if (request()->file('photo2')) {
                Storage::delete($news->photo2);
                $photo2 = request()->file('photo2')->store('/assets/images/news');
            
            } else {

                $photo2 = $news->photo2;
            }

        $attr['photo']=$photo;
        $attr['photo2']=$photo2;

        $news->update($attr);
            
        return redirect('/adminpanel/news/data-news');
    }

    public function data_news_delete(Post $news)
    {
        Storage::delete($news->photo);
        Storage::delete($news->photo2);
        $news->delete();

        session()->flash('success','News udah dihapus');
        return redirect('/adminpanel/news/data-news');
    }
}
