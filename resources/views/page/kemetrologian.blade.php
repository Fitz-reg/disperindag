@extends('layouts.nav')
@section('content')
     <!-- ##### Breadcrumb Area Start ##### -->
    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/struktur-organisasi.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>Bidang Kemetrologian</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Bidang Kemetrologian</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>


<section class="news-area section-padding-100">
    <div class="container">
        <div class="row">
            <div class="credit-tabs-content">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab--1" data-toggle="tab" href="#tab1" role="tab" aria-controls="tab1" aria-selected="false">Kemetrologian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab--2" data-toggle="tab" href="#tab2" role="tab" aria-controls="tab2" aria-selected="false">Seksi Pelayanan Tera dan Tera ulang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab--3" data-toggle="tab" href="#tab3" role="tab" aria-controls="tab3" aria-selected="false">Seksi Standarisasi Kemetrologian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab--4" data-toggle="tab" href="#tab4" role="tab" aria-controls="tab4" aria-selected="false">Seksi Pengawasan</a>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab--1">
                        <div class="credit-tab-content">
                            {!! $kemetrologian->tugas !!}
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab--2">
                        <div class="credit-tab-content">
                           {!! $seksipelayanantera->tugas !!}
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab--3">
                        <div class="credit-tab-content">
                            {!! $seksistandarisasikemetrologian->tugas !!}
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="tab--4">
                        <div class="credit-tab-content">
                           {!! $seksipengawasan->tugas !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
