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
                            <h3 class="card-title"><b>EDIT AGENDA KEGIATAN </b></h3>
                        </div>
                        
                        <form role="form" action="/adminpanel/agenda/{{ $agenda->id }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class="card-body">

                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Tanggal Kegiatan</label>
                                        <div class="col-sm-9">
                                            <input class="tm form-control" type="date" name="tanggal" id="tanggal" value="{{ $agenda->tanggal }}" required autofocus>
                                        </div>
                                    </div>
                                    @error('tanggal')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>         

                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Kategori</label>
                                        <div class="col-sm-9">
                                            <select class="form-control" style="width: 100%;" name="kategori" id="kategori" value="" required autofocus></div>
                                                <option selected="selected">{{  $agenda->kategori  }}</option>
                                                <option>Kegiatan</option>
                                                <option>Event</option>
                                               
                                            </select>
                                        </div>
                                    </div>
                                    @error('kategori')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>         
                                
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="kegiatan" class="col-sm-3 col-form-label">Nama Kegiatan</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="kegiatan" id="kegiatan" value="{{ $agenda->kegiatan }}" required autofocus>
                                        </div>
                                    </div>
                                    @error('kegiatan')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>    
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="lokasi" class="col-sm-3 col-form-label">Lokasi</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="lokasi" id="lokasi" value="{{ $agenda->lokasi }}" autofocus>
                                        </div>
                                    </div>
                                    @error('lokasi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>    
                                
                                <div class="footer justify-content-between">
                                    <div class="float-sm-left">
                                        <a href="/adminpanel/agenda" class="btn btn-danger">Cancel</a>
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