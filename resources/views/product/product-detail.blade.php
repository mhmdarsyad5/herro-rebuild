<!DOCTYPE html>
<html lang="en">

<head>
  @include('front.includes.gtag')
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>{{$item->title}}|HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>
  <meta content="{{$item->meta_keywords}}" name="keywords">
  <meta content="{{$item->meta_description}}" name="description">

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
    <img src="{{ Voyager::image ($item->banner1) }}">
  </div>
  <!------ ==== end bannerawal ===== ----->
  
  <!-- ======= Breadcrumbs ======= -->
  <div class="breadcrumbs">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <h2>{{$item->title}}</h2>
        <ol>
            <li><a href="{{route('site')}}">Beranda</a></li>
            <li><a href="{{route('product')}}">Produk</a></li>
            <li>{{$item->drive_type}}</li>
            <li>{{$item->title}}</li>
        </ol>
      </div>
    </div>
   </div><!-- End Breadcrumbs -->

   <!-- ======= details produk ======= -->
   <section class="detailpro" class="detailpro">
    <div class="container">
      <div class="row gx-5">
        <div class="col-lg-6">

            <div class="detailspro-slider swiper">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="detailpro-item">
                            <div class="border rounded-4 mb-3 d-flex justify-content-center">
                                <a class="rounded-4">
                                  <img style="max-width: 100%; max-height: 100vh; margin: auto;" class="rounded-4 fit" src="{{ Voyager::image ($item->unit_images1) }}" />
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                      <div class="detailpro-item">
                          <div class="border rounded-4 mb-3 d-flex justify-content-center">
                              <a class="rounded-4">
                                <img style="max-width: 100%; max-height: 100vh; margin: auto;" class="rounded-4 fit" src="{{ Voyager::image ($item->unit_images2) }}" />
                              </a>
                          </div>
                      </div>
                  </div>

                  <div class="swiper-slide">
                    <div class="detailpro-item">
                        <div class="border rounded-4 mb-3 d-flex justify-content-center">
                            <a class="rounded-4">
                              <img style="max-width: 100%; max-height: 100vh; margin: auto;" class="rounded-4 fit" src="{{ Voyager::image ($item->unit_images3) }}" />
                            </a>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                  <div class="detailpro-item">
                      <div class="border rounded-4 mb-3 d-flex justify-content-center">
                          <a class="rounded-4">
                            <img style="max-width: 100%; max-height: 100vh; margin: auto;" class="rounded-4 fit" src="{{ Voyager::image ($item->unit_images4) }}" />
                          </a>
                      </div>
                  </div>
              </div>

                </div>
                <div class="swiper-pagination"></div>
            </div>


        </div>
        <main class="col-lg-6">
          <div class="ps-lg-3">

            <h1 class="title text-dark">
              {{$item->title}}
            </h1>
  
            <p>
              {{$item->excerpt}}
            </p>
  
            <div class="row">
              <dt class="col-3">Drive Type:</dt>
              <dd class="col-9">{{$item->drive_type}}</dd>
  
              <dt class="col-3">Lifting Height</dt>
              <dd class="col-9">{{$item->lift_height}}</dd>
  
              <dt class="col-3">Load Capacity</dt>
              <dd class="col-9">{{$item->load_capacity}}</dd>
  
              <dt class="col-3">Travel Speed</dt>
              <dd class="col-9">{{$item->travel_speed}}</dd>
            </div>
  
            <hr>
  

              <a  href="{{Storage::url((json_decode($item->brochure_unit))[0]->download_link)}}"
                class="btn-primary btn-sm">
                  Unduh Brosur Unit
              </a>
          

              <a href="{{asset('assets/brosur/Katalog Hangcha HDI.pdf')}}" class="btn-primary btn-sm">
                Unduh Katalog Produk
              </a>


          </div>
        </main>
      </div>
    </div>
  </section>
  <!-- content -->
  
  <section class="deskripsiproduk" class="deskripsiproduk">
    <div class="bg-light border-top py-4">
      <div class="container">
        <div class="row gx-4">

            <div class="border rounded-2 px-3 py-2 bg-white">

              <div class="content">
                <div class="tab-pane fade show active" id="ex1-pills-1" role="tabpanel" aria-labelledby="ex1-tab-1">
                  <p>
                    {{$item->deskripsi}}
                  </p>
                  
                  <table class="table border mt-3 mb-2">
                        <tr>
                          <th class="py-2">Drive Type</th>
                          <td class="py-2">{{$item->drive_type}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Lifting Height</th>
                          <td class="py-2">{{$item->lift_height}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Load Capacity</th>
                          <td class="py-2">{{$item->load_capacity}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Travel Speed</th>
                          <td class="py-2">{{$item->travel_speed}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Dimensi</th>
                          <td class="py-2">{{$item->dimensions}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Service Weight</th>
                          <td class="py-2">{{$item->service_weight}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Turning Radius</th>
                          <td class="py-2">{{$item->turning_radius}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Operator Type</th>
                          <td class="py-2">{{$item->operator_type}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Gradeability</th>
                          <td class="py-2">{{$item->gradeability}}</td>
                        </tr>
                        <tr>
                          <th class="py-2">Battery Voltage STD</th>
                          <td class="py-2">{{$item->battery_voltage}}</td>
                        </tr>
                  </table>
                </div>
          
              </div>
            </div>

        </div>
      </div>
    </div>
  </section>

<!-- ======= fiturdetail Section ======= -->
<section id="fiturdetail" class="fiturdetail">
  <div class="container-fluid">

    <div class="row gy-4">

      <div class="col-lg-7 d-flex flex-column justify-content-center align-items-stretch  order-2 order-lg-1">

        <div class="content px-xl-5">
          <h3>Segudang Fitur <strong>Canggih</strong></h3>
          <p>
            HANGCHA menawarkan fitur modern yang terus diperbarui sesuai kebutuhan Anda, tanpa meninggalkan aspek keamanan dan kenyamanan HANGCHA dapat membuktikan bahwa seluruh produknya disukai dan dipercaya oleh pasar Indonesia
          </p>
        </div>

        <div class="accordion accordion-flush px-xl-5" id="fiturdetaillist">

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fiturdetail-content-1">
                <i class="bi bi-check-square-fill"></i>
                {{$item->judul_fitur1}}
              </button>
            </h3>
            <div id="fiturdetail-content-1" class="accordion-collapse collapse" data-bs-parent="#fiturdetaillist">
              <div class="accordion-body">
                {{$item->features_1}}
              </div>
            </div>
          </div><!-- # fiturdetail item-->

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fiturdetail-content-2">
                <i class="bi bi-check-square-fill"></i>
                {{$item->judul_fitur2}}
              </button>
            </h3>
            <div id="fiturdetail-content-2" class="accordion-collapse collapse" data-bs-parent="#fiturdetaillist">
              <div class="accordion-body">
                {{$item->features_2}}
              </div>
            </div>
          </div><!-- # fiturdetail item-->

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fiturdetail-content-3">
                <i class="bi bi-check-square-fill"></i>
                {{$item->judul_fitur3}}
              </button>
            </h3>
            <div id="fiturdetail-content-3" class="accordion-collapse collapse" data-bs-parent="#fiturdetaillist">
              <div class="accordion-body">
                {{$item->features_3}}
              </div>
            </div>
          </div><!-- # fiturdetail item-->

        </div>

      </div>

      
      <div class="col-lg-5 align-items-stretch order-1 order-lg-2 img">
        <div class="detailunit-slider swiper">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="detailunit-item">
                <div class="mb-3 d-flex justify-content-center">
                  <a>
                    <img src="{{ Voyager::image ($item->detail_unit1) }}" />
                  </a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="detailunit-item">
                <div class="mb-3 d-flex justify-content-center">
                  <a>
                    <img src="{{ Voyager::image ($item->detail_unit2) }}" />
                  </a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="detailunit-item">
                <div class="mb-3 d-flex justify-content-center">
                  <a>
                    <img src="{{ Voyager::image ($item->detail_unit3) }}" />
                  </a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="detailunit-item">
                <div class="mb-3 d-flex justify-content-center">
                  <a>
                    <img src="{{ Voyager::image ($item->detail_unit4) }}" />
                  </a>
                </div>
              </div>
            </div>

          </div>
          <div class="swiper-pagination"></div>

            </div>

          </div>

          
      </div>

      <div class="videounit">
        <iframe src="{{$item->video_url}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
      
  </div>

</section><!-- End F.A.Q Section -->




<!-- ======= end of details produk ======= -->

  <!------ ==== bannerawal ===== ----->
  <div class="bannerawal2">
    <img src="{{ Voyager::image ($item->banner2) }}">
  </div>
  <!------ ==== end bannerawal ===== ----->


   @include('front.includes.footer')
   <!-- End Footer -->

</body>

</html>