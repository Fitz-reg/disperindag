@extends('layouts.app')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6" style="color: #004165">
                    <div class="col-sm-4">            
                        @if(session()->has('success'))
                        <div class="alert alert-success ">
                            {{ session()->get('success') }}
                        </div> 
                        @endif
                    </div>
                </div>            
            </div>
        </div>
      </section>
    <section class="content">
        <div class="row">
            <div class="col-8">
                <div class="card">
                    <div class="card-header bg-success">
                        <h3>PENGUMUMAN</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-2 p-2" style="text-align: center;"">
                            <img style=" width: 50%; height: auto;" src="/assets/images/pengumuman/{{ $pengumuman->gambar }}"><br>
                        </div>
                        <span class="mt-2">
                            {!! $pengumuman->deskripsi !!}
                        </span>
                    </div>
                    <div class="card-footer">
                        <div class="float-sm-right">
                            <a href="/adminpanel/data/pengumuman/{{ $pengumuman->id }}/edit"><button type="button" class="btn btn-success">Ubah</button></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
          
      </section>

  </div>
@endsection