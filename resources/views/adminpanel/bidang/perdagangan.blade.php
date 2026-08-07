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
                    <h1>PERDAGANGAN</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-tabs">
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="bidang-perdagangan" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-tabs-one-perdagangan-tab" data-toggle="pill" href="#custom-tabs-one-perdagangan" role="tab" aria-controls="custom-tabs-one-perdagangan" aria-selected="true">Bidang Perdagangan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-seksi-1-tab" data-toggle="pill" href="#custom-tabs-one-seksi-1" role="tab" aria-controls="custom-tabs-one-seksi-1" aria-selected="false">Seksi Sarana dan Pelaku Distribusi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-seksi-2-tab" data-toggle="pill" href="#custom-tabs-one-seksi-2" role="tab" aria-controls="custom-tabs-one-seksi-2" aria-selected="false">Seksi Pengendalian Barang Pokok dan Penting</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-seksi-3-tab" data-toggle="pill" href="#custom-tabs-one-seksi-3" role="tab" aria-controls="custom-tabs-one-seksi-3" aria-selected="false">Seksi Penggunaan dan Pemasaran Produk Dalam Negeri (P3DN)</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="bidang-perdaganganContent">
                            <div class="tab-pane fade show active" id="custom-tabs-one-perdagangan" role="tabpanel" aria-labelledby="custom-tabs-one-perdagangan-tab">
                                <form role="form" action="/adminpanel/bidang/perdagangan/{{ $perdagangan->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $perdagangan->tugas }}
                                        </textarea>
                                        </div>@error('tugas')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="justify-content-between">
                                        <div class="form-group">
                                            <div class="form-group row float-sm-right mr-3">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="custom-tabs-one-seksi-1" role="tabpanel" aria-labelledby="custom-tabs-one-seksi-1-tab">
                                <form role="form" action="/adminpanel/bidang/seksipengembanganusaha/{{ $seksipengembanganusaha->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $seksipengembanganusaha->tugas }}
                                        </textarea>
                                        </div>@error('tugas')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="justify-content-between">
                                        <div class="form-group">
                                            <div class="form-group row float-sm-right mr-3">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="custom-tabs-one-seksi-2" role="tabpanel" aria-labelledby="custom-tabs-one-seksi-2-tab">
                                <form role="form" action="/adminpanel/bidang/seksipengadaan/{{ $seksipengadaan->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $seksipengadaan->tugas }}
                                        </textarea>
                                        </div>@error('tugas')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="justify-content-between">
                                        <div class="form-group">
                                            <div class="form-group row float-sm-right mr-3">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="custom-tabs-one-seksi-3" role="tabpanel" aria-labelledby="custom-tabs-one-seksi-3-tab">
                                <form role="form" action="/adminpanel/bidang/seksiperlindungankonsumen/{{ $seksiperlindungankonsumen->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $seksiperlindungankonsumen->tugas }}
                                        </textarea>
                                        </div>@error('tugas')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="justify-content-between">
                                        <div class="form-group">
                                            <div class="form-group row float-sm-right mr-3">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


  </div>
@endsection
