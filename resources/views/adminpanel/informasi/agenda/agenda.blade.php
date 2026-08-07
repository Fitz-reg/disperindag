@extends('layouts.app')
@section('content')

<div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6" style="color: #004165">
              <div class="col-sm-4">            
                @if(session()->has('success'))
                <div class="alert alert-success ">
                    {{ session()->get('success') }}
                </div> 
                @endif
              </div>
              <h1>Agenda</h1>
            </div>
            <div class="col-sm-6">
                <ol class="float-sm-right">
                    <a href="/adminpanel/agenda/create"><button type="button" class="btn btn-warning">Tambah Kegiatan</button></a>
                </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>
  
  <!-- Content Header (Page header) -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            
            <!-- /.card-header -->
            <div class="card-body">
              <table class="table table-bordered table-striped">
                <thead>
                <tr style="text-align: center">
                  <th>#</th>
                  <th>Tanggal</th>
                  <th>Kegiatan</th>
                  <th>Kategori</th>
                  <th>Lokasi</th>
                  <th>Opsi</th>
                </tr>
                </thead>
                <tbody>

                  @foreach ($agenda as $file)
                  
                <tr>
                  <td scope="row">{{ $loop->iteration }}</td>
                  <td>{{ $file->tanggal }}</td>
                  <td>{{ $file->kegiatan }}</td>
                  <td>{{ $file->kategori }}</td>
                  <td>{{ $file->lokasi }}</td>
                  <td>
                    <div class="btn-group">
              
                        <a onclick="javascript: return confirm('Apakah kegiatan ini akan di hapus?')">
                          <form role="form" action="/adminpanel/agenda/{{ $file->id }}/delete" method="POST" autocomplete="on" enctype="multipart/form-data">
                          @method('delete')
                            @csrf
                          <button type="submit" class="btn btn-danger btn-sm">HAPUS</button>&nbsp;&nbsp;
                          </form>
                        </a>
          
                        <a href="/adminpanel/agenda/{{$file->id }}/edit"><button type="button" class="btn btn-success btn-sm">EDIT</button></a>
                      </div>

                  </td>
                </tr>

                @endforeach

                </tbody>
                
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
       
      </div>

    </div>
  </section>
 
</div>


@endsection