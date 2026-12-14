<!DOCTYPE html>
<html lang="en">

<head>
  @include('front.includes.gtag')
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Blog|HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>
  <meta content="Jenis forklift, Harga sewa forklift, Panduan pengoperasian forklift, Tempat sewa forklift, Forklift listrik vs diesel, Sertifikasi pengemudi forklift, Harga forklift bekas, Forklift 3 ton, Jual sparepart forklift, Keamanan penggunaan forklift, Rental forklift harian, Forklift mini, Tips perawatan forklift, Harga forklift baru, Forklift kapasitas besar, Pemilihan ban forklift, Daftar merek forklift, Forklift second, Jenis baterai forklift, Forklift untuk gudang kecil, Penyewaan forklift bulanan, Harga sparepart forklift, Forklift 5 ton, Kursus pengemudi forklift, Forklift kompak, Jasa perbaikan forklift, Forklift off-road, Panduan memilih forklift, Harga forklift elektrik, Forklift untuk industri makanan, Forklift 10 ton, Perbandingan forklift, Forklift dengan kabin, Harga sewa forklift per jam, Forklift all-terrain, Sistem hidrolik forklift, Forklift 2 ton, Harga forklift Linde, Pemilihan forklift gas vs listrik, Forklift untuk industri otomotif, Forklift 7 ton, Biaya perawatan forklift" name="keywords">
  <meta content="Jenis forklift, Harga sewa forklift, Panduan pengoperasian forklift, Tempat sewa forklift, Forklift listrik vs diesel, Sertifikasi pengemudi forklift, Harga forklift bekas, Forklift 3 ton, Jual sparepart forklift, Keamanan penggunaan forklift, Rental forklift harian, Forklift mini, Tips perawatan forklift, Harga forklift baru, Forklift kapasitas besar, Pemilihan ban forklift, Daftar merek forklift, Forklift second, Jenis baterai forklift, Forklift untuk gudang kecil, Penyewaan forklift bulanan, Harga sparepart forklift, Forklift 5 ton, Kursus pengemudi forklift, Forklift kompak, Jasa perbaikan forklift, Forklift off-road, Panduan memilih forklift, Harga forklift elektrik, Forklift untuk industri makanan, Forklift 10 ton, Perbandingan forklift, Forklift dengan kabin, Harga sewa forklift per jam, Forklift all-terrain, Sistem hidrolik forklift, Forklift 2 ton, Harga forklift Linde, Pemilihan forklift gas vs listrik, Forklift untuk industri otomotif, Forklift 7 ton, Biaya perawatan forklift, Harga forklift Toyota, Forklift untuk pemuatan kontainer, Forklift 8 ton, Cara mengemudi forklift dengan aman, Forklift untuk pertanian, Pemeliharaan forklift rutin, Forklift 15 ton, Panduan membeli forklift bekas, Harga forklift Mitsubishi, Forklift dengan boom extension, Forklift untuk logistik, Forklift 20 ton, Penyewaan forklift perusahaan, Forklift untuk pengangkatan tinggi, Forklift tiga roda, Harga forklift Hyster, Forklift untuk penggunaan indoor, Forklift 12 ton, Teknologi terbaru forklift, Forklift untuk proyek konstruksi" name="description">

  <!-- Favicons -->
  <link href="{{asset('assets/img/favicon.png')}}" rel="icon">
  <link href="{{asset('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">
  @include('front.includes.canonical')
</head>

<body>

  <!-- ======= Header ======= -->
  @include('front.includes.top-header')
  <!-- End Header -->

  <main id="main">

      <!--------- ======== Bannercontact ========= --------->
      <div class="bannercontact">
        <img src="{{('assets/img/banner/news-banner.jpg')}}">
      </div>
    <!---- ====End Bannercontact ====== ----->

    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Blog</h2>
          <ol>
            <li><a href="{{route('site')}}">Beranda</a></li>
            <li>Blog</li>
          </ol>
        </div>

      </div>
    </div><!-- End Breadcrumbs -->

    <!-- ======= Blog Section ======= -->
    <section id="blog" class="blog">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-8">
            <div class="row gy-4 posts-list">

                @foreach ($posts as $post)
                    <div class="col-lg-6">
                
                        <article class="d-flex flex-column">

                            <div class="post-img">
                              <img src="{{ Voyager::image($post->image) }}" alt="" class="img-fluid">
                            </div>
  
                            <h2 class="title">
                                <a href="{{route('post.detail', $post->slug)}}">{{ $post->title}}</a>
                            </h2>
  
                            <div class="meta-top">
                                <ul>
                                    <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a href="{{route('post.detail', $post->slug)}}"><time datetime="2022-01-01">{{$post->created_at}}</time></a></li>
                                </ul>
                            </div>
  
                            <div class="content">
                                <p>
                                {{$post->excerpt}}
                                </p>
                            </div>
  
                          <div class="read-more mt-auto align-self-end">
                            <a href="{{route('post.detail', $post->slug)}}">Read More</a>
                          </div>
  
                        </article>
                
                    </div><!-- End post list item -->
                @endforeach

            </div><!-- End blog posts list -->

              <!-- Pagination -->
              <div class="blog-pagination">
                <ul class="pagination justify-content-center">
                    {{ $posts->links() }}
                </ul>
              </div><!-- End blog pagination -->

          </div>

          <div class="col-lg-4">

            <div class="sidebar">

              <div class="sidebar-item search-form">
                <h3 class="sidebar-title">Search</h3>
                <form action="{{ route('blog.search') }}" class="mt-3" method="GET">
                    <input type="text" name="search" value="{{ isset($query) ? $query : '' }}">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div><!-- End sidebar search formn-->


              <div class="sidebar-item categories">
                <h3 class="sidebar-title">Categories</h3>

                  @foreach($categories as $category)
                    <ul class="mt-3">
                      <li><a href="{{route('blog', $category->slug)}}">{{$category->name}}</a></li>
                    </ul>
                  @endforeach
                  
              </div><!-- End sidebar categories-->

              <div class="sidebar-item recent-posts">
                <h3 class="sidebar-title">Recent Posts</h3>

                @foreach($recentPosts as $post)
                  <div class="mt-3">
                    <div class="post-item mt-3">
                        <img src="{{ Voyager::image($post->image) }}" alt="" class="flex-shrink-0">
                        <div>
                            <h4><a href="{{route('post.detail', $post->slug)}}">{{ $post->title }}</a></h4>
                            <time datetime="{{ $post->created_at->format('Y-m-d') }}">{{ $post->created_at->format('M j, Y') }}</time>
                        </div>
                    </div><!-- End recent post item-->
                  </div>
                @endforeach
            
              </div><!-- End sidebar recent posts-->


            </div><!-- End Blog Sidebar -->

          </div>

        </div>

      </div>
    </section><!-- End Blog Section -->

  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
  @include('front.includes.footer')
  <!-- End Footer -->

</body>

</html>