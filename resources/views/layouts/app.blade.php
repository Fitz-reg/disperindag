<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
        <meta charset="utf-8" />
        <title>ADMINPANEL | DISPERINDAG</title>
        <link rel="shortcut icon" href="/assets/images/icon/favicon.png" type="image/x-icon" />
        <link rel="stylesheet" href="/assets/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
        <link rel="stylesheet" href="/assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        <link rel="stylesheet" href="/assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
        <link rel="stylesheet" href="/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.css">
        <link rel="stylesheet" href="/assets/plugins/jqvmap/jqvmap.min.css">
        <link rel="stylesheet" href="/assets/dist/css/adminlte.min.css">
        <link rel="stylesheet" href="/assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
        <link rel="stylesheet" href="/assets/plugins/daterangepicker/daterangepicker.css">
        <link rel="stylesheet" href="/assets/plugins/summernote/summernote-bs4.css">
        <script src="/ckeditor/ckeditor.js"></script>

        <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    </head>

    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper">
            <nav class="main-header navbar navbar-expand navbar-white navbar-light">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                    </li>
                </ul>

                <form class="form-inline ml-3">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <ul class="navbar-nav ml-auto">
                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{ Auth::user()->name }} <span class="caret"></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                        <a class="dropdown-item" href="/adminpanel/edit-password/{{ Auth::user()->username }}">Ubah Password</a>
                        <a class="dropdown-item" href="/logout"
                            onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();">Logout
                        </a>
                        <form id="logout-form" action="/logout" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </ul>

            </nav>

            <aside class="main-sidebar sidebar-dark-primary elevation-4">

                <a href="/adminpanel" class="brand-link">
                    <img src="/assets/images/logo1.png"
                        style="opacity: .8">
                </a>

                <div class="sidebar">

                    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                        <div class="image">
                            <img src="/{{ Auth::user()->photo }}" class="img-circle elevation-2" alt="User Image">
                        </div>
                        <div class="info">
                            <a href="#" class="d-block">{{ Auth::user()->name }}</a>
                        </div>
                    </div>

                    <nav class="mt-2">


                        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="profile" data-accordion="false">

                            <li class="nav-item">
                                <a href="/adminpanel/slide-show" class="nav-link{{ request()->is('adminpanel/slide-show') ? ' active':'' }}">
                                <i class="nav-icon fas fa-sliders-h"></i><p>Slide Show</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/adminpanel/persentase-kinerja" class="nav-link{{ request()->is('adminpanel/persentase-kinerja') ? ' active':'' }}">
                                <i class="nav-icon fas fa-chart-bar"></i><p>Persentase Kinerja</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/adminpanel/realisasi-anggaran" class="nav-link{{ request()->is('adminpanel/realisasi-anggaran') ? ' active':'' }}">
                                <i class="nav-icon fas fa-chart-line"></i><p>Realisasi Anggaran</p>
                                </a>
                            </li>

                            <li class="nav-item has-treeview{{ request()->is('adminpanel/visi-misi') || request()->is('adminpanel/sejarah-singkat') || request()->is('adminpanel/tupoksi') || request()->is('adminpanel/struktur-organisasi') || request()->is('adminpanel/rensra') || request()->is('adminpanel/renja') || request()->is('adminpanel/layanan') || request()->is('adminpanel/profile-dinas') ? ' menu-open':''}}">

                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-chevron-circle-down"></i>
                                    <p>Profile<i class="right fas fa-angle-left"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/adminpanel/profile-dinas" class="nav-link{{ request()->is('adminpanel/profile-dinas') ? ' active':'' }}">
                                            <i class="fas fa-city nav-icon"></i><p>Profile Dinas</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/visi-misi" class="nav-link{{ request()->is('adminpanel/visi-misi') ? ' active':'' }}">
                                            <i class="fas fa-bookmark nav-icon"></i><p>Visi-Misi</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/sejarah-singkat" class="nav-link{{ request()->is('adminpanel/sejarah-singkat') ? ' active':'' }}">
                                            <i class="fas fa-landmark nav-icon"></i><p>Sejarah Singkat</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/tupoksi" class="nav-link{{ request()->is('adminpanel/tupoksi') ? ' active':'' }}">
                                            <i class="fas fa-cogs nav-icon"></i><p>Tupoksi</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/struktur-organisasi" class="nav-link{{ request()->is('adminpanel/struktur-organisasi') ? ' active':'' }}">
                                            <i class="fas fa-sitemap nav-icon"></i><p>Struktur Organisasi</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/rensra" class="nav-link{{ request()->is('adminpanel/rensra') ? ' active':'' }}">
                                            <i class="fas fa-list-ol nav-icon"></i><p>Rencana Strategis</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/renja" class="nav-link{{ request()->is('adminpanel/renja') ? ' active':'' }}">
                                            <i class="fas fa-list-ul nav-icon"></i><p>Rencana Kerja</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/layanan" class="nav-link{{ request()->is('adminpanel/layanan') ? ' active':'' }}">
                                            <i class="fas fa-list nav-icon"></i><p>Layanan</p>
                                        </a>
                                    </li>
                                </ul>

                            </li>

                            <li class="nav-item has-treeview{{ request()->is('adminpanel/daftar-pasar') || request()->is('adminpanel/daftar-product') || request()->is('adminpanel/pricelist') || request()->is('adminpanel/data/perdagangan') || request()->is('adminpanel/data/perindustrian') || request()->is('adminpanel/data/kemetrologian') || request()->is('adminpanel/data/regulasi')  || request()->is('adminpanel/data/kinerja') || request()->is('adminpanel/data/pengumuman') || request()->is('adminpanel/data/documentation') ? ' menu-open':''}}">

                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-chevron-circle-down"></i>
                                    <p>Informasi<i class="right fas fa-angle-left"></i></p>
                                </a>

                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/adminpanel/daftar-pasar" class="nav-link{{ request()->is('adminpanel/daftar-pasar') ? ' active':'' }}">
                                            <i class="fas fa-warehouse nav-icon"></i><p>Daftar Pasar</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/daftar-product" class="nav-link{{ request()->is('adminpanel/daftar-product') ? ' active':'' }}">
                                            <i class="fas fa-pallet nav-icon"></i><p>Daftar Product</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/pricelist" class="nav-link{{ request()->is('adminpanel/pricelist') ? ' active':'' }}">
                                            <i class="fas fa-tags nav-icon"></i><p>Daftar Harga</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="/adminpanel/data/perdagangan" class="nav-link{{ request()->is('adminpanel/data/perdagangan') ? ' active':'' }}">
                                            <i class="fas fa-store nav-icon"></i><p>Data Perdagangan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/data/perindustrian" class="nav-link{{ request()->is('adminpanel/data/perindustrian') ? ' active':'' }}">
                                            <i class="fas fa-industry nav-icon"></i><p>Data Perindustrian</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/data/kemetrologian" class="nav-link{{ request()->is('adminpanel/data/kemetrologian') ? ' active':'' }}">
                                            <i class="fas fa-balance-scale nav-icon"></i><p>Data Kemetrologian</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/data/kinerja" class="nav-link{{ request()->is('adminpanel/data/kinerja') ? ' active':'' }}">
                                            <i class="fas fa-clipboard-check nav-icon"></i><p>Laporan Kinerja</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/data/regulasi" class="nav-link{{ request()->is('adminpanel/data/regulasi') ? ' active':'' }}">
                                            <i class="fas fa-code-branch nav-icon"></i><p>Regulasi</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/data/pengumuman" class="nav-link{{ request()->is('adminpanel/data/pengumuman') ? ' active':'' }}">
                                            <i class="fas fa-comments nav-icon"></i><p>Pengumuman</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/data/documentation" class="nav-link{{ request()->is('adminpanel/data/documentation') ? ' active':'' }}">
                                            <i class="fas fa-images nav-icon"></i><p>Dokumentasi</p>
                                        </a>
                                    </li>

                                </ul>

                            </li>

                            <li class="nav-item has-treeview{{ request()->is('adminpanel/bidang/sekretariat') || request()->is('adminpanel/bidang/perindustrian') || request()->is('adminpanel/bidang/perdagangan') || request()->is('adminpanel/bidang/pengelolaan-pasar') || request()->is('adminpanel/bidang/kemetrologian') ? ' menu-open':''}}">

                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-chevron-circle-down"></i>
                                    <p>Bidang<i class="right fas fa-angle-left"></i></p>
                                </a>

                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/adminpanel/bidang/sekretariat" class="nav-link{{ request()->is('adminpanel/bidang/sekretariat') ? ' active':'' }}">
                                            <i class="fas {{ request()->is('adminpanel/bidang/sekretariat') ? ' fa-folder-open':'fa-folder' }} nav-icon"></i><p>Sekretariat</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/bidang/perindustrian" class="nav-link{{ request()->is('adminpanel/bidang/perindustrian') ? ' active':'' }}">
                                            <i class="fas {{ request()->is('adminpanel/bidang/perindustrian') ? ' fa-folder-open':'fa-folder' }} nav-icon"></i><p>Perindustrian</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/adminpanel/bidang/perdagangan" class="nav-link{{ request()->is('adminpanel/bidang/perdagangan') ? ' active':'' }}">
                                            <i class="fas {{ request()->is('adminpanel/bidang/perdagangan') ? ' fa-folder-open':'fa-folder' }} nav-icon"></i><p>Perdagangan</p>
                                        </a>
                                    </li>

                                    {{-- <li class="nav-item">
                                        <a href="/adminpanel/bidang/pengelolaan-pasar" class="nav-link{{ request()->is('adminpanel/bidang/pengelolaan-pasar') ? ' active':'' }}">
                                            <i class="fas {{ request()->is('adminpanel/bidang/pengelolaan-pasar') ? ' fa-folder-open':'fa-folder' }} nav-icon"></i><p>Pengelolaan Pasar</p>
                                        </a>
                                    </li> --}}
                                    <li class="nav-item">
                                        <a href="/adminpanel/bidang/kemetrologian" class="nav-link{{ request()->is('adminpanel/bidang/kemetrologian') ? ' active':'' }}">
                                            <i class="fas {{ request()->is('adminpanel/bidang/kemetrologian') ? ' fa-folder-open':'fa-folder' }} nav-icon"></i><p>Kemetrologian</p>
                                        </a>
                                    </li>


                                </ul>

                            </li>

                            <li class="nav-item">
                                <a href="/adminpanel/agenda" class="nav-link{{ request()->is('adminpanel/agenda') ? ' active':'' }}">
                                <i class="nav-icon fas fa-calendar-alt"></i><p>Agenda</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/adminpanel/news/data-news" class="nav-link{{ request()->is('adminpanel/news/data-news') ? ' active':'' }}">
                                <i class="nav-icon fas fa-newspaper"></i><p>Berita</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/adminpanel/video" class="nav-link{{ request()->is('adminpanel/video') ? ' active':'' }}">
                                <i class="nav-icon fas fa-video"></i><p>Video</p>
                                </a>
                            </li>

                        </ul>


                    </nav>

                </div>

            </aside>

                @yield('content')

            <footer class="main-footer" style="background-color:#242424; color: white">
                <strong>Copyright &copy; {{ date('Y') }} <a href="/">disperindag.lebakkab.go.id</a>.</strong>All rights reserved.
                <div class="float-right d-none d-sm-inline-block">
                    <b>Version</b> 1.0.0
                </div>
            </footer>

            <aside class="control-sidebar control-sidebar-dark"></aside>

        </div>



        <script src="/assets/plugins/jquery/jquery.min.js"></script>
        <script src="/assets/plugins/jquery-ui/jquery-ui.min.js"></script>
        <script>
            $.widget.bridge('uibutton', $.ui.button)
        </script>
        <script src="/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="/assets/plugins/chart.js/Chart.min.js"></script>
        <script src="/assets/plugins/sparklines/sparkline.js"></script>
        <script src="/assets/plugins/jqvmap/jquery.vmap.min.js"></script>
        <script src="/assets/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
        <script src="/assets/plugins/jquery-knob/jquery.knob.min.js"></script>
        <script src="/assets/plugins/moment/moment.min.js"></script>
        <script src="/assets/plugins/daterangepicker/daterangepicker.js"></script>
        <script src="/assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <script src="/assets/plugins/summernote/summernote-bs4.min.js"></script>
        <script src="/assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
        <script src="/assets/dist/js/adminlte.js"></script>

        <script>
            $(function () {
              // Summernote
              $('.textarea').summernote()
            })
          </script>
        <script src="/assets/plugins/datatables/jquery.dataTables.js"></script>
        <script src="/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
        <script>
            $(function () {
              $("#example1").DataTable();
              $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
              });
            });
          </script>
    </body>
</html>
