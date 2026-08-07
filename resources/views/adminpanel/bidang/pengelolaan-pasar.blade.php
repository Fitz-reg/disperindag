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
                    <h1>PENGELOLAAN PASAR</h1>
                </div>          
            </div>
        </div>
    </section>
    
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-tabs">
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="bidang-pengelolaan-pasar" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-tabs-one-pengelolaan-pasar-tab" data-toggle="pill" href="#custom-tabs-one-pengelolaan-pasar" role="tab" aria-controls="custom-tabs-one-pengelolaan-pasar" aria-selected="true">Bidang Pengelolaan Pasar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-seksi-1-tab" data-toggle="pill" href="#custom-tabs-one-seksi-1" role="tab" aria-controls="custom-tabs-one-seksi-1" aria-selected="false">Seksi Retribusi Pasar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-seksi-2-tab" data-toggle="pill" href="#custom-tabs-one-seksi-2" role="tab" aria-controls="custom-tabs-one-seksi-2" aria-selected="false">Seksi Kebersihan dan Keamanan Pasar</a>
                            </li>

                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="bidang-pengelolaan-pasarContent">
                            <div class="tab-pane fade show active" id="custom-tabs-one-pengelolaan-pasar" role="tabpanel" aria-labelledby="custom-tabs-one-pengelolaan-pasar-tab">
                                <form role="form" action="/adminpanel/bidang/pengelolaan-pasar/{{ $pengelolaan_pasar->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf              
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $pengelolaan_pasar->tugas }}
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
                                <form role="form" action="/adminpanel/bidang/seksiretribusi/{{ $seksiretribusi->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf              
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $seksiretribusi->tugas }}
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
                                <form role="form" action="/adminpanel/bidang/seksikebersihan/{{ $seksikebersihan->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf              
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $seksikebersihan->tugas }}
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