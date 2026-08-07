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
              <h3 class="card-title"><b> Tambah Data News</b></h3>
            </div>

            <form role="form" action="/adminpanel/news/{{ $news->slug }}/edit" method="POST" autocomplete="on" enctype="multipart/form-data">
                @method('PATCH')
                @csrf
                <div class="card-body">

                    <div class="form-group">
                        <div class="form-group row">
                            <label for="title" class="col-sm-3 col-form-label">Title:</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" name="title" id="title" value="{{ $news->title }}">
                            </div>
                          </div>
                          @error('title')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                    </div>                  

                    <div class="form-group">
                        <div class="form-group row">
                            <label for="photo" class="col-sm-3 col-form-label">Photo 1 News:</label>
                            <div class="input-group col-sm-9">
                                <div class="custom-file">
                                    <input type="file"  name="photo" id="photo" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;">                                
                                </div>
                            </div>
                          </div>
                          @error('photo')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <div class="form-group row">
                            <label for="photo2" class="col-sm-3 col-form-label">Photo 2 News:</label>
                            <div class="input-group col-sm-9">
                                <div class="custom-file">
                                    <input type="file"  name="photo2" id="photo2" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;">                                
                                </div>
                            </div>
                        </div>
                        @error('photo2')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                    </div>

                    <div class="pad">
                        <div class="mb-3">
                            <textarea class="textarea" name="body" id="body" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">{{ $news->body }}</textarea>
                        </div>
                    </div>  
                    @error('body')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                    
                    <div class="footer justify-content-between">
                      <div class="float-sm-left">
                          <a href="/adminpanel/news/data-news" class="btn btn-danger">Cancel</a>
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