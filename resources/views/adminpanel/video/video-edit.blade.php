@extends('layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <section class="content mt-3">
            <div class="container-fluid">
                <div class="row">
            
                    <div class="col-md-6">
            
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">EDIT VIDEO</h3>
                            </div>
                
                            <form role="form" action="/adminpanel/video/{{ $video->slug }}/edit" method="POST" autocomplete="on" enctype="multipart/form-data">
                                @csrf           
                                @method('put')
                                <div class="card-body">
                                    
                                    <div class="form-group row">
                                        <label for="video" class="col-sm-3 col-form-label">Video (maksimal 200 mb)</label>
                                        <div class="input-group col-sm-9">
                                            <input type="file" name="video" id="video" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;">
                                        </div>
                                        @error('video')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                    </div>                                             
                                    
                                    <div class="form-group">
                                        <div class="form-group row">
                                            <label for="text" class="col-sm-3 col-form-label">Deskripsi</label>
                                            <div class="input-group col-sm-9">
                                                <input type="text" name="deskripsi" id="deskripsi" value="{{ $video->deskripsi }}" class="form-control" required>
                                            </div>
                                        </div>
                                        @error('deskripsi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                    </div>
                                
                                    <div class="footer justify-content-between">
                                        <div class="float-sm-left">
                                            <a href="/adminpanel/video" class="btn btn-danger">Cancel</a>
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
            </div>
        </section>
    </section> 
 
</div>


@endsection