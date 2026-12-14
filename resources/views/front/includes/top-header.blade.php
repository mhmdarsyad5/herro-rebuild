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
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>


  <!-- Variables CSS Files  -->
  <link href="{{asset('assets/css/variables.css')}}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{asset('assets/css/main.css')}}" rel="stylesheet">

  <!---- Google Analytic ---->


<header id="header" class="header fixed-top">
  <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

    <a href="{{route('site')}}" class="logo d-flex align-items-center">
      <img src="{{asset('assets/img/hclogohdi.svg')}}" alt="">
    </a>

      <nav id="navbar" class="navbar">
        <ul>

          <li class="dropdown"><a href="{{route('industri')}}"><span>Solusi</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
            <ul>
              <li><a href="{{route('industri')}}">Industri</a></li>
              <li><a href="{{route('retail')}}">Retail</a></li>
              <li><a href="{{route('makanan')}}">Makanan/Farmasi</a></li>
              <li><a href="{{route('logistik')}}">Transport/Logistik</a></li>
              <li><a href="{{route('pabrik')}}">Manufacturing/Pabrik</a></li>
              <li><a href="{{route('automotive')}}">Automotive</a></li>
              <li><a href="{{route('pelabuhan')}}">Pelabuhan</a></li>
              <li><a href="{{route('chemical')}}">Chemical/Energi</a></li>
              <li><a href="{{route('tambang')}}">Tambang/Hutan</a></li>
              <li><a href="{{route('lainnya')}}">Lainnya</a></li>
            </ul>
          </li>

          <li class="dropdown megamenu"><a href="{{route('product')}}"><span>Produk</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
            <ul>
              <li>
                <a href="{{route('etrucklion')}}">Lithium E-Trucks</a>
                <a href="{{route('etruck')}}">Lead-Acid E-Trucks</a>
                <a href="{{route('diesel')}}">IC/Diesel Trucks</a>
              </li>
              <li>
                <a href="{{route('patru')}}">Pallet Trucks</a>
                <a href="{{route('pastack')}}">Pallet Stackers</a>
                <a href="{{route('retru')}}">Reach Trucks</a>
              </li>
              <li>
                <a href="{{route('orpick')}}">Order Pickers</a>
                <a href="{{route('towtracs')}}">Tow Tractors</a>
                <a href="{{route('vnat')}}">Very Narrow Aisle Trucks</a>
              </li>
              <li>
                <a href="{{route('rttru')}}">Rough Terrain Trucks</a>
                <a href="{{route('aptru')}}">Aerial Platforms</a>
                <a href="{{route('expro')}}">Explosion Proof Forklift</a>
              </li>
            </ul>
          </li>

          <li><a href="{{route('whyhangcha')}}">Why Hangcha?</a></li>
          <li><a href="{{route('spareparts')}}">Parts & Service</a></li>
          <li><a href="{{route('blog')}}">Blog</a></li>

          <li><a href="{{route('kontak')}}">Kontak</a></li>

        </ul>
        <i class="bi bi-list mobile-nav-toggle d-none"></i>
      </nav><!--- navbar --->

      <a class="btn-getstarted" href="{{route('kontak')}}">Get Quote</a>

  </div>
  </header>