@extends('layouts.nav')
@section('content')
     <!-- ##### Breadcrumb Area Start ##### -->
    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/rensra.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>Rencana Strategis</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Rencana Strategis</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="post-news-area section-padding-100-0">
        <div class="container">
            <div class="row">
                <!-- Post Details Content Area -->
                <div class="col-12 col-lg-12">
                    <div class="post-details-content mb-100">
                        <p style="font-size: 14pt; color:black">{!! $rensra->text !!} <a style="color: rgb(21, 21, 121)" href="/download/rensra/{{ $rensra->dokumen }}" target="_blank">selengkapnya.</a></p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### News Area End ##### -->
@endsection	