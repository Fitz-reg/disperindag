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
                    <form role="form" action="/adminpanel/data/pengumuman/{{ $pengumuman->id }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                        @method('patch')
                        @csrf
                        <div class="card-header bg-success">
                            <h3>EDIT PENGUMUMAN</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="gambar" class="col-sm-3 col-form-label">Gambar</label>
                                <div class="input-group col-sm-9">
                                    <input type="file" name="gambar" id="gambar" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;">
                                </div>
                                @error('gambar')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                            </div>  
                            
                            <div class="card-body pad">
                                <div class="mb-3">
                                <textarea class="form-control" name="deskripsi" id="deskripsi" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                {{ $pengumuman->deskripsi }}
                                </textarea>
                                </div>@error('deskripsi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                            </div><!--tentang-->
                            <div class="footer justify-content-between">
                                <div class="float-sm-left">
                                    <a href="/adminpanel/data/pengumuman" class="btn btn-danger">Cancel</a>
                                </div>
                                <div class="float-sm-right">
                                    <button type="submit" class="btn btn-success">Ubah</button>
                                </div>
                            </div>
                        </div>
                    </form>    
                </div>

            </div>
        </div>
          
      </section>

  </div>

  <script>
    var deskripsi = document.getElementById("deskripsi");
      CKEDITOR.replace(deskripsi,{
      language:'en-gb'
    });
    CKEDITOR.config.allowedContent = true;
  </script>
@endsection