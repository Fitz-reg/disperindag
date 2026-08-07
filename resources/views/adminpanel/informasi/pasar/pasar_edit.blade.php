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
              <h3 class="card-title"><b>Ubah Data Pasar </b></h3>
            </div>
            
            <form role="form" action="/adminpanel/{{ $market->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                @method('patch')
                @csrf
                <div class="card-body">

                    <div class="form-group">
                        <div class="form-group row">
                            <label for="name" class="col-sm-3 col-form-label">Nama pasar:</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" name="name" id="name" value="{{ $market->name }}" required>
                            </div>
                          </div>
                    </div>

                    <div class="form-group">
                        <div class="form-group row">
                            <label for="alamat" class="col-sm-3 col-form-label">Alamat:</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" name="alamat" id="alamat" value="{{ $market->alamat }}">
                            </div>
                          </div>
                    </div>

                       
                  <div class="form-group">
                    <div class="form-group row">
                        <label for="pengelola" class="col-sm-3 col-form-label">Pengelola:</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="pengelola" id="pengelola" value="{{ $market->pengelola }}">
                        </div>
                      </div>
                      @error('pengelola')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                </div>



                    <div class="footer justify-content-between">
                      <div class="float-sm-left">
                          <a href="/adminpanel/daftar-pasar" class="btn btn-danger">Cancel</a>
                      </div>
                      <div class="float-sm-right">
                          <button type="submit" class="btn btn-success">Simpan</button>
                      </div>
                    </div>

            </form>

          </div>
        </div>
    </div>
</section>
</div>
  
@endsection