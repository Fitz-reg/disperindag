@extends('layouts.app')
@section('content')

<div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6" style="color: #004165">
              <div class="col-sm-6">
                @if(session()->has('success'))
                <div class="alert alert-success ">
                    {{ session()->get('success') }}
                </div>
                @endif
                @if (session('error'))<div style="text-align: center" class="alert alert-danger mt-12" role="alert">{{ session('error') }}</div>  @endif
              </div>
              <h1>Data Realisasi Anggaran (%)</h1>
            </div>
            <div class="col-sm-6">
                <ol class="float-sm-right">
                    <a href="/adminpanel/realisasi-anggaran/create"><button type="button" class="btn btn-warning">Tambah Data</button></a>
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
                  <th>Description</th>
                  <th>Anggaran (%)</th>
                  <th>Realisasi (%)</th>
                  <th>Tahun</th>
                  <th>Option</th>
                </tr>
                </thead>
                <tbody>

                  @foreach ($realisasi as $file)

                <tr>
                  <td scope="row">{{ $loop->iteration }}</td>
                  <td>{{ $file->uraian }}</td>
                  <td style="text-align: right">{{ number_format($file->anggaran,2) }}</td>
                  <td style="text-align: right">{{ number_format($file->realisasi,2) }}</td>
                  <td style="text-align: right">{{ ($file->tahun) }} </td>
                  <td>
                    <div class="btn-group">

                        <a onclick="javascript: return confirm('Apakah data tahun {{ $file->uraian }} akan di hapus?')">
                          <form role="form" action="/adminpanel/realisasi-anggaran/{{ $file->id }}/delete" method="POST" autocomplete="on" enctype="multipart/form-data">
                          @method('delete')
                            @csrf
                          <button type="submit" class="btn btn-danger btn-sm">HAPUS</button>&nbsp;&nbsp;
                          </form>
                        </a>

                        <a href="/adminpanel/realisasi-anggaran/{{$file->id }}/edit"><button type="button" class="btn btn-success btn-sm">EDIT</button></a>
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
