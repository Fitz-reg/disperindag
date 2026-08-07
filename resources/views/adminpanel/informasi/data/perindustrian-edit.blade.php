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
                                <h3 class="card-title">EDIT FILE PERINDUSTRIAN</h3>
                            </div>
                
                            <form role="form" action="/adminpanel/data/perindustrian/{{ $download->slug }}/edit" method="POST" autocomplete="on" enctype="multipart/form-data">
                                @csrf           
                                @method('put')
                                <div class="card-body">
                                    
                                    <div class="form-group row">
                                        <label for="filename" class="col-sm-3 col-form-label">Nama File</label>
                                        <div class="input-group col-sm-9">
                                            <input type="file" name="filename" id="filename" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;">
                                        </div>
                                        @error('filename')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                    </div>
                                    <input type="hidden" name="bidang" id="bidang" value="Perindustrian">                                                  
                                    
                                    <div class="form-group">
                                        <div class="form-group row">
                                            <label for="text" class="col-sm-3 col-form-label">Deskripsi</label>
                                            <div class="input-group col-sm-9">
                                                <input type="text" name="deskripsi" id="deskripsi" value="{{ $download->deskripsi }}" class="form-control" required>
                                            </div>
                                        </div>
                                        @error('deskripsi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                    </div>
                                
                                    <div class="footer justify-content-between">
                                        <div class="float-sm-left">
                                            <a href="/adminpanel/data/perindustrian" class="btn btn-danger">Cancel</a>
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