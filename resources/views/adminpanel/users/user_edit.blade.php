@extends('layouts.app')
@section('content')
<div class="content-wrapper"><br>

    <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6">

              <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">Edit Profile</h3>
                </div>
                <form role="form" action="/adminpanel/edit-profile/{{ $user->username }}" method="POST" autocomplete="on" enctype="multipart/form-data">
                    @method('patch')
                    @csrf
                  <div class="card-body">
                    <div class="form-group row">
                        <label for="alamat" class="col-sm-2 col-form-label">Photo</label>
                        <div class="col-sm-10">
                          <input type="file" class="form-control" name="photo" id="photo">
                        </div>
                      </div>
                      <div class="form-group row">
                          <label for="alamat" class="col-sm-2 col-form-label">Nama Lengkap</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" name="name" id="name" value="{{ $user->name }}" required autofocus>
                          </div>
                      </div>
                    <div class="form-group row">
                      <label for="address" class="col-sm-2 col-form-label">Alamat</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="address" id="address" value="{{ $user->address }}" required autofocus>
                      </div>
                    </div>
                    <div class="form-group row">
                        <label for="alamat" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" name="email" id="email" value="{{ $user->email }}" required autofocus>
                        </div>
                      </div>
                    <div class="form-group row">
                        <label for="alamat" class="col-sm-2 col-form-label">Whatsapp</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" name="whatsapp" id="whatsapp" value="{{ $user->whatsapp }}" required autofocus>
                        </div>
                      </div>                 

                  </div>

                  <div class="card-footer justify-content-between">
                    <div class="float-sm-left">
                        <a href="/adminpanel" class="btn btn-danger">Cancel</a>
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