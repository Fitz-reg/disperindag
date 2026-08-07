@extends('layouts.app')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <div class="col-sm-4">            
                        @if(session()->has('success'))
                        <div class="alert alert-success ">
                            {{ session()->get('success') }}
                        </div> 
                        @endif
                    </div>
                    <h1>VISI-MISI</h1>
                </div>          
            </div>
        </div>
    </section>


    <section class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-outline card-info">
              <form role="form" action="/adminpanel/visi-misi/{{ $vismis->id }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                @method('patch')
                @csrf
              
              <!-- /.card-header -->
              <div class="card-body pad">
                <div class="mb-3">
                  <textarea class="form-control" name="vismis" id="vismis" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                  {{ $vismis->vismis }}
                  </textarea>
                </div>@error('vismis')<div class="text-danger mt-2">{{ $message }}</div>@enderror
              </div><!--tentang-->
                      
              <div class="card-footer justify-content-between">
                <div class="float-sm-right">
                    <button type="submit" class="btn btn-success">SIMPAN</button>
                </div>
              </div>  
            </form>
          </div>
          
        </div>
          
      </section>

  </div>
  <script>
    var vismis = document.getElementById("vismis");
      CKEDITOR.replace(vismis,{
      language:'en-gb'
    });
    CKEDITOR.config.allowedContent = true;
  </script>
@endsection