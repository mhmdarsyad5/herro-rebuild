<!DOCTYPE html>

<html lang="en">



<head>
  @include('front.includes.gtag')

  <meta charset="utf-8">

  <meta content="width=device-width, initial-scale=1.0" name="viewport">



  <title>Pallet Truck Forklift |HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>

  <meta content="Pallet Truck, Pallet Mover, HANGCHA, Forklift, Lithium, Lead Acid, Dealer Forklift, PT Herro Dynamics Indonesia" name="keywords">

  <meta content="Temukan berbagai jenis Pallet Truck dan Pallet Mover HANGCHA Forklift Lead-acid dan layanan dealer forklift terbaik di Indonesia dengan PT Herro Dynamics Indonesia." name="description">

  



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

    <img src="{{asset('assets/img/banner/A series Mini range pallet truck II.jpg')}}">

  </div>

  <!------ ==== end bannerawal ===== ----->


  
  <!------ ==== product cards ===== ----->

    <section id="productlist" class="productlist">

        <div class="container">



        <div class="section-header">

            <h2>Pallet Truck</h2>

            <p>Optimalkan operasi pengangkutan dan pemindahan barang di gudang Anda dengan pallet truck yang handal.</p>

            <p>Pallet truck adalah solusi yang efisien dan efektif untuk mengangkut barang di sekitar gudang atau fasilitas logistik Anda. Dengan desain yang ergonomis dan kemampuan angkut yang kuat, pallet truck memungkinkan pengguna untuk melakukan tugas-tugas tersebut dengan mudah dan efisien.</p>

        </div>

        <div class="section-header">
            <h2>Pallet Truck Lithium Powered</h2>
        </div>

        
        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($patrulion as $item)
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

            </div>
        </div>

        </div>



    </section>

  <!------ ==== product cards ===== ----->

    <section id="productlist" class="productlist">

        <div class="container">


        <div class="section-header">

            <h2>Lead-Acid Powered Pallet Truck</h2>

        </div>

        
        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($pallettrucks as $item)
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

            </div>
        </div>

        </div>



    </section>



    <!-- ======= Footer ======= -->

    @include('front.includes.footer')

    <!-- End Footer -->





</body>



</html>