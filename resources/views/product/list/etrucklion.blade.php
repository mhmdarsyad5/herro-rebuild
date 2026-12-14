<!DOCTYPE html>
<html lang="en">

<head>
  @include('front.includes.gtag')
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>E-Truck Forklift Lithium|HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>
  <meta content="E-Truck, HANGCHA, Forklift, Lithium, Dealer Forklift, PT Herro Dynamics Indonesia" name="keywords">
  <meta content="Temukan berbagai jenis E-Truck HANGCHA Forklift Lithium dan layanan dealer forklift terbaik di Indonesia dengan PT Herro Dynamics Indonesia." name="description">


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
    <img src="{{asset('assets/img/banner/d98c1f3a4e84cb78a82dec7c7d7950aa.jpg')}}">
  </div>
  <!------ ==== end bannerawal ===== ----->

  <!------ ==== product cards ===== ----->
    <section id="productlist" class="productlist">
        <div class = "container">

        <div class="section-header">
            <h2>Forklift Lithium-Ion</h2>
            <p>Optimalkan produktivitas gudang Anda dengan solusi forklift terbaru berbasis teknologi lithium-ion.</p>
            <p>Dengan keunggulan daya tahan baterai yang lebih lama, pengisian baterai yang cepat, dan kinerja yang handal, forklift lithium-ion menjadi pilihan terbaik untuk menangani tugas-tugas berat dalam lingkungan gudang modern.</p>
        </div>

        <div class="section-header">
            <h2>E-Truck/Counterbalance Lithium</h2>
        </div>

        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($etrucklion as $item)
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

        <div class="section-header">
            <h2>Pallet Truck/Pallet Mover Lithium</h2>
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

        <div class="section-header">
            <h2>Pallet Stacker</h2>
        </div>

        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($packerlion as $item)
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

        <div class="section-header">
            <h2>Reach Truck</h2>
        </div>

        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($retrucklion as $item)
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

        <div class="section-header">
            <h2>Order Pickers</h2>
        </div>

        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($opicklion as $item)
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

        <div class="section-header">
            <h2>Tow Tractors</h2>
        </div>

        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($totorlion as $item)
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

        <div class="section-header">
            <h2>Rough Terrain Forklift</h2>
        </div>

        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($rtlion as $item)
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

        <div class="section-header">
            <h2>Very Narrow Aisle Trucks</h2>
        </div>

        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($vnalion as $item)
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

        <div class="section-header">
            <h2>Aerial Platforms</h2>
        </div>

        <div class="container-fluid d-flex justify-content-center">
            <div class="row mt-5">

                @foreach ($aeriallion as $item)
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