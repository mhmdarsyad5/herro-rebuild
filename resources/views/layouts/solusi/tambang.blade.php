<!DOCTYPE html>
<html lang="en">

<head>
  @include('front.includes.gtag')
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Tambang/Hutan|HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>
  <meta content="forklift, industri forklift, dealer forklift, HANGCHA, PT Herro Dynamics Indonesia, material handling, forklift tambang, forklift hutan" name="keywords">
  <meta content="Temukan forklift andal untuk kebutuhan industri tambang dan hutan Anda. Sebagai dealer resmi HANGCHA, PT Herro Dynamics Indonesia menyediakan solusi penanganan material terbaik." name="description">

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
    <img src="{{asset('assets/img/banner/ind-banner9.jpg')}}">
  </div>
  <!------ ==== end bannerawal ===== ----->

  <!------ ==== pembukaan bukarekomen ===== ----->
  <section id="bukarekomen" class="bukarekomen">
    <div class="container">
        <div class="section-header">
          <h2>Tambang/Hutan</h2>
          <p>Di sektor pertanian dan kehutanan, berbagai jenis produk seperti kayu memiliki karakteristik yang sangat beragam dalam hal bentuk, ukuran, dan berat. Tidak hanya itu, lingkungan luar ruangan seringkali lebih kompleks dengan tanah yang kasar dan tidak rata, serta perubahan cuaca yang tidak dapat diprediksi, mulai dari hujan hingga salju. Oleh karena itu, truk yang mampu beradaptasi dengan berbagai bentuk dan ukuran produk, serta dapat mengatasi tantangan lingkungan eksternal yang beragam, menjadi pilihan utama dalam mendukung operasional di sektor ini. Dengan fokus pada fleksibilitas, daya tahan, dan performa optimal, Hangcha hadir sebagai solusi yang dapat diandalkan untuk memenuhi tuntutan kerja di industri pertanian dan kehutanan.</p>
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
                                    
                  @foreach ($tambangs as $item)
                      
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