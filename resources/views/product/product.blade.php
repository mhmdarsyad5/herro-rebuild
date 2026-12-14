<!DOCTYPE html>

<html lang="en">



<head>
  @include('front.includes.gtag')

  <meta charset="utf-8">

  <meta content="width=device-width, initial-scale=1.0" name="viewport">



  <title>HANGCHA Fokrlift Line Up|HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>

  <meta content="" name="keywords">

  <meta content="" name="description">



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

    <img src="{{asset('assets/img/banner/f0020c245b1837dcc07482db6dabee2c.jpg')}}">

  </div>

  <!------ ==== end bannerawal ===== ----->



  <!-- ======= productlist Section ======= -->

    <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>E-Trucks Lithium</h2>

                <p>Fast Charging, Bebas Maintenance!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                 @foreach ($lithiumetrucks as $item)

                                      

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



  <!-- ======= productlist Section ======= -->

    <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>Pallet Trucks Lithium</h2>

                <p>Solusi cepat atasi masalah gudang!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                                    

                    @foreach  ($patrulions as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



      <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>Pallet Stacker Lithium</h2>

                <p>Jangkau tempat tinggi tempat terbatas!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                            

                    @foreach ($packerlions as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



      <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>Reach Trucks Lithium</h2>

                <p>Tingkatkan mobilitas gudang tanpa perlu perawatan unit!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                    

                    @foreach  ($retrucklions as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



      <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>Order Pickers Lithium</h2>

                <p>Ambil barang? Mudah!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                                    

                    @foreach ($opicklions as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



      <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>Tow Tractor Lithium</h2>

                <p>Bawa troli berat tanpa ribet!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                                    

                    @foreach  ($totorlions as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



      <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>Rough Terrain Lithium</h2>

                <p>Taklukkan medan sulit tanpa ada emisi!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">



                    @foreach  ($rtlions as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



      <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>Very Narrow Aisle Lithium</h2>

                <p>Gudang sempit? Tidak masalah!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">



                    @foreach  ($vnalions as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



      <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>Aerial Platforms Lithium</h2>

                <p>Perawatan gedung tidak pernah semudah ini!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                    

                    @foreach ($aeriallions as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



          <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>E-Trucks 3 Wheels Forklift Trucks</h2>

                <p>Jangkau barang Anda tidak peduli gang sempit!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                    

                    @foreach ($etruck3wheels as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



      <!-- ======= productlist Section ======= -->

    <section id="productlist" class="productlist">

        <div class="container">



            <div class="section-header">

                <h2>E-Trucks 4 Wheels Forklift Trucks</h2>

                <p>Tingkatkan produksi Anda dengan forklift HANGCHA!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                                

                    @foreach ($etruck4wheels as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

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



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Diesel A Series IC Forklift</h2>

            <p>Model terbaru, Kekuatan terbaik!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                            

                @foreach ($aseriesics as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>



</section><!-- End productlist Section -->



<!-- ======= productlist Section ======= -->

<section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Diesel X Series IC Forklift</h2>

            <p>Tipe High-End untuk Anda yang spesial!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                    

                @foreach  ($xseriesics as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Diesel XF Series IC Forklift</h2>

            <p>Lebih modern plihan LPG!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">



                @foreach ($xfseriesics as $item)                

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Diesel Heavy Duty IC Forklift Trucks</h2>

            <p>Terminal, Pelabuhan, dimanapun, Heacy Duty Series Siap!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                                

                @foreach ($hdseriesics as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



      <!-- ======= productlist Section ======= -->

      <section id="productlist" class="productlist">

        <div class="container">

    

            <div class="section-header">

                <h2>Pallet Trucks</h2>

                <p>Pindahkan barang Anda dengan mudah!</p>

            </div>

                    

            <div class="productlist-slider swiper">

                <div class="swiper-wrapper">

                                

                    @foreach  ($pallettrucks as $item) 

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

                <div class="swiper-pagination"></div>

            </div>

    

        </div>

    </section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Pallet Stackers</h2>

            <p>Jangkau barang Anda tanpa kesulitan!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                                

                @foreach  ($palletstackers as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Reach Truck</h2>

            <p>Jangkau barang Anda!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                                

                @foreach  ($reachtrucks as $item)   

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Order Pickers</h2>

            <p>Ambil, taruh, tempatkan!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                                

                @foreach ($orderpickers as $item)    

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Tow Tractor</h2>

            <p>Dipercaya oleh bandara ternama di dunia!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                            

                @foreach ($towtractors as $item)    

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Rough Terrain Forklift</h2>

            <p>Medan sesulit apapun, tidak masalah!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                                

                @foreach  ($rttrucks as $item)

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Very Narrow Aisle</h2>

            <p>Gang sempit akan dilalui dengan mudah!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                                

                @foreach  ($vnatrucks as $item)    

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



  <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Aerial Platform</h2>

            <p>Permudah mobilitas pekerjaan maintenance gedung Anda!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                                

                @foreach  ($aerialplatforms as $item)    

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->



      <!-- ======= productlist Section ======= -->

  <section id="productlist" class="productlist">

    <div class="container">



        <div class="section-header">

            <h2>Explosion Proof</h2>

            <p>Pabrik Fokrlift pertama yang mendapatkan rating ExProof!</p>

        </div>

                

        <div class="productlist-slider swiper">

            <div class="swiper-wrapper">

                                

                @foreach  ($exproofs as $item)    

                    <div class="swiper-slide">

                        <div class="productlist-item">

                            <img src="{{ Voyager::image($item->thumbnail) }}" class="productlist-item-img-top" width="100%">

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

                                    <a href="{{route('productDetail', $item->slug)}}" class="btn btn-primary btn-sm">Pelajari</a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

            <div class="swiper-pagination"></div>

        </div>



    </div>

</section><!-- End productlist Section -->





<!-- ======= Footer ======= -->

@include('front.includes.footer')

<!-- End Footer -->





</body>



</html>