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


                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><b>Edit Data Produk </b></h3>
                        </div>
                        
                        <form role="form" action="/adminpanel/product/{{ $produk->slug }}/edit" method="POST" autocomplete="on" enctype="multipart/form-data">
                            @method('put')
                            @csrf
                            <div class="card-body">

                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="product_name" class="col-sm-3 col-form-label">Nama Produk:</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="product_name" id="product_name" value="{{ $produk->product_name }}" required autofocus>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Satuan</label>
                                        <div class="col-sm-7">
                                            <select class="form-control" style="width: 100%;" name="unit_id" id="unit_id" required autofocus></div>
                                                @foreach ($satuan as $item)                                                   
                                                @if ($item->id==$produk->unit_id)<option value="{{ $item->id }}" selected="selected">{{ $item->unit_name }}</option>@else<option value="{{ $item->id }}">{{ $item->unit_name }}</option>@endif
                                                @endforeach                                                
                                            </select>
                                        </div>                                      
                                            <a><button type="button" class="btn btn-default" style="background-color: cornflowerblue; width:100%;" data-toggle="modal" data-target="#AddSatuan">Tambah Satuan</button></a>
                                      
                                    </div>
                                    @error('unit_id')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div> 
                                    
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="picture" class="col-sm-3 col-form-label">Gambar Product</label>
                                        <div class="input-group col-sm-9">
                                            <div class="custom-file">
                                                <input type="file"  name="picture" id="picture" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;" autofocus>                                
                                            </div>
                                        </div>
                                    </div>
                                    @error('picture')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>


                                <div class="footer justify-content-between">
                                    <div class="float-sm-left">
                                        <a href="/adminpanel/daftar-product" class="btn btn-danger">Cancel</a>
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

<div class="modal fade" id="AddSatuan">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Satuan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form role="form" action="/adminpanel/unit/store" method="POST" autocomplete="on" enctype="multipart/form-data">
                <div class="modal-body">
                    <p>
                        @csrf
                        <div class="form-group">
                            <div class="form-group row">
                                <label for="unit_name" class="col-sm-3 col-form-label">Nama Satuan:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="unit_name" id="unit_name" autofocus>
                                </div>
                            </div>
                        </div>
                    </p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection