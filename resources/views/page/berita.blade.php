@extends('layouts.nav')
@section('content')
    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/13.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>News</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">News</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ##### News Area Start ##### -->
    <section class="news-area section-padding-100">
        <div class="container">
            <div class="row">
                <!-- Single News Area -->
                <div class="col-12 col-lg-8">

                    @foreach ($news as $item)

                    <div class="single-blog-area mb-70">
                        <div class="blog-thumbnail">
                            <a href="/news/{{ $item->slug }}"><img src="/{{ $item->photo }}" alt=""></a>
                        </div>
                        <div class="blog-content">
                            <span>{{ date('d M Y', strtotime($item->updated_at)) }}</span>
                            <a href="/news/{{ $item->slug }}" class="post-title">{{ $item->title }}</a>
                            <div class="blog-meta">
                                <a href="#" class="post-author"><img src="/assets/img/core-img/pencil.png" alt="">{{ $item->writer }}</a>

                            </div>
                        </div>
                        {!! substr($item->body,0,476) !!}... <a href="/news/{{ $item->slug }}">Selengkapnya</a>
                    </div>
                    
                    @endforeach
                    
                    <nav aria-label="Page navigation">
                        {{ $news->links() }}
                    </nav>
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
                                            <img src="{{ $item->photo }}">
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