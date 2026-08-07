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
                    <h4>Edit Data Realisasi Anggaran</h4>
                    


                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><b> </b></h3>
                        </div>
                        
                        <form role="form" action="/adminpanel/realisasi-anggaran/{{ $RealisasiAnggaran->id }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class="card-body">
                                
                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Deskripsi</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" name="uraian" id="uraian" value="{{ $RealisasiAnggaran->uraian }}" required autofocus>
                                        </div>
                                    </div>
                                    @error('uraian')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>         
                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Anggaran</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" style="text-align:right;" name="anggaran" id="anggaran" value="{{ $RealisasiAnggaran->anggaran }}" required autofocus>
                                        </div>
                                    </div>
                                    @error('anggaran')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>         
                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Realisasi</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" style="text-align:right;" name="realisasi" id="realisasi"  value="{{ $RealisasiAnggaran->realisasi }}" Required autofocus>
                                        </div>
                                    </div>
                                    @error('realisasi')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>                                       
                                <div class="form-group">
                                    <div class="form-group row"><label class="col-sm-3 col-form-label">Tahun</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" style="text-align:right;" name="tahun" id="tahun"  value="{{ $RealisasiAnggaran->tahun }}" Required autofocus>
                                        </div>
                                    </div>
                                    @error('tahun')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>         
                                
                                <div class="footer justify-content-between">
                                    <div class="float-sm-left">
                                        <a href="/adminpanel/realisasi-anggaran" class="btn btn-danger">Cancel</a>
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