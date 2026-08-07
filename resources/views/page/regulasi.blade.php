@extends('layouts.nav')
@section('content')
     <!-- ##### Breadcrumb Area Start ##### -->
    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/regulasi.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>Regulasi</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Regulasi</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="post-news-area section-padding-100-0">
        <div class="container h-100">
            <div class="row h-100 align-items-center">

                <!-- Post Details Content Area -->
                <div class="col-12 col-lg-12">
                    <div class="post-details-content mb-100">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="text-align: center">#</th>
                                    <th style="text-align: left">Deskripsi</th>     
                                    <th style="text-align: center">Aksi</th>                      
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach ($files as $file)    

                                <tr>            
                                  <td style="text-align: right" scope="row">{{ $loop->iteration }}</td>            
                                  <td>{{ $file->deskripsi }}</td>              
                                  <td style="text-align: center">                   
                                        <a href="/informasi-publik/regulasi/{{ $file->slug }}" class="btn mb-2"  style="background-color: #004165; font-size:15px; color:orange">Lihat</a>  
                                        <a href="/download/regulasi/{{ $file->slug }}" class="btn mb-2"  style="background-color: #004165; font-size:15px; color:orange">Download</a>  

                                  </td>
            
                                </tr>
            
                
            
                                @endforeach               
                            </tbody>                        
                        </table>
                        
                    </div>
                </div>
            </div>
        </div>    
    
    </section>

@endsection	