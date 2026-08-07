<?php

namespace App\Http\Controllers;

use App\Models\{Market, Price, Product, Unit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Storage};
use Illuminate\Support\Str;

class HargaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // -------------------------------------- pasar  ----------------------------------- //

    public function daftar_pasar()
    {
        $data=[
            'pasar' =>Market::get(),
        ];
        return view('/adminpanel/informasi/pasar/pasar',$data);
    }
    public function daftar_pasar_edit(Market $market)
    {
        return view('/adminpanel/informasi/pasar/pasar_edit', compact('market'));
    }
    public function daftar_pasar_update(Request $request, Market $market)
    {
        $request->validate([
            'name'      => 'required|min:4',
            'alamat'    => 'required|min:4',
            ]);

        $attr = $request->all();
        $market->update($attr);
        session()->flash('success','Data Pasar sudah diupdate');
        return redirect('/adminpanel/daftar-pasar');
    }
    // -------------------------------------- satuan  ----------------------------------- //
    public function unit_store(Request $request, Unit $unit)
    {
        $request->validate([
            'product_name'      => ['string', 'max:255', 'unique:units'],
         ]);

        $attr = $request->all();

        $unit::create($attr);

        return back();
    }
    // -------------------------------------- product  ----------------------------------- //
    public function daftar_product()
    {
        $data=[
            'product'    => Product::leftJoin('units', 'unit_id', '=', 'units.id')->OrderBy('products.id','desc')->get(),
        ];
        return view('/adminpanel/informasi/pasar/product',$data);
    }
    public function product_create()
    {
        $data=[
            'product'   =>Product::get(),
            'satuan'    =>Unit::get()
        ];

        return view('/adminpanel/informasi/pasar/product_create', $data);
    }
    public function product_store(Request $request, Product $product)
    {
        $request->validate([
            'product_name'      => ['required', 'string', 'max:255', 'unique:products'],
            'unit_id'           => 'required',
            'pictures'          => 'image|mimes:jpeg,png,jpg,svg',
         ]);


        $attr = $request->all();

        $picture = request()->file('picture')->store("/assets/images/products");
        $attr['picture']=$picture;
        $attr['slug']=Str::slug($request->product_name);
        $product::create($attr);

        return redirect('/adminpanel/daftar-product');
    }

    public function product_delete(Product $product){
        Storage::delete($product->picture);
        $product->delete();
        return redirect('/adminpanel/daftar-product');
    }

    public function product_edit(Product $product)
    {
        $data=[
            'produk'   =>$product,
            'satuan'   =>Unit::get()
        ];
        return view('/adminpanel/informasi/pasar/product_edit',$data);
    }
    public function product_update(Request $request, Product $product)
    {
        $request->validate([
            'product_name'      => 'required',
            'unit_id'           => 'required',
            'picture'           => 'image|mimes:jpeg,png,jpg,svg',
            ]);

        if(request()->file('picture')){
            Storage::delete($product->picture);
            $picture = request()->file('picture')->store("/assets/images/products");
        } else {
            $picture = $product->picture;
        }
        $attr = $request->all();
        $attr['picture']=$picture;
        $product->update($attr);
        session()->flash('success','product sudah diupdate');
        return redirect('/adminpanel/daftar-product');

    }

    // -------------------------------------- price ----------------------------------- //

    public function pricelist()
    {
        $data=[
            'price'    => Price::leftJoin('markets', 'market_id', '=', 'markets.id')
                                ->leftJoin('products','product_id','=','products.id')
                                ->leftJoin('units','products.unit_id','=','units.id')
                                ->select('picture','product_name','unit_name','name','harga_sebelumnya','harga','deskripsi','prices.id','tanggal')->orderBy('prices.id','desc')
                                ->take(100)->get(),
        ];
        return view('/adminpanel/informasi/pasar/price',$data);
    }

    public function price_create()
    {
        $data=[
            'product'   =>Product::get(),
            'pasar'     =>Market::get()
        ];

        return view('/adminpanel/informasi/pasar/price_create', $data);
    }

    public function price_store(Request $request, Price $price)
    {
         $request->validate([
            'market_id'         =>  'required',
            'product_id'        =>  'required',
            'harga_sebelumnya'  =>  'required|numeric',
            'harga'             =>  'required|numeric',
            'tanggal'           =>  'required'
            ]);

        // if (Price::where('market_id', '=', $request->market_id)->select('product_id')->exists()){
        //     return back()->with('error','Data sudah ada!');
        //     }

        $attr = $request->all();
        $price::create($attr);
        return redirect('/adminpanel/pricelist');
    }
    public function price_edit(Price $price)
    {
        $data=[
            'product'   => Product::get(),
            'pasar'     => Market::get(),
            'price'     => $price
        ];
        return view('/adminpanel/informasi/pasar/price_edit',$data);
    }
    public function price_update(Request $request, Price $price)
    {
        $request->validate([
            'market_id'         => 'required',
            'product_id'        => 'required',
            'harga_sebelumnya'  => 'required|numeric',
            'harga'             => 'required|numeric',
            'tanggal'           =>  'required'
            ]);

        $attr = $request->all();
        $price->update($attr);
        session()->flash('success','Harga sudah diupdate');
        return redirect('/adminpanel/pricelist');
    }
}
