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
              <h1>Data Persentase Kinerja</h1>
            </div>
            <div class="col-sm-6">
                <ol class="float-sm-right">
                    <a href="/adminpanel/persentase-kinerja/create"><button type="button" class="btn btn-warning">Tambah Data</button></a>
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
              <table id="example2" class="table table-bordered table-striped">
                <thead>
                <tr style="text-align: center">
                  <th>#</th>
                  <th>Tahun</th>
                  <th>Bulan</th>
                  <th>Target</th>
                  <th>Realisasi</th>
                  <th>Option</th>

                </tr>
                </thead>
                <tbody>

                  @foreach ($kinerja as $file)

                <tr>
                  <td scope="row">{{ $loop->iteration }}</td>
                  <td style="text-align: right">{{ $file->tahun }}</td>
                  <td>{{ $file->bulan }}</td>
                  <td style="text-align: right">{{ number_format($file->target,2) }} %</td>
                  <td style="text-align: right">{{ number_format($file->realisasi,2) }} %</td>
                  <td>
                    <div class="btn-group">

                        <a onclick="javascript: return confirm('Apakah data tahun {{ $file->tahun }} akan di hapus?')">
                          <form role="form" action="/adminpanel/persentase-kinerja/{{ $file->id }}/delete" method="POST" autocomplete="on" enctype="multipart/form-data">
                          @method('delete')
                            @csrf
                          <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>&nbsp;&nbsp;
                          </form>
                        </a>

                        <a href="/adminpanel/persentase-kinerja/{{$file->id }}/edit"><button type="button" class="btn btn-success btn-sm"><i class="fas fa-pencil-alt"></i></button></a>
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
