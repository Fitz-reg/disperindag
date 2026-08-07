@extends('layouts.app')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <div class="col-sm-5">            
                        @if(session()->has('success'))
                        <div class="alert alert-success ">
                            {{ session()->get('success') }}
                        </div> 
                        @endif
                    </div>
                    <h1>Sejarah Singkat</h1>
                </div>          
            </div>
        </div>
    </section>


    <section class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-outline card-info">
              <form role="form" action="/adminpanel/sejarah-singkat/{{ $sejarah->id }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                @method('patch')
                @csrf
              
              <!-- /.card-header -->
              <div class="card-body pad">
                <div class="mb-3">
                  <textarea class="form-control" name="body" id="body" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                  {{ $sejarah->body }}
                  </textarea>
                </div>@error('sejarah')<div class="text-danger mt-2">{{ $message }}</div>@enderror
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
    var body = document.getElementById("body");
      CKEDITOR.replace(body,{
      language:'en-gb'
    });
    CKEDITOR.config.allowedContent = true;
  </script>
@endsection