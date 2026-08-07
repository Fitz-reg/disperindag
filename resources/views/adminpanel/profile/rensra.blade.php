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
                    <h1>Rencana Strategis</h1>
                </div>          
            </div>
        </div>
    </section>


    <section class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-outline card-info">
                <div class="header ml-2" style="font-size: 18pt">Text Prolog</div>
              <form role="form" action="/adminpanel/rensra/{{ $rensra->id }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                @method('patch')
                @csrf
              
              <!-- /.card-header -->
              <div class="card-body pad">
                <div class="mb-3">
                  <textarea class="form-control" name="text" id="text" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                  {{ $rensra->text }}
                  </textarea>
                </div>@error('rensra')<div class="text-danger mt-2">{{ $message }}</div>@enderror
              </div><!--tentang-->
                       
              <div class="card-footer justify-content-between">
                <div class="form-group">
                    <div class="form-group row">
                        <div class="input-group col-sm-4">
                            <span style="font-size: 18pt"> Deskripsi: &nbsp;&nbsp;&nbsp;</span>
                            <input type="text" value="{{ old('deskripsi') ?? $rensra->deskripsi }}" name="deskripsi" id="deskripsi" class="form-control" required>
                        </div>
                        <div class="input-group col-sm-4">
                            <input type="file" name="dokumen" id="dokumen" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;">
                        </div>
                        @error('dokumen')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                    <button type="submit" class="btn btn-success">Upload</button> 
                    </div>
                </div>
              </div>  
            </form>
          </div>
          
        </div>
          
      </section>

  </div>
  <script>
    var text = document.getElementById("text");
      CKEDITOR.replace(text,{
      language:'en-gb'
    });
    CKEDITOR.config.allowedContent = true;
  </script>
@endsection