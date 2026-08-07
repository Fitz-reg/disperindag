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
                    <h1>SEKRETARIAT</h1>
                </div>          
            </div>
        </div>
    </section>
    
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-tabs">
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="bidang-sekretariat" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-tabs-one-sekretariat-tab" data-toggle="pill" href="#custom-tabs-one-sekretariat" role="tab" aria-controls="custom-tabs-one-sekretariat" aria-selected="true">Sekretariat</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-Subbag-Program-tab" data-toggle="pill" href="#custom-tabs-one-Subbag-Program" role="tab" aria-controls="custom-tabs-one-Subbag-Program" aria-selected="false">Sub Bagian Program</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-Subbag-Keuangan-tab" data-toggle="pill" href="#custom-tabs-one-Subbag-Keuangan" role="tab" aria-controls="custom-tabs-one-Subbag-Keuangan" aria-selected="false">Sub Bagian Keuangan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-Subbag-UmumKepegawaian-tab" data-toggle="pill" href="#custom-tabs-one-Subbag-UmumKepegawaian" role="tab" aria-controls="custom-tabs-one-Subbag-UmumKepegawaian" aria-selected="false">Sub Bagian Umum dan Kepegawaian</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="bidang-sekretariatContent">
                            <div class="tab-pane fade show active" id="custom-tabs-one-sekretariat" role="tabpanel" aria-labelledby="custom-tabs-one-sekretariat-tab">
                                <form role="form" action="/adminpanel/bidang/sekretariat/{{ $sekretariat->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf              
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $sekretariat->tugas }}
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
                            <div class="tab-pane fade" id="custom-tabs-one-Subbag-Program" role="tabpanel" aria-labelledby="custom-tabs-one-Subbag-Program-tab">
                                <form role="form" action="/adminpanel/bidang/subbagprogram/{{ $subbagprogram->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf              
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $subbagprogram->tugas }}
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
                            <div class="tab-pane fade" id="custom-tabs-one-Subbag-Keuangan" role="tabpanel" aria-labelledby="custom-tabs-one-Subbag-Keuangan-tab">
                                <form role="form" action="/adminpanel/bidang/subbagkeuangan/{{ $subbagkeuangan->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf              
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $subbagkeuangan->tugas }}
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
                            <div class="tab-pane fade" id="custom-tabs-one-Subbag-UmumKepegawaian" role="tabpanel" aria-labelledby="custom-tabs-one-Subbag-UmumKepegawaian-tab">
                                <form role="form" action="/adminpanel/bidang/subbagumum/{{ $subbagumum->slug }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                                    @method('patch')
                                    @csrf              
                                    <div class="card-body pad">
                                        <div class="mb-3">
                                        <textarea class="form-control textarea" name="tugas" id="tugas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                                        {{ $subbagumum->tugas }}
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