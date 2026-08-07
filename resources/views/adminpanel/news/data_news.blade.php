@extends('layouts.app')
@section('cari')
<form action="/adminpanel/news/cari" method="GET" class="form-inline ml-3">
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
              <h1>News/Berita</h1>
            </div>
            <div class="col-sm-6">
              <a href="/adminpanel/news/create">  
                <button class="float-sm-right btn btn-primary">Buat Berita Baru</button>
              </a>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>
  
  @if ($posts->count())
      
  
  <!-- Content Header (Page header) -->
  
  <section class="content">
    <div class="container-fluid">
      <div class="row">

        @foreach ($posts as $news)

        <div class="col-md-3">
          <div class="card card-primary card-outline">
            <div class="card-body box-profile" style="height: 600px; width: auto;">
              <div class="text-center">
                <p style="color: #004156;"><b>{{ $news->title }}</b></p>
                <img class="img-fluid"
                src="/{{ $news->photo }}">
              </div>
                <p class="text-muted" style="text-align:justify;"> {!! substr($news->body,0,115) !!}...</p>
              
              </div>
              <a class="ml-3" style="color:orangered;" href="/news/{{ $news->slug }}" target="_blank">Preview</a>  
              <div class="modal-footer">
                <a onclick="javascript: return confirm('apakah Berita {{ $news->title }} mau di hapus?')">
                <form role="form" action="/adminpanel/news/{{ $news->slug }}/delete" method="POST" autocomplete="on" enctype="multipart/form-data">
                  @method('delete')
                  @csrf
                  <div class="justify-content-between"> 
                    <button type="submit" class="btn btn-danger">Delete</button>
                  </div>  
                </form>
                </a>
                <a href="/adminpanel/news/{{ $news->slug }}/edit"><button type="button" class="btn btn-success" data-dismiss="modal">Update</button></a>
              </div>
            </div>
        </div>

        
          
        @endforeach

      </div>
      <div class="d-flex justify-content-center">
        {{ $posts->links() }} 
      </div>     
    </div>
  </section>

@else
<div class="alert alert-info ml-2 col-1">DATA KOSONG</div>
@endif
</div>
@endsection