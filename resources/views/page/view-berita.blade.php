@extends('layouts.nav')
@section('content')
     <!-- ##### Breadcrumb Area Start ##### -->
    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/13.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>News</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $news->title }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Breadcrumb Area End ##### -->

    <!-- ##### Post Area Start ##### -->
    <section class="post-news-area section-padding-100-0">
        <div class="container">
            <div class="row">
                <!-- Post Details Content Area -->
                <div class="col-12 col-lg-8">
                    <div class="post-details-content mb-100">
                        <img src="/{{ $news->photo }}" alt="">
                        <p>{!! $news->body !!}</p>
                        
                    </div>
                </div>



                <!-- Sidebar Area -->
                <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                    <div class="sidebar-area">

                        <!-- Single Sidebar Widget -->
                        <div class="single-widget-area search-widget">
                            <form action="" method="">
                                <input type="search" name="search" placeholder="Search">
                                <button type="submit">Search</button>
                            </form>
                        </div>


                        <!-- Single Sidebar Widget -->
                        <div class="single-widget-area">
                            <div class="widget-heading">
                                <div class="line"></div>
                                <h4>Berita Lainnya</h4>
                            </div>

                            <div class="news-content">                                
           
                                <div class="news-content">
                                    @foreach ($post as $item)
                                        
                                    <div class="single-news-area d-flex align-items-center">
                                        <div class="news-thumbnail">
                                            <img src="/{{ $item->photo }}">
                                        </div>
                                        <div class="news-content">
                                            <span>{{ date('d M Y', strtotime($item->updated_at)) }}</span>
                                            <a href="/news/{{ $item->slug }}" class="post-title">{{ $item->title }}</a>
                                            <div class="news-meta">
                                                <a href="#" class="post-author"><img src="/assets/img/core-img/pencil.png" alt=""> {{ $item->writer }}</a>                                             
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                                    
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### News Area End ##### -->
@endsection	