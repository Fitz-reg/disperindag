<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{AdminpanelController, BidangController, DataController, HargaController, HomeController, PostController, ProfileController, SlideController};
use App\Models\Bidang;

Route::get('/',[HomeController::class,'home']);

route::get('/profil/visi-dan-misi/',[ProfileController::class,'visi_misi']);
route::get('/profil/sejarah-singkat/',[ProfileController::class,'sejarah']);
route::get('/profil/tugas-dan-fungsi/',[ProfileController::class,'tupoksi']);
route::get('/profil/struktur-organisasi/',[ProfileController::class,'struktur']);
route::get('/profil/rencana-strategis/',[ProfileController::class,'rensra']);
route::get('/download/rensra/{rensra:dokumen}',[ProfileController::class,'rensra_download']);
route::get('/profil/rencana-kerja/',[ProfileController::class,'renja']);
route::get('/download/renja/{renja:dokumen}',[ProfileController::class,'renja_download']);
route::get('/profil/layanan',[ProfileController::class,'layanan']);

route::get('/informasi-harga-bahan-pokok',[HomeController::class,'pasar']);
route::get('/informasi-harga-bahan-pokok/pasar-rangkasbitung',[HomeController::class,'pasar_rangkasbitung']);
route::get('/informasi-harga-bahan-pokok/pasar-maja',[HomeController::class,'pasar_maja']);
route::get('/informasi-harga-bahan-pokok/pasar-muncang',[HomeController::class,'pasar_muncang']);
route::get('/informasi-harga-bahan-pokok/pasar-sampay',[HomeController::class,'pasar_sampay']);
route::get('/informasi-harga-bahan-pokok/pasar-banjarsari',[HomeController::class,'pasar_banjarsari']);
route::get('/informasi-harga-bahan-pokok/pasar-malingping',[HomeController::class,'pasar_malingping']);
route::get('/informasi-harga-bahan-pokok/pasar-bayah',[HomeController::class,'pasar_bayah']);
route::get('/informasi-harga-bahan-pokok/pasar-citeras',[HomeController::class,'pasar_citeras']);

Route::get('/data/perdagangan',[HomeController::class,'data_perdagangan']);
Route::get('/perdagangan/download/{document:slug}',[HomeController::class,'perdagangan_download']);
Route::get('/data/perindustrian',[HomeController::class,'data_perindustrian']);
Route::get('/perindustrian/download/{document:slug}',[HomeController::class,'perindustrian_download']);
Route::get('/data/kemetrologian',[HomeController::class,'data_kemetrologian']);
Route::get('/kemetrologian/download/{document:slug}',[HomeController::class,'kemetrologian_download']);

Route::get('/informasi-publik/laporan-kinerja',[HomeController::class,'kinerja']);
Route::get('kinerja/download/{document:slug}',[HomeController::class,'kinerja_download']);

Route::get('/download/regulasi/{regulasi:slug}',[HomeController::class,'regulasi_download']);
Route::get('/informasi-publik/regulasi/{regulasi:slug}',[HomeController::class,'regulasi_view']);
Route::get('/informasi-publik/regulasi',[HomeController::class,'regulasi']);
Route::get('/informasi-publik/agenda',[HomeController::class,'agenda']);
Route::get('/informasi-publik/pengumuman',[HomeController::class,'pengumuman']);
Route::get('/informasi-publik/dokumentasi-kegiatan',[HomeController::class,'dokumentasi']);

route::get('/bidang/sekretariat',[HomeController::class,'sekretariat']);
route::get('/bidang/perindustrian',[HomeController::class,'perindustrian']);
route::get('/bidang/perdagangan',[HomeController::class,'perdagangan']);
route::get('/bidang/pengelolaan-pasar',[HomeController::class,'pengelolaan_pasar']);
route::get('/bidang/kemetrologian',[HomeController::class,'kemetrologian']);

route::get('/news',[HomeController::class,'berita']);
route::get('/news/{post:slug}',[HomeController::class,'view_berita']);

Route::get('/renja-tahun-2020',[HomeController::class,'renja_2020']);
Route::get('/perubahan-renja-tahun-2020',[HomeController::class,'perubahan_renja_2020']);
Route::get('/renja-tahun-2021',[HomeController::class,'renja_2021']);

Route::get('/download/{document:slug}',[HomeController::class,'download_files']);
Route::get('/contact',[HomeController::class,'contact']);



Auth::routes();

Route::get('/home', [AdminpanelController::class, 'index'])->name('home');
Route::get('/adminpanel', [AdminpanelController::class, 'index']);
Route::get('/adminpanel/ubah-profile/{user:username}',[AdminpanelController::class,'ubah_profile']);
Route::patch('/adminpanel/edit-profile/{user:username}',[AdminpanelController::class,'update_profile']);
Route::get('/adminpanel/edit-password/{user:username}',[AdminpanelController::class,'edit_password']);
Route::patch('/adminpanel/update-password/{user:username}',[AdminpanelController::class,'update_password']);

Route::get('/adminpanel/slide-show', [SlideController::class,'slide']);
Route::get('/adminpanel/slide/create', [SlideController::class,'slide_create']);
Route::post('/adminpanel/slide/store', [SlideController::class,'slide_store']);
Route::get('/adminpanel/slide/{slide:id}/edit', [SlideController::class,'slide_edit']);
Route::patch('/adminpanel/slide/{slide:id}/update', [SlideController::class,'slide_update']);
Route::delete('/adminpanel/slide/{slide:id}/delete', [SlideController::class,'slide_delete']);

Route::get('/adminpanel/profile-dinas', [AdminpanelController::class, 'profile_dinas']);
Route::patch('/adminpanel/profile-dinas/{company:id}/update', [AdminpanelController::class, 'profile_dinas_update']);
Route::get('/adminpanel/visi-misi', [AdminpanelController::class, 'visi_misi']);
Route::patch('/adminpanel/visi-misi/{visi_misi:id}/update', [AdminpanelController::class, 'visi_misi_update']);
Route::get('/adminpanel/sejarah-singkat', [AdminpanelController::class, 'sejarah_singkat']);
Route::patch('/adminpanel/sejarah-singkat/{sejarah:id}/update', [AdminpanelController::class, 'sejarah_update']);
Route::get('/adminpanel/tupoksi', [AdminpanelController::class, 'tupoksi']);
Route::patch('/adminpanel/tupoksi/{tupoksi:id}/update', [AdminpanelController::class, 'tupoksi_update']);
Route::get('/adminpanel/struktur-organisasi', [AdminpanelController::class, 'struktur']);
Route::patch('/adminpanel/struktur-organisasi/{struktur:id}/update', [AdminpanelController::class, 'struktur_update']);
Route::get('/adminpanel/rensra', [AdminpanelController::class, 'rensra']);
Route::patch('/adminpanel/rensra/{rensra:id}/update', [AdminpanelController::class, 'rensra_update']);
Route::get('/adminpanel/renja', [AdminpanelController::class, 'renja']);
Route::patch('/adminpanel/renja/{renja:id}/update', [AdminpanelController::class, 'renja_update']);
Route::get('/adminpanel/layanan', [AdminpanelController::class, 'layanan']);
Route::patch('/adminpanel/layanan/{layanan:id}/update', [AdminpanelController::class, 'layanan_update']);

Route::get('/adminpanel/daftar-pasar', [HargaController::class, 'daftar_pasar']);
Route::get('/adminpanel/{market:slug}/edit', [HargaController::class, 'daftar_pasar_edit']);
Route::patch('/adminpanel/{market:slug}/update', [HargaController::class, 'daftar_pasar_update']);

Route::post('/adminpanel/unit/store', [HargaController::class, 'unit_store']);

Route::get('/adminpanel/daftar-product', [HargaController::class, 'daftar_product']);
Route::get('/adminpanel/product/create', [HargaController::class, 'product_create']);
Route::post('/adminpanel/product/store', [HargaController::class, 'product_store']);
Route::delete('/adminpanel/product/{product:slug}/delete', [HargaController::class, 'product_delete']);
Route::get('/adminpanel/product/{product:slug}/edit', [HargaController::class, 'product_edit']);
Route::put('/adminpanel/product/{product:slug}/edit', [HargaController::class, 'product_update']);

Route::get('/adminpanel/pricelist', [HargaController::class, 'pricelist']);
Route::get('/adminpanel/price/create', [HargaController::class, 'price_create']);
Route::post('/adminpanel/price/store', [HargaController::class, 'price_store']);
Route::delete('/adminpanel/price/{price:slug}/delete', [HargaController::class, 'price_delete']);
Route::get('/adminpanel/price/{price:id}/edit', [HargaController::class, 'price_edit']);
Route::put('/adminpanel/price/{price:id}/edit', [HargaController::class, 'price_update']);

Route::get('/adminpanel/data/perdagangan', [DataController::class, 'data_perdagangan']);
Route::get('/adminpanel/data/perdagangan/upload', [DataController::class, 'perdagangan_upload']);
Route::post('/adminpanel/data/perdagangan/store', [DataController::class, 'perdagangan_store']);
Route::get('/adminpanel/data/perdagangan/{download:slug}/edit', [DataController::class, 'perdagangan_edit']);
Route::put('/adminpanel/data/perdagangan/{download:slug}/edit', [DataController::class, 'perdagangan_update']);
Route::delete('/adminpanel/data/perdagangan/{download:slug}/delete', [DataController::class, 'perdagangan_delete']);

Route::get('/adminpanel/data/perindustrian', [DataController::class, 'data_perindustrian']);
Route::get('/adminpanel/data/perindustrian/upload', [DataController::class, 'perindustrian_upload']);
Route::post('/adminpanel/data/perindustrian/store', [DataController::class, 'perindustrian_store']);
Route::get('/adminpanel/data/perindustrian/{download:slug}/edit', [DataController::class, 'perindustrian_edit']);
Route::put('/adminpanel/data/perindustrian/{download:slug}/edit', [DataController::class, 'perindustrian_update']);
Route::delete('/adminpanel/data/perindustrian/{download:slug}/delete', [DataController::class, 'perindustrian_delete']);

Route::get('/adminpanel/data/kemetrologian', [DataController::class, 'data_kemetrologian']);
Route::get('/adminpanel/data/kemetrologian/upload', [DataController::class, 'kemetrologian_upload']);
Route::post('/adminpanel/data/kemetrologian/store', [DataController::class, 'kemetrologian_store']);
Route::get('/adminpanel/data/kemetrologian/{download:slug}/edit', [DataController::class, 'kemetrologian_edit']);
Route::put('/adminpanel/data/kemetrologian/{download:slug}/edit', [DataController::class, 'kemetrologian_update']);
Route::delete('/adminpanel/data/kemetrologian/{download:slug}/delete', [DataController::class, 'kemetrologian_delete']);

Route::get('/adminpanel/data/kinerja', [DataController::class, 'data_kinerja']);
Route::get('/adminpanel/data/kinerja/upload', [DataController::class, 'kinerja_upload']);
Route::post('/adminpanel/data/kinerja/store', [DataController::class, 'kinerja_store']);
Route::get('/adminpanel/data/kinerja/{kinerja:slug}/edit', [DataController::class, 'kinerja_edit']);
Route::put('/adminpanel/data/kinerja/{kinerja:slug}/edit', [DataController::class, 'kinerja_update']);
Route::delete('/adminpanel/data/kinerja/{kinerja:slug}/delete', [DataController::class, 'kinerja_delete']);

Route::get('/adminpanel/data/regulasi', [DataController::class, 'data_regulasi']);
Route::get('/adminpanel/data/regulasi/upload', [DataController::class, 'regulasi_upload']);
Route::post('/adminpanel/data/regulasi/store', [DataController::class, 'regulasi_store']);
Route::get('/adminpanel/data/regulasi/{regulasi:slug}/edit', [DataController::class, 'regulasi_edit']);
Route::put('/adminpanel/data/regulasi/{regulasi:slug}/edit', [DataController::class, 'regulasi_update']);
Route::delete('/adminpanel/data/regulasi/{regulasi:slug}/delete', [DataController::class, 'regulasi_delete']);

Route::get('/adminpanel/data/pengumuman', [DataController::class, 'pengumuman']);
Route::get('/adminpanel/data/pengumuman/{pengumuman:id}/edit', [DataController::class, 'pengumuman_edit']);
Route::patch('/adminpanel/data/pengumuman/{pengumuman:id}/update', [DataController::class, 'pengumuman_update']);

Route::get('/adminpanel/data/documentation', [DataController::class, 'documentation']);
Route::get('/adminpanel/data/documentation/create', [DataController::class, 'documentation_create']);
Route::post('/adminpanel/data/documentation/store', [DataController::class, 'documentation_store']);
Route::get('/adminpanel/data/documentation/{documentation:slug}/edit', [DataController::class, 'documentation_edit']);
Route::patch('/adminpanel/data/documentation/{documentation:slug}/update', [DataController::class, 'documentation_update']);
Route::delete('/adminpanel/data/documentation/{documentation:slug}/delete', [DataController::class, 'documentation_delete']);

Route::get('/adminpanel/bidang/sekretariat', [BidangController::class,'sekretariat']);
Route::patch('/adminpanel/bidang/sekretariat/{bidang:slug}/update', [BidangController::class,'sekretariat_update']);
Route::patch('/adminpanel/bidang/subbagprogram/{bidang:slug}/update', [BidangController::class,'subbagprogram_update']);
Route::patch('/adminpanel/bidang/subbagkeuangan/{bidang:slug}/update', [BidangController::class,'subbagkeuangan_update']);
Route::patch('/adminpanel/bidang/subbagumum/{bidang:slug}/update', [BidangController::class,'subbagumum_update']);

Route::get('/adminpanel/bidang/perindustrian', [BidangController::class,'perindustrian']);
Route::patch('/adminpanel/bidang/perindustrian/{bidang:slug}/update', [BidangController::class,'perindustrian_update']);
Route::patch('/adminpanel/bidang/seksiagroindustri/{bidang:slug}/update', [BidangController::class,'seksiagroindustri_update']);
Route::patch('/adminpanel/bidang/seksiindustrilogam/{bidang:slug}/update', [BidangController::class,'seksiindustrilogam_update']);
Route::patch('/adminpanel/bidang/seksianekaindustri/{bidang:slug}/update', [BidangController::class,'seksianekaindustri_update']);

Route::get('/adminpanel/bidang/perdagangan', [BidangController::class,'perdagangan']);
Route::patch('/adminpanel/bidang/perdagangan/{bidang:slug}/update', [BidangController::class,'perdagangan_update']);
Route::patch('/adminpanel/bidang/seksipengembanganusaha/{bidang:slug}/update', [BidangController::class,'seksipengembanganusaha_update']);
Route::patch('/adminpanel/bidang/seksipengadaan/{bidang:slug}/update', [BidangController::class,'seksipengadaan_update']);
Route::patch('/adminpanel/bidang/seksiperlindungankonsumen/{bidang:slug}/update', [BidangController::class,'seksiperlindungankonsumen_update']);

Route::get('/adminpanel/bidang/pengelolaan-pasar', [BidangController::class,'pengelolaan_pasar']);
Route::patch('/adminpanel/bidang/pengelolaan-pasar/{bidang:slug}/update', [BidangController::class,'pengelolaan_pasar_update']);
Route::patch('/adminpanel/bidang/seksiretribusi/{bidang:slug}/update', [BidangController::class,'seksiretribusi_update']);
Route::patch('/adminpanel/bidang/seksikebersihan/{bidang:slug}/update', [BidangController::class,'seksikebersihan_update']);

Route::get('/adminpanel/bidang/kemetrologian', [BidangController::class,'kemetrologian']);
Route::patch('/adminpanel/bidang/kemetrologian/{bidang:slug}/update', [BidangController::class,'kemetrologian_update']);
Route::patch('/adminpanel/bidang/seksipelayanantera/{bidang:slug}/update', [BidangController::class,'seksipelayanantera_update']);
Route::patch('/adminpanel/bidang/seksistandarisasikemetrologian/{bidang:slug}/update', [BidangController::class,'seksistandarisasikemetrologian_update']);
Route::patch('/adminpanel/bidang/seksipengawasan/{bidang:slug}/update', [BidangController::class,'seksipengawasan_update']);

Route::get('/adminpanel/news/data-news', [PostController::class, 'data_news']);
Route::get('/adminpanel/news/create', [PostController::class, 'data_news_create']);
Route::post('/adminpanel/news/store', [PostController::class, 'data_news_store']);
Route::get('/adminpanel/news/{news:slug}/edit', [PostController::class, 'data_news_edit']);
Route::patch('/adminpanel/news/{news:slug}/edit', [PostController::class, 'data_news_update']);
Route::delete('/adminpanel/news/{news:slug}/delete', [PostController::class, 'data_news_delete']);

Route::get('/adminpanel/e-doc', [DataController::class, 'data_document']);
Route::get('/adminpanel/e-doc/upload', [DataController::class, 'document_upload']);
Route::post('/adminpanel/e-doc/store', [DataController::class, 'document_store']);
Route::get('/adminpanel/e-doc/{document:slug}/edit', [DataController::class, 'document_edit']);
Route::put('/adminpanel/e-doc/{document:slug}/edit', [DataController::class, 'document_update']);
Route::delete('/adminpanel/e-doc/{document:slug}/delete', [DataController::class, 'document_delete']);

Route::get('/adminpanel/video', [DataController::class, 'data_video']);
Route::get('/adminpanel/video/create', [DataController::class, 'video_upload']);
Route::post('/adminpanel/video/store', [DataController::class, 'video_store']);
Route::get('/adminpanel/video/{video:slug}/edit', [DataController::class, 'video_edit']);
Route::put('/adminpanel/video/{video:slug}/edit', [DataController::class, 'video_update']);
Route::delete('/adminpanel/video/{video:slug}/delete', [DataController::class, 'video_delete']);

Route::get('/adminpanel/agenda', [DataController::class, 'data_agenda']);
Route::get('/adminpanel/agenda/create', [DataController::class, 'agenda_create']);
Route::post('/adminpanel/agenda/store', [DataController::class, 'agenda_store']);
Route::get('/adminpanel/agenda/{agenda:id}/edit', [DataController::class, 'agenda_edit']);
Route::patch('/adminpanel/agenda/{agenda:id}/update', [DataController::class, 'agenda_update']);
Route::delete('/adminpanel/agenda/{agenda:id}/delete', [DataController::class, 'agenda_delete']);

Route::get('/adminpanel/realisasi-anggaran', [DataController::class, 'realisasi_anggaran']);
Route::get('/adminpanel/realisasi-anggaran/create', [DataController::class, 'realisasi_anggaran_create']);
Route::post('/adminpanel/realisasi-anggaran/store', [DataController::class, 'realisasi_anggaran_store']);
Route::delete('/adminpanel/realisasi-anggaran/{realisasi_anggaran:id}/delete', [DataController::class, 'realisasi_anggaran_delete']);
Route::get('/adminpanel/realisasi-anggaran/{realisasi_anggaran:id}/edit', [DataController::class, 'realisasi_anggaran_edit']);
Route::patch('/adminpanel/realisasi-anggaran/{realisasi_anggaran:id}/update', [DataController::class, 'realisasi_anggaran_update']);

Route::get('/adminpanel/persentase-kinerja', [DataController::class, 'persentase_kinerja']);
Route::get('/adminpanel/persentase-kinerja/create', [DataController::class, 'persentase_kinerja_create']);
Route::post('/adminpanel/persentase-kinerja/store', [DataController::class, 'persentase_kinerja_store']);
Route::delete('/adminpanel/persentase-kinerja/{TargetKinerja:id}/delete', [DataController::class, 'persentase_kinerja_delete']);
Route::get('/adminpanel/persentase-kinerja/{TargetKinerja:id}/edit', [DataController::class, 'persentase_kinerja_edit']);
Route::patch('/adminpanel/persentase-kinerja/{TargetKinerja:id}/update', [DataController::class, 'persentase_kinerja_update']);
