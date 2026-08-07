@extends('layouts.nav')
@section('content')

    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(/assets/img/bg-img/agenda.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>Agenda</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Agenda</li>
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
                <div class="col-12 align-items-center">
                    <div class="post-details-content mb-100" style="text-align: center">
                        <h3 class="mb-5">
                            AGENDA KEGIATAN DINAS PERINDUSTRIAN DAN PERDAGANGAN <br>
                            KABUPATEN LEBAK
                        </h3>
                            
                        <style>
                            .body{
                            font-family: Calibri, sans-serif;
                            font-family: 'Roboto Condensed', sans-serif;
                            font-size: 18pt;
                            color: rgb(22, 0, 75);
                            }
                            @media only screen and (min-width: 600px) {
                            .cld-main{
                                width: 300px;
                            }
                            }
                            @media only screen and (min-width: 768px) {
                            .cld-main{
                                width: 700px;
                            }
                            }
                            @media only screen and (min-width: 900px) {
                            .cld-main{
                                width: 768px;
                            }
                            }
                            @media only screen and (min-width: 1200px) {
                            .cld-main{
                                width: 1000px;
                            }
                            }
                            @media only screen and (min-width: 1300px) {
                            .cld-main{
                                width: 1100px;
                            }
                            }
                            .cld-main a{
                                color: #0080FF;
                            }
                            .cld-main svg{
                                fill: #0080FF;
                            }
                                .cld-datetime{
                                position: relative;
                                width: 100%;
                                min-width: 100px;
                                max-width: 300px;
                                
                                margin: auto;
                                overflow: hidden;
                                }
                                .cld-datetime .today{
                                position: relative;
                                float: left;
                                width: calc(100% - 40px);
                                margin: auto;
                                text-align: center;
                                font-size: 20pt
                                }
                                .cld-nav{
                                position: relative;
                                width: 20px;
                                height: 20px;
                                margin-top: 2px;
                                }
                                .cld-nav:hover{
                                cursor: pointer;
                                }
                                .cld-nav:hover svg{
                                    fill:  #002b57;
                                }
                                .cld-rwd{
                                float: left;
                                }
                                .cld-fwd{
                                float: right;
                                margin-bottom: 48pt
                                }
                                .cld-nav svg:hover{
                                    fill: orange;   
                                }
                            .cld-labels, .cld-days{
                                padding-left: 0;
                            }
                                .cld-label, .cld-day{
                                box-sizing: border-box;
                                display: inline-block;
                                width: 14.28%;
                                font-size: 16pt; 
                                text-align: center;
                                }
                                .cld-day{
                                border: 1px solid#eee;                              
                                font-size: 16pt; 
                                }
                                .cld-day.today .cld-number{
                                background: #002b57;
                                color: #fff;
                                
                                }
                                .cld-day.disableDay{
                                opacity: 0.5;
                                }
                                .cld-day.nextMonth, .cld-day.prevMonth{
                                opacity: 0.33;
                                }
                                .cld-number{
                                    position: relative;
                                    margin: 0;
                                    padding: 10px;
                                }
                                    .cld-title{
                                    position: absolute;
                                    z-index: 5;
                                    display: none;
                                    top: 35px;
                                    left: 0;
                                    padding: 5px 10px;
                                    background: #fff;
                                    white-space: nowrap;
                                    border: 1px solid #ccc;
                                    border-radius: 5px;
                                    
                                    }
                                    .cld-number:hover .cld-title{
                                    display: block;
                                    
                                    }
                                    .cld-title::before{
                                    content: '';
                                    position: absolute;
                                    top: -7.5px; left: 10px;
                                    width: 0;
                                    height: 0;
                                    border-left: 7.5px solid transparent;
                                    border-right: 7.5px solid transparent;
                                      
                                    border-bottom: 7.5px solid #ccc;
                                    }
                                    .cld-number.eventday{
                                    font-weight: bold;
                                    color: #0080FF;
                                    }
                                    .cld-number.eventday:hover{
                                    cursor: pointer;
                                    
                                    background: #eee;
                                    }
                                    .today .cld-number.eventday:hover{
                                    background: #005EFF;
                                    }

                        </style>
                        <div style="font-size: 16pt" id="caleandar"></div>
                        
                    </div>
                </div>                
                   
            </div>
        </div>  
 
    <script type="text/javascript" src="/assets/js/caleandar.js"></script>
    <script>
        var events = [
            @php foreach ($agenda as $item){
                echo "{'Date': new Date(";echo date('Y',strtotime($item->tanggal)); echo ","; echo date('m',strtotime($item->tanggal))-1;echo ","; echo date('d',strtotime($item->tanggal));echo "), 'Title': '<p style=\"text-align:left; color:red\">$item->kategori: $item->kegiatan <br> Lokasi: $item->lokasi </p>'},";
            }; @endphp     
        ];
        var settings = {};
        var element = document.getElementById('caleandar');
        caleandar(element, events, settings);

    </script>
@endsection	


