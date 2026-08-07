@extends('layouts.nav')
@section('content')

<style>    
   
    @media only screen and (min-width: 720px) {
        .aing{        
        width: 100%;
        height: 760px;
    }}
    @media only screen and (max-width: 500px) {
    .aing{        
        width: 350px;
        height: 430px;
    }}
</style>

<embed class="aing" type="application/pdf" src="/assets/documents/regulasi/{{ $regulasi->filename }}"></embed>

@endsection	
