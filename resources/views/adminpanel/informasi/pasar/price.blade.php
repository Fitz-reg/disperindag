@extends('layouts.app')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <div class="col-sm-5">            
                        @if(session()->has('success'))
                        <div class="alert alert-success ">
                            {{ session()->get('success') }}
                        </div> 
                        @endif
                    </div>
                    <h1>Daftar Harga</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="float-sm-right">
                        <a href="/adminpanel/price/create"><button type="button" class="btn btn-warning">Tambah Data</button></a>
                    </ol>
                </div>               
            </div>
        </div>
    </section>


    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <div class="card">
                   
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pasar</th>
                                    <th>Gambar</th>
                                    <th>Tanggal Pengamatan</th>
                                    <th>Nama Barang</th>
                                    <th>Satuan</th>
                                    <th>Harga Sebelumnya</th>
                                    <th>Harga Sekarang</th>
                                    <th>Fluktuasi</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach ($price as $item)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td style="text-align: center"><img src="/{{ $item->picture }}" style="max-height:130px"></td>
                                    <td style="text-align: right">{{ date('d F Y', strtotime($item->tanggal)) }}</td>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->unit_name }}</td>
                                    <td style="text-align: right">{{ number_format($item->harga_sebelumnya) }}</td>
                                    <td style="text-align: right">{{ number_format ($item->harga) }}</td>
                                    <td style="text-align: right">{{ number_format((($item->harga - $item->harga_sebelumnya)*100/$item->harga),2)  }}%</td>
                                    <td>{{ $item->deskripsi }}</td>
                                    
                                    <td>
                                        <a href="/adminpanel/price/{{ $item->id }}/edit">
                                            <button type="button" class="btn btn-success btn-sm mb-1"><i class="far fa-edit"></i></button>
                                        </a>
                                        <a onclick="javascript: return confirm('Data {{ $item->product_name }} di {{ $item->name }} mau di hapus?')">
                                            <form role="form" action="/adminpanel/price/{{$item->id }}/delete" method="POST" autocomplete="on" enctype="multipart/form-data">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm"><i class="far fa-trash-alt"></i></button>&nbsp;&nbsp;
                                            </form>
                                        </a>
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

  </div>
@endsection