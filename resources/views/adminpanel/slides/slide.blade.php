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
              <h1>Slide Show Home</h1>
            </div>
            <div class="col-sm-6">
                <ol class="float-sm-right">
                    <a href="/adminpanel/slide/create"><button type="button" class="btn btn-warning">Tambah Slide</button></a>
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
                    <th>Photo</th>
                    <th>Deskripsi</th>
                    <th>Link</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                  @foreach ($slide as $file)
                  
                <tr>
                  <td scope="row">{{ $loop->iteration }}</td>
                  <td><img style="width: 20%" src="/{{ $file->photo }}"></td>
                  <td>{{ $file->deskripsi }}</td>
                  <td>{{ $file->link }}</td>
                  <td>
                    <div class="btn-group">
              
                        <a onclick="javascript: return confirm('Apakah slide {{ $file->deskripsi }} akan di hapus?')">
                          <form role="form" action="/adminpanel/slide/{{ $file->id }}/delete" method="POST" autocomplete="on" enctype="multipart/form-data">
                          @method('delete')
                            @csrf
                          <button type="submit" class="btn btn-danger btn-sm">HAPUS</button>&nbsp;&nbsp;
                          </form>
                        </a>
          
                        <a href="/adminpanel/slide/{{$file->id }}/edit"><button type="button" class="btn btn-success btn-sm">EDIT</button></a>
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