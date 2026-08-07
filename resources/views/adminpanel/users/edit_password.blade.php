@extends('layouts.app')
@section('content')
<div class="content-wrapper">
  <br>
    
    <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6">

              <div class="card card-info">
                <div class="card-header">
                  EDIT PASSWORD
                </div>
                <form role="form" action="/adminpanel/update-password/{{ $user->username }}" method="POST" autocomplete="on" enctype="multipart/form-data">
                    @method('patch')
                    @csrf
                  <div class="card-body">
                    @if (session('error'))<div style="text-align: center" class="alert alert-danger mt-12" role="alert">{{ session('error') }}</div>  @endif
                    @if (session('message'))<div style="text-align: center" class="alert alert-info mt-12" role="alert">{{ session('message') }}</div>  @endif
                    <div class="form-group row">
                        <label for="current_password" class="col-sm-4 col-form-label">Password Lama </label>
                        <div class="col-sm-8">
                          <input type="password" class="form-control" name="current_password" id="current_password">
                         
                        </div>   
                    </div>
                   
                    <div class="form-group row">
                        <label for="new_password" class="col-sm-4 col-form-label">Password Baru</label>
                        <div class="col-sm-8">
                            <input type="password" class="form-control" name="new_password" id="new_password">
                        </div>
                    </div> @error('new_password')<div class="text-danger mt-2">{{ $message }}</div>@enderror            
                    <div class="form-group row">
                        <label for="new_password_confirmation" class="col-sm-4 col-form-label">Konfirmasi Password Baru</label>
                        <div class="col-sm-8">
                            <input type="password" class="form-control" name="new_password_confirmation" id="new_password_confirmation">
                        </div>
                    </div> @error('new_password_confirmation')<div class="text-danger mt-2">{{ $message }}</div>@enderror            
                       
                    
                  </div>

                  <div class="card-footer justify-content-between">
                    <div class="float-sm-left">
                        <a href="/adminpanel" class="btn btn-danger">Kembali</a>
                    </div>
                    <div class="float-sm-right">
                        <button type="submit" class="btn btn-success">Simpan</button>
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