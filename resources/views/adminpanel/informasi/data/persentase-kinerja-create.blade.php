@extends('layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 mt-3">

                    @if(session()->has('success'))

                    <div class="alert  alert-success ">
                        {{ $session()->get('success') }}
                    </div>

                    @endif
                    @if (session('error'))<div style="text-align: center" class="alert alert-danger mt-12" role="alert">{{ session('error') }}</div>  @endif
                    <h4>Tambah Data Persentase Kinerja</h4>



                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><b> </b></h3>
                        </div>

                        <form role="form" action="/adminpanel/persentase-kinerja/store" method="POST" autocomplete="on" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">

                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Tahun</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" name="tahun" id="tahun" value="{{ Date('Y') }}"  autofocus>
                                        </div>
                                    </div>
                                    @error('tahun')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Bulan</label>
                                        <div class="col-sm-9">
                                            <select class="form-control" style="width: 100%;" name="bulan" id="bulan" required autofocus></div>
                                                <option value="Januari">Januari</option>
                                                <option value="Februari">Februari</option>
                                                <option value="Maret">Maret</option>
                                                <option value="April">April</option>
                                                <option value="Mei">Mei</option>
                                                <option value="Juni">Juni</option>
                                                <option value="Juli">Juli</option>
                                                <option value="Agustus">Agustus</option>
                                                <option value="September">September</option>
                                                <option value="Oktober">Oktober</option>
                                                <option value="November">November</option>
                                                <option value="Desember">Desember</option>
                                            </select>
                                        </div>
                                    </div>
                                    @error('bulan')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Target</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" name="target" id="target" value="0"  autofocus>
                                        </div>
                                    </div>
                                    @error('target')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Realisasi</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" name="realisasi" id="realisasi" value="0" autofocus>
                                        </div>
                                    </div>
                                    @error('realisasi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>

                                <div class="footer justify-content-between">
                                    <div class="float-sm-left">
                                        <a href="/adminpanel/persentase-kinerja" class="btn btn-danger">Cancel</a>
                                    </div>
                                    <div class="float-sm-right">
                                        <button type="submit" class="btn btn-success">Simpan</button>
                                    </div>
                                </div>
                            </div>

                        </form>


                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
