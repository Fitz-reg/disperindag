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
              <h3 class="card-title"><b>Edit Slide Show</b></h3>
            </div>

            <form role="form" action="/adminpanel/slide/{{ $slide->id }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                @method('patch')
                @csrf
                <div class="card-body">                          

                    <div class="form-group">
                        <div class="form-group row">
                            <label for="photo" class="col-sm-3 col-form-label">Photo:</label>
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
                            <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi:</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" name="deskripsi" id="deskripsi" value="{{ $slide->deskripsi }}" placeholder="Deskripsi Slide (optional)">
                            </div>
                          </div>
                          @error('deskripsi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                    </div>           
                    <div class="form-group">
                        <div class="form-group row">
                            <label for="link" class="col-sm-3 col-form-label">Link:</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" name="link" id="link" value="{{ $slide->link }}" placeholder="link Slide (optional)">
                            </div>
                          </div>
                          @error('link')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                    </div>           
                    
                    <div class="footer justify-content-between">
                      <div class="float-sm-left">
                          <a href="/adminpanel/slide-show" class="btn btn-danger">Cancel</a>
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
  
@endsection