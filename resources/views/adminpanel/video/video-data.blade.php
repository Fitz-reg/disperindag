@extends('layouts.app')
@section('cari')
<form action="/adminpanel/vid/cari" method="GET" class="form-inline ml-3">
<div class="input-group input-group-sm">
    <input name="q" class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
    <div class="input-group-append">
    <button class="btn btn-navbar" type="submit">
        <i class="fas fa-search"></i>
    </button>
    </div>
</div>
</form>    
@endsection
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6" style="color: #004165">
                    <div class="col-sm-4" style="text-align: center">            
                        @if(session()->has('success'))
                        <div class="alert alert-success ">
                            {{ session()->get('success') }}
                        </div> 
                        @endif
                    </div>
                        <h1>Video</h1>
                </div>
                <div class="col-sm-6">
                    <a href="/adminpanel/video/create">  
                        <button class="float-sm-right btn btn-primary">Tambah Video Baru</button>
                    </a>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

@if ($video->count())
    

<!-- Content Header (Page header) -->

<section class="content">
    <div class="container-fluid">
        <div class="row">

            @foreach ($video as $vid)

                <div class="col-md-3">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile" >
                            <div class="text-center">
                                <p style="color: #004156;"><b>{{ $vid->deskripsi }}</b></p>
                                <iframe style="widht: 100%; height: auto" src="/{{ $vid->video }}" frameborder="2"></iframe>
                                    
                            </div>
                            
                        
                        </div>

                        <div class="modal-footer">
                            <a onclick="javascript: return confirm('apakah video {{ $vid->deskripsi }} mau di hapus?')">
                                <form role="form" action="/adminpanel/video/{{ $vid->slug }}/delete" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('delete')
                                    @csrf
                                    <div class="justify-content-between"> 
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </div>  
                                </form>
                            </a>
                            <a href="/adminpanel/video/{{ $vid->slug }}/edit"><button type="button" class="btn btn-success" data-dismiss="modal">Update</button></a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
        <div class="d-flex justify-content-center">
            {{ $video->links() }} 
        </div>     
    </div>
</section>

@else
    <div class="alert alert-info ml-2 col-1">DATA KOSONG</div>
@endif
    </div>
@endsection