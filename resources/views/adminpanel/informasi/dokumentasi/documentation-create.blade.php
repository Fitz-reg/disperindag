@extends('layouts.app')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6" style="color: #004165">
                    <div class="col-sm-4">            
                        @if(session()->has('success'))
                        <div class="alert alert-success ">
                            {{ session()->get('success') }}
                        </div> 
                        @endif
                    </div>
                </div>            
            </div>
        </div>
      </section>
    <section class="content">
        <div class="row">
            <div class="col-8">
                <div class="card">
                    <form role="form" action="/adminpanel/data/documentation/store" method="POST" autocomplete="on" enctype="multipart/form-data">

                        @csrf
                        <div class="card-header bg-success">
                            <h3>Tambah Data Dokumentasi</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="gambar" class="col-sm-3 col-form-label">Gambar</label>
                                <div class="input-group col-sm-9">
                                    <input type="file" name="gambar" id="gambar" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;">
                                </div>
                                @error('gambar')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                            </div>  
                            
                            <div class="form-group">
                                <div class="form-group row">
                                    <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
                                    <div class="input-group col-sm-9">
                                        <input type="text" name="deskripsi" id="deskripsi" class="form-control" required>
                                    </div>
                                </div>
                                @error('deskripsi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                            </div>
                            <div class="footer justify-content-between">
                                <div class="float-sm-left">
                                    <a href="/adminpanel/data/documentation" class="btn btn-danger">Cancel</a>
                                </div>
                                <div class="float-sm-right">
                                    <button type="submit" class="btn btn-success">Tambah</button>
                                </div>
                            </div>
                        </div>
                    </form>    
                </div>

            </div>
        </div>
          
      </section>

  </div>
@endsection