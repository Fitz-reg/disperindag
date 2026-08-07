@extends('layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-6 mt-3">

                    @if(session()->has('success'))

                    <div class="alert  alert-success ">
                        {{ $session()->get('success') }}
                    </div> 

                    @endif
                    @if (session('error'))<div style="text-align: center" class="alert alert-danger mt-12" role="alert">{{ session('error') }}</div>  @endif


                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><b>Edit Data Harga </b></h3>
                        </div>
                        
                        <form role="form" action="/adminpanel/price/{{ $price->id }}/edit" method="POST" autocomplete="on" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="card-body">

                                
                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Tanggal Pengamatan</label>
                                        <div class="col-sm-9">
                                            <input class="tm form-control" type="date" name="tanggal" id="tanggal" value="{{ $price->tanggal }}" required autofocus>
                                        </div>
                                    </div>
                                    @error('tanggal')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>  

                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Nama Pasar</label>
                                        <div class="col-sm-9">
                                            <select class="form-control" style="width: 100%;" name="market_id" id="market_id" required autofocus></div>
                                                @foreach ($pasar as $item)                                                   
                                                @if ($item->id==$price->market_id)<option value="{{ $item->id }}" selected="selected">{{ $item->name }}</option>@else<option value="{{ $item->id }}">{{ $item->name }}</option>@endif
                                                @endforeach                                                
                                            </select>
                                        </div>
                                    </div>
                                    @error('market_id')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>         
                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Produk</label>
                                        <div class="col-sm-9">
                                            <select class="form-control" style="width: 100%;" name="product_id" id="product_id" required autofocus></div>
                                                @foreach ($product as $item)                                                   
                                                @if ($item->id==$price->product_id)<option value="{{ $item->id }}" selected="selected">{{ $item->product_name }}</option>@else<option value="{{ $item->id }}">{{ $item->product_name }}</option>@endif
                                                @endforeach                                                
                                            </select>
                                        </div>       
                                    </div>
                                    @error('product_id')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div> 
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="harga_sebelumnya" class="col-sm-3 col-form-label">Harga Sebelumnya</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="harga_sebelumnya" id="harga_sebelumnya" value="{{ $price->harga_sebelumnya  }}" required autofocus>
                                        </div>
                                    </div>
                                    @error('harga_sebelumnya')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>    
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="harga" class="col-sm-3 col-form-label">Harga Sekarang</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="harga" id="harga" value="{{ $price->harga }}" required autofocus>
                                        </div>
                                    </div>
                                    @error('harga')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>    
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="deskripsi" class="col-sm-3 col-form-label">Keterangan</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="deskripsi" id="deskripsi" value="{{ $price->deskripsi }}" autofocus>
                                        </div>
                                    </div>
                                    @error('deskripsi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>    
                                
                                <div class="footer justify-content-between">
                                    <div class="float-sm-left">
                                        <a href="/adminpanel/pricelist" class="btn btn-danger">Cancel</a>
                                    </div>
                                    <div class="float-sm-right">
                                        <button type="submit" class="btn btn-success">Simpan</button>
                                    </div>
                                </div>
                            </div>

                        </form>


                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection