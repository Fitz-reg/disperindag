@extends('layouts.app')
@section('content')
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">Profile Administrator</h1>
                    </div>
            
                </div>
            </div>
        </div>
      
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    <img class="profile-user-img img-fluid img-circle"
                                        src="/{{ Auth::user()->photo }}">
                                </div>
                                <h3 class="profile-username text-center">{{ Auth::user()->name }}</h3>
                                <p class="text-muted text-center">Administrator</p>
                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                    <strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong> <a class="float-right">{{ Auth::user()->address }}</a>        
                                    </li>        
                                    <li class="list-group-item">        
                                    <strong><i class="fas fa-envelope mr-1"></i> email</strong> <a class="float-right">{{ Auth::user()->email }}</a>        
                                    </li>
                                    <li class="list-group-item">
                                    <strong><i class="fab fa-whatsapp mr-1"></i> whatsapp</strong> <a class="float-right">{{ Auth::user()->whatsapp }}</a>        
                                    </li>        
                                </ul>      
                                <a href="/adminpanel/ubah-profile/{{ Auth::user()->username }}" class="btn btn-primary btn-block"><b>Ubah Profile</b></a>        
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
    </div>

@endsection