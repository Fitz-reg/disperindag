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
                    <h1>Daftar Pasar</h1>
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
                                    <th>Alamat</th>
                                    <th>Pengelola</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach ($pasar as $item)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>{{$item->pengelola}}</td>
                                    <td>
                                        <a href="/adminpanel/{{$item->slug}}/edit">
                                            <button type="button" class="btn-success"> Edit</button>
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