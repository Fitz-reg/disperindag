@extends ('layouts.nav')

@section ('content')
<section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/6.jpg);">
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-12">
                <div class="breadcrumb-content">
                    <h2>Kontak</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Kontak Kami</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
                        


<section class="post-news-area section-padding-100-0">
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-lg-7 mr-2">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15861.124388949822!2d106.2459747!3d-6.3576498!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xcfc9fc6bc79e9c4b!2sDinas%20Perindustrian%20dan%20Perdagangan%20Kabupaten%20Lebak!5e0!3m2!1sid!2sid!4v1607318945319!5m2!1sid!2sid" width="600" height="450" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
            </div>
            <div class="col-lg-4">
                <h4 style="color: #003679">{{ strtoupper($dinas->name) }}</h4>
                <div><i style="font-size: 25pt" class="fa fas fa-map-marker">&NonBreakingSpace; &NonBreakingSpace; </i><br>
                    {{ $dinas->address }}
                </div>
                <div><i style="font-size: 25pt" class="fa fab fa-phone">&NonBreakingSpace;  </i>
                    {{ $dinas->phone }}
                </div>
                <div><i style="font-size: 25pt" class="fa fab fa-envelope">&NonBreakingSpace;  </i>
                    {{ $dinas->email }}
                </div>

            </div>
            
        </div>
        <br><br>
    </div>
</section>



@endsection