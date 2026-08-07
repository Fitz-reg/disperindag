@extends('layouts.nav')
@section('content')
     <!-- ##### Breadcrumb Area Start ##### -->
    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/pasar.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>Harga Pasar</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Informasi Harga Bahan Pokok</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="post-news-area mt-5">
        <div class="container" style="text-align: center">
            <P style="font-size: 14pt; color: #003679;">
                <b>INFORMASI HARGA BAHAN POKOK</b><br>
                <b>CEK BERDASARKAN MASING-MASING PASAR</b>
            </P>
        </div>
        <hr>
    </section>
    <section class="post-news-area mt-5">
        <div class="container h-100">
            <style>
                .button-pasar {
                    background-color: #003679;
                    color:#ffbb38;
                    width: 210px;
                    height:50px;
                }
               .button-pasar:hover {
                background-color: #ffbb38;
                color: #003679; }
            </style>
            <div class="row h-100 align-items-center col-md-12 col-md-6 mb-3">
                <a href="/informasi-harga-bahan-pokok/pasar-rangkasbitung">
                    <button class="button-pasar mb-3">
                        <b>PASAR RANGKASBITUNG</b>
                    </button>
                </a>
                <a href="/informasi-harga-bahan-pokok/pasar-maja">
                    <button class="button-pasar mb-3">
                        <b>PASAR MAJA</b>
                    </button>
                </a>
                <a href="/informasi-harga-bahan-pokok/pasar-muncang">
                     <button class="button-pasar mb-3">
                        <b>PASAR MUNCANG</b>
                    </button>
                </a>
                <a href="/informasi-harga-bahan-pokok/pasar-sampay">
                     <button class="button-pasar mb-3">
                        <b>PASAR SAMPAY</b>
                    </button>
                </a>
                <a href="/informasi-harga-bahan-pokok/pasar-banjarsari">
                     <button class="button-pasar mb-3">
                        <b>PASAR BANJARSARI</b>
                    </button>
                </a>
                <a href="/informasi-harga-bahan-pokok/pasar-malingping">
                     <button class="button-pasar mb-3">
                        <b>PASAR MALINGPING</b>
                    </button>
                </a>
                <a href="/informasi-harga-bahan-pokok/pasar-bayah">
                     <button class="button-pasar mb-3">
                        <b>PASAR BAYAH</b>
                    </button>
                </a>
                <a href="/informasi-harga-bahan-pokok/pasar-citeras">
                     <button class="button-pasar mb-3">
                        <b>PASAR CITERAS</b>
                    </button>
                </a>

            </div>
        </div>

    </section>

@endsection
