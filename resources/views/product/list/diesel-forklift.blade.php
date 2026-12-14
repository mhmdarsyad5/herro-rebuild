<!DOCTYPE html>
<html lang="en">

<head>
  @include('front.includes.gtag')
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>IC/Diesel Forklift | HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>
  <meta content="IC forklift, Diesel forklift, Forklift dealer, HANGCHA, PT Herro Dynamics Indonesia" name="keywords">
  <meta content="Temukan berbagai pilihan IC/Diesel Forklift berkualitas dari HANGCHA, dealer forklift terpercaya di Indonesia. Dapatkan solusi terbaik untuk kebutuhan material handling Anda bersama PT Herro Dynamics Indonesia." name="description">
  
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
    <img src="{{asset('assets/img/banner/37e8446077632a0c42c35a5523db2f3b.jpg')}}">
  </div>
  <!------ ==== end bannerawal ===== ----->

    <!-- ======= productlist Section ======= -->
    <section id="productlist" class="productlist">
        <div class="container">

            <div class="section-header">
                <h2>Forklift Diesel</h2>
                <p>Optimalkan operasi material handling Anda dengan forklift diesel yang handal dan efisien.</p>
                <p>Forklift diesel merupakan solusi yang tangguh untuk berbagai kebutuhan pengangkutan dan pemindahan barang di lingkungan industri dan gudang. Dengan kekuatan mesin diesel yang kuat dan performa yang stabil, forklift ini siap menangani tugas-tugas berat dengan efisiensi tinggi.</p>
            </div>
                    
            <div class="productlist">

                <div class="section-header">
                    <h2>A Series</h2>
                </div>

                <div class="container-fluid d-flex justify-content-center">
                    <div class="row mt-5">
                            
                        @foreach ($aseries as $item)
                        <div class="col-12 col-md-4">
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
            </div>


            <div class="productlist">
                <div class="section-header">
                    <h2>X Series (High-end)</h2>
                </div>

                <div class="container-fluid d-flex justify-content-center">
                    <div class="row mt-5">
                            
                        @foreach ($xseries as $item)
                        <div class="col-12 col-md-4">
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
            </div>

            <div class="productlist">
                <div class="section-header">
                    <h2>XF Series</h2>
                </div>

                <div class="container-fluid d-flex justify-content-center">
                    <div class="row mt-5">
                            
                        @foreach ($xfseries as $item)
                        <div class="col-12 col-md-4">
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
            </div>

            <div class="productlist">

                <div class="section-header">
                    <h2>Heavy Duty Series</h2>
                </div>

                <div class="container-fluid d-flex justify-content-center">
                    <div class="row mt-5">
                            
                        @foreach ($hdseries as $item)
                        <div class="col-12 col-md-4">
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
            </div>
        
    </section>

    <!-- ======= Footer ======= -->
    @include('front.includes.footer')
    <!-- End Footer -->


</body>

</html>