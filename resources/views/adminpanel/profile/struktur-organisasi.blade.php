@extends('layouts.app')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <section class="content">
            <div class="row">
                <div class="col-md-9">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title"> <strong>STRUKTUR ORGANISASI DISPERINDAG KABUPATEN LEBAK</strong> </h3>
                        </div>
                        <div class="card-body"  >
                            <img style="width: 100%" src="/{{ $struktur->struktur }}">
                        </div>
                    </div>
                </div>
            </div>
            <form action="/adminpanel/struktur-organisasi/{{ $struktur->id }}/update" method="post" enctype="multipart/form-data">
                @csrf     
                @method('patch')
                <div class="form-group">
                    <div class="form-group row">
                        <div class="input-group col-sm-4">
                            <input type="file" name="struktur" id="struktur" value=" Pilih File " class="btn" style="background-color: cornflowerblue; width:100%;">
                        </div>
                        @error('struktur')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                    <button type="submit" class="btn btn-success">Upload</button> 
                    </div>
                </div>
            </form>
        </section>
    </section>
</div>
@endsection