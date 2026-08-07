@extends('layouts.app')
@section('content')

<div class="content-wrapper">

        
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <div class="col-sm-4">            
                        @if(session()->has('success'))
                        <div class="alert alert-success ">
                            {{ session()->get('success') }}
                        </div> 
                        @endif
                    </div>
                </div>          
            </div>
        </div>
    </section>
    <section class="content mt-3">
        <div class="container-fluid">
            <div class="row">
        
                <div class="col-md-6">
        
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">PROFILE DINAS</h3>
                        </div>
            
                        <form role="form" action="/adminpanel/profile-dinas/{{ $dinas->id }}/update" method="POST" autocomplete="on" enctype="multipart/form-data">
                            @csrf           
                            @method('patch')
                            <div class="card-body">                
                                
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="name" class="col-sm-3 col-form-label">Nama Instansi</label>
                                        <div class="input-group col-sm-9">
                                            <input type="text" name="name" id="name" value="{{ $dinas->name }}" class="form-control" required autofocus>
                                        </div>
                                    </div>
                                    @error('name')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="address" class="col-sm-3 col-form-label">Alamat Instansi</label>
                                        <div class="input-group col-sm-9">
                                            <input type="text" name="address" id="address" value="{{ $dinas->address }}" class="form-control" required autofocus>
                                        </div>
                                    </div>
                                    @error('address')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="email" class="col-sm-3 col-form-label">E-Mail</label>
                                        <div class="input-group col-sm-9">
                                            <input type="email" name="email" id="email" value="{{ $dinas->email }}" class="form-control" required autofocus>
                                        </div>
                                    </div>
                                    @error('email')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="phone" class="col-sm-3 col-form-label">Telepon</label>
                                        <div class="input-group col-sm-9">
                                            <input type="text" name="phone" id="phone" value="{{ $dinas->phone }}" class="form-control" autofocus>
                                        </div>
                                    </div>
                                    @error('phone')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="facebook" class="col-sm-3 col-form-label">Facebook</label>
                                        <div class="input-group col-sm-9">
                                            <input type="text" name="facebook" id="facebook" value="{{ $dinas->facebook }}" class="form-control" autofocus>
                                        </div>
                                    </div>
                                    @error('facebook')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="twitter" class="col-sm-3 col-form-label">Twitter</label>
                                        <div class="input-group col-sm-9">
                                            <input type="text" name="twitter" id="twitter" value="{{ $dinas->twitter }}" class="form-control" autofocus>
                                        </div>
                                    </div>
                                    @error('twitter')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="youtube" class="col-sm-3 col-form-label">Youtube</label>
                                        <div class="input-group col-sm-9">
                                            <input type="text" name="youtube" id="youtube" value="{{ $dinas->youtube }}" class="form-control" autofocus>
                                        </div>
                                    </div>
                                    @error('youtube')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <div class="form-group row">
                                        <label for="instagram" class="col-sm-3 col-form-label">Instagram</label>
                                        <div class="input-group col-sm-9">
                                            <input type="text" name="instagram" id="instagram" value="{{ $dinas->instagram }}" class="form-control" autofocus>
                                        </div>
                                    </div>
                                    @error('instagram')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                                </div>
                            
                                <div class="footer justify-content-between">                                      
                                    <div class="float-sm-right">
                                        <button type="submit" class="btn btn-success">Ubah</button>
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