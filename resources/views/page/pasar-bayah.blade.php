@extends('layouts.nav')
@section('content')
     <!-- ##### Breadcrumb Area Start ##### -->
    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/pasar.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>Harga Bahan Pokok {{ $pasar->name }}</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item"><a href="/informasi-harga-bahan-pokok">Informasi Harga Bahan Pokok</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $pasar->name }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="post-news-area section-padding-100-0">
        <<div class="container h-100">
            <div class="row h-100 align-items-center">

                <!-- Post Details Content Area -->
                <div class="col-12 col-lg-12">
                    <div class="post-details-content mb-100">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Tanggal Pengamatan</th>
                                    <th>Nama Barang</th>
                                    <th>Satuan</th>
                                    <th>Harga Sebelumnya</th>
                                    <th>Harga Sekarang</th>
                                    <th>Fluktuasi</th>
                                    <th>Keterangan</th>                                   
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach ($price as $item)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td style="text-align: center"><img src="/{{ $item->picture }}" style="max-height: 130px"></td>
                                    <td style="text-align: right">{{ date('d F Y', strtotime($item->tanggal)) }}</td>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->unit_name }}</td>
                                    <td style="text-align: right">{{ number_format($item->harga_sebelumnya) }}</td>
                                    <td style="text-align: right">{{ number_format($item->harga) }}</td>
                                    <td style="text-align: right">
                                        @php
                                            $fluktuasi = ($item->harga - $item->harga_sebelumnya)*100/$item->harga;
                                            echo number_format($fluktuasi,2);
                                            echo "% &nbsp&nbsp&nbsp" ;
                                            if ($fluktuasi < 0) {
                                                echo "<i style=\"color:blue\" class=\"fas fa-arrow-down\"></i>"  ;
                                            }elseif ($fluktuasi == 0.00) {
                                                echo "<i style=\"color:green\" class=\"fas fa-arrows-alt-h\"></i>"  ;
                                            } 
                                            else {
                                                echo "<i style=\"color:red\" class=\"fas fa-arrow-up\"></i>"  ;
                                            };
                                           
                                        @endphp
                                    
                                    </td>
                                    <td>{{ $item->deskripsi }}</td>                                    
                                    
                                </tr>                                
                                @endforeach                      
                            </tbody>                        
                        </table>
                        
                    </div>
                </div>
            </div>
        </div>    
    
    </section>
    <!-- ##### News Area End ##### -->
@endsection	