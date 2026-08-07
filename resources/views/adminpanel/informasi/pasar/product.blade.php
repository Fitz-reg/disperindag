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
                    <h1>Daftar Produk</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="float-sm-right">
                        <a href="/adminpanel/product/create"><button type="button" class="btn btn-warning">Tambah Data Produk</button></a>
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
                                    <th>Nama Produk</th>
                                    <th>Satuan</th>
                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach ($product as $item)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->unit_name }}</td>
                                    <td><img src="/{{ $item->picture }}" class="img-thumbnail" style="width: 200px; hight:auto;"></td>
                                    <td>
                                        <div class="btn-group">
                                  
                                            <a onclick="javascript: return confirm('Data {{ $item->product_name }} mau di hapus?')">
                                              <form role="form" action="/adminpanel/product/{{$item->slug }}/delete" method="POST" autocomplete="on" enctype="multipart/form-data">
                                              @method('delete')
                                                @csrf
                                              <button type="submit" class="btn btn-danger btn-sm">HAPUS</button>&nbsp;&nbsp;
                                              </form>
                                            </a>
                              
                                            <a href="/adminpanel/product/{{ $item->slug }}/edit"><button type="button" class="btn btn-success btn-sm">EDIT</button></a>
                                          </div>
                    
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