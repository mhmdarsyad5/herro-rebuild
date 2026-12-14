<!DOCTYPE html>
<html lang="en">

<head>
  @include('front.includes.gtag')
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Transportasi/Logistik|HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>
  <meta content="Forklift HANGCHA, solusi penanganan material, peralatan logistik, dealer forklift, PT Herro Dynamics Indonesia" name="keywords">
  <meta content="Perbarui operasional logistik dan transportasi Anda dengan menggunakan forklift HANGCHA, yang dikenal karena kehandalan dan inovasinya. Sebagai dealer resmi, PT Herro Dynamics Indonesia membawa solusi penanganan material kelas atas untuk menyederhanakan proses logistik Anda secara efisien." name="description">

  <!-- Favicons -->
  <link href="{{asset('assets/img/favicon.png')}}" rel="icon">
  <link href="{{asset('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">
  @include('front.includes.canonical')
</head>

<body>

  <!-- ======= Header ======= -->
  @include('front.includes.top-header')
  <!-- End Header -->

  <!------ ==== bannerawal ===== ----->
  <div class="bannerawal">
    <img src="{{asset('assets/img/banner/ind-banner4.jpg')}}">
  </div>
  <!------ ==== end bannerawal ===== ----->

  <!------ ==== pembukaan bukarekomen ===== ----->
  <section id="bukarekomen" class="bukarekomen">
    <div class="container">
        <div class="section-header">
          <h2>Transportasi & Logistik</h2>
          <p>Selamat datang di Hangcha, mitra yang siap membantu Anda meningkatkan efisiensi dan produktivitas operasional. Kami menawarkan solusi terdepan dalam penyimpanan, transportasi, dan logistik, membantu Anda mengoptimalkan pengelolaan ruang penyimpanan, meningkatkan variasi barang dan muatan, serta mengirimkannya tepat waktu. Dengan fokus pada inovasi dan keberlanjutan, tim Hangcha berkomitmen untuk memberikan solusi yang sesuai dengan kebutuhan unik bisnis Anda, menjadikan setiap langkah operasional Anda lebih efektif dan hemat biaya.</p>
          <p>Di Hangcha, kami mengerti bahwa tantangan bisnis Anda berbeda satu sama lain. Oleh karena itu, kami tidak hanya menyediakan peralatan logistik terbaik, tetapi juga bekerja sama dengan Anda untuk merancang solusi yang dapat diandalkan dan sesuai dengan kebutuhan spesifik perusahaan Anda. Dengan pendekatan yang inovatif, teknologi canggih, dan fokus pada keberlanjutan, Hangcha adalah pilihan terbaik untuk membantu bisnis Anda mencapai tingkat efisiensi operasional tertinggi.</p>
        </div>
    </div>
  </section>
  <!------ ==== pembukaan bukarekomen ===== ----->

      <!-- ======= productlist Section ======= -->
      <section id="productlist" class="productlist">
        <div class="container">
  
          <div class="section-header">
            <h2>Solusi</h2>
            <p>Pilih forklift yang tepat untuk bisnis Anda!</p>
          </div>
                    
            <div class="productlist-slider swiper">
                <div class="swiper-wrapper">
                                    
                  @foreach ($logistiks as $item)
                      
                    <div class="swiper-slide">
                        <div class="productlist-item">
                            <img src="{{Voyager::image($item->thumbnail)}}" class="productlist-item-img-top" width="100%">
                            <div class="productlist-item-content pt-0 px-0">
                                <div class="d-flex flex-row justify-content-between mb-0 px-3">
                                    <h6>{{$item->title}}</h6>
                                </div>
  
                                <hr class="mt-2 mx-3">
                                <div class="d-flex flex-row justify-content-between px-3 pb-4">
                                    <div class="d-flex flex-column">
                                        <small class="text-muted mb-1">Drive Type</small>
                                        <h6 class="ml-1">{{$item->drive_type}}</h6>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <h6 class="mb-0">{{$item->lift_height}}</h6>
                                        <small class="text-muted text-right">(Lifting Height)</small>
                                    </div>
                                </div>
  
                                <div class="d-flex flex-row justify-content-between p-3 mid">
                                    <div class="d-flex flex-column">
                                        <small class="text-muted mb-1">Load Capacity</small>
                                        <div class="d-flex flex-row">
                                            <div class="d-flex flex-column ml-1">
                                                <h6 class="ml-1">{{$item->load_capacity}}</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <small class="text-muted mb-2">Travel Speed</small>
                                            <div class="d-flex flex-row">
                                                <h6 class="ml-1">{{$item->travel_speed}}</h6>
                                            </div>
                                    </div>
                                </div>
  
                                <div class="mx-auto mx-3 mt-3 mb-2 justify-content-center text-center">
                                    <a href="{{$item->url}}" class="btn btn-primary btn-sm">Pelajari</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
  
                </div>
                <div class="swiper-pagination"></div>
            </div>
  
        </div>
    </section><!-- End productlist Section -->


  <!-- End konsultasi Section -->
    <section id="konsultasi" class="konsultasi">
      <div class="container">
          <div class="section-header">
            <h2>Tidak menemukannya?</h2>
            <p>Hubungi kami untuk konsultasi dengan Sales Kami!</p>
            <a href="{{route('kontak')}}" class="btn-get-started">KONTAK</a>
          </div>
      </div>
    </section>
  <!-- End konsultasi Section -->

  <!-- ======= Footer ======= -->
  @include('front.includes.footer')
  <!-- End Footer -->

</body>

</html>