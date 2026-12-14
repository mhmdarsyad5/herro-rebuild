<!DOCTYPE html>

<html lang="en">



<head>
  @include('front.includes.gtag')

    <!-- Google tag (gtag.js) -->

<script async src="https://www.googletagmanager.com/gtag/js?id=G-X050B5RMV7"></script>

<script>

  window.dataLayer = window.dataLayer || [];

  function gtag(){dataLayer.push(arguments);}

  gtag('js', new Date());



  gtag('config', 'G-X050B5RMV7');

</script>

  <meta charset="utf-8">

  <meta content="width=device-width, initial-scale=1.0" name="viewport">



  <title>Kontak|HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>

  <meta content="Kontak Dealer Forklift HANGCHA PT Herro Dynamics Indonesia, whatsapp dealer forklift, distributor forklift, jual forklift, forklift terbaik, forklift industri, harga forklift, servis forklift" name="description">

  <meta content="Kontak HANGCHA, Authorized Dealer, PT Herro Dynamics Indonesia, forklift distributor, whatsapp dealer forklift, jual beli forklift, forklift terbaik, harga forklift, servis forklift, industrial forklift" name="keywords">





  <!-- Favicons -->

  <link href="{{asset('assets/img/favicon.png')}}" rel="icon">

  <link href="{{asset('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">



  <!-- Google Fonts -->

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&display=swap" rel="stylesheet">



  <!-- Vendor CSS Files -->

  <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

  <link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">

  <link href="{{asset('assets/vendor/aos/aos.css')}}" rel="stylesheet">

  <link href="{{asset('assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">

  <link href="{{asset('assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

  <script src="https://www.google.com/recaptcha/api.js" async defer></script>



  <!-- Variables CSS Files. Uncomment your preferred color scheme -->

  <link href="{{asset('assets/css/variables.css')}}" rel="stylesheet">

  <!-- <link href="assets/css/variables-blue.css" rel="stylesheet"> -->

  <!-- <link href="assets/css/variables-green.css" rel="stylesheet"> -->

  <!-- <link href="assets/css/variables-orange.css" rel="stylesheet"> -->

  <!-- <link href="assets/css/variables-purple.css" rel="stylesheet"> -->

  <!-- <link href="assets/css/variables-red.css" rel="stylesheet"> -->

  <!-- <link href="assets/css/variables-pink.css" rel="stylesheet"> -->



  <!-- Template Main CSS File -->

  <link href="{{asset('assets/css/main.css')}}" rel="stylesheet">



  <!---- Google Analytic ---->

  

  @include('front.includes.canonical')
</head>



<body>



  <!-- ======= Header ======= -->

    @include('front.includes.top-header')

  <!-- End Header -->



  <!--------- ======== Bannercontact ========= --------->



    <div class="bannercontact">

      <img src="{{('assets/img/banner/quality-banner.jpg')}}">

    </div>

  

  <!---- ====End Bannercontact ====== ----->



    <!-- ======= Contact Section ======= -->

    <section id="contact" class="contact">

      <div class="container">



        <div class="section-header">

        <h2>Hubungi Kami!</h2>

        <p>Kami siap membantu Anda! Hubungi kami untuk informasi lebih lanjut atau pertanyaan Anda. Kami akan dengan senang hati merespons.</p>

        </div>



      </div>



      <div class="map">

        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6358.383713724025!2d106.74264113880913!3d-6.109899402633105!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6a1dca36259207%3A0x54c0df7074b21d11!2sPT%20Herro%20Dynamics%20Indonesia%20(PT%20HDI)!5e0!3m2!1sen!2sid!4v1705548787679!5m2!1sen!2sid" frameborder="0" allowfullscreen></iframe>

      </div><!-- End Google Maps -->



      <div class="container">



        <div class="row gy-5 gx-lg-5">



          <div class="col-lg-4">



            <div class="info">

              <h3>PT Herro Dynamics Indonesia</h3>

              <p>Dealer Resmi HANGCHA Indonesia sejak 2021</p>



              <div class="info-item d-flex">

                <i class="bi bi-geo-alt flex-shrink-0"></i>

                <div>

                  <h4>Lokasi:</h4>

                  <p>Jln Lingkar Bukit Golf Town House Cordoba No. 59, Kamal Muara, Penjaringan, Jakarta Utara, DKI Jakarta 14470</p>

                </div>

              </div><!-- End Info Item -->



              <div class="info-item d-flex">

                <i class="bi bi-envelope flex-shrink-0"></i>

                <div>

                  <h4>Email:</h4>

                  <p>cs[@]herro.co.id</p>

                </div>

              </div><!-- End Info Item -->



              <a href="https://wa.me/6282298889558" class="info-item d-flex">

                <i class="bi bi-whatsapp"></i>

                <div>

                  <h4>WhatsApp:</h4>

                  <p>+62 822 9888 9558</p>

                </div>

              </a><!-- End Info Item -->



            </div>



          </div>



          <div class="col-lg-8">



            @if(session('success'))

           <p>{{ session('success') }}</p>

            @endif



            <form action="{{ url('/contact') }}" method="post" role="form" class="php-email-form">

                @csrf

                <div class="row">

                    <div class="col-md-6 form-group">

                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" id="name" placeholder="Nama Anda" required>

                        @error('name')<p>{{ $message }}</p>@enderror

                    </div>

                    <div class="col-md-6 form-group mt-3 mt-md-0">

                        <input type="email" value="{{ old('email') }}" class="form-control" name="email" id="email" placeholder="Email Anda" required>

                        @error('email')<p>{{ $message }}</p>@enderror

                    </div>

                </div>

                <div class="form-group mt-3">

                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Topik" required>

                </div>

                <div class="form-group mt-3">

                    <textarea class="form-control" name="message" placeholder="Pesan" required>{{ old('message') }}</textarea>

                    @error('message')<p>{{ $message }}</p>@enderror

                </div>

        

                <!-- reCAPTCHA -->

                <div class="g-recaptcha" data-sitekey="6LdfjVQpAAAAAIjwElv_WwDoGR0woSqEPhiNrggt"></div>

                @error('g-recaptcha-response')<p>{{ $message }}</p>@enderror

        

                <div class="my-3">

                    <div class="loading">Memuat</div>

                    <div class="error-message">Terjadi Error! Ulangi beberapa saat lagi!</div>

                    <div class="sent-message">Pesan telah dikirim. Kami akan segera membalas. Terimakasih!</div>

                </div>

                <div class="text-center"><button type="submit">Kirim Pesan</button></div>

            </form>

        </div>

        



        </div>



      </div>

    </section><!-- End Contact Section -->



    <!-- ======= Footer ======= -->

    @include('front.includes.footer')

    <!-- End Footer -->