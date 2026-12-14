<!DOCTYPE html>
<html lang="en">

<head>
  @include('front.includes.gtag')
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>{{$post->title}}|HANGCHA INDONESIA Dealer Forklift - PT Herro Dynamics Indonesia</title>
  <meta content="{{$post->meta_keywords}}" name="keywords">
  <meta content="{{$post->meta_description}}" name="description">

  <!-- Favicons -->
  <link href="{{asset('assets/img/favicon.png')}}" rel="icon">
  <link href="{{asset('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">
  @include('front.includes.canonical')
</head>

<body>

  <!-- ======= Header ======= -->
  @include('front.includes.top-header')
  <!-- End Header -->

      <!-- ======= Breadcrumbs ======= -->
      <div class="breadcrumbspost">
        <div class="container">
  
          <div class="d-flex justify-content-between align-items-center">
            <h2>{{$post->title}}</h2>
            <ol>
              <li><a href="{{route('site')}}">Beranda</a></li>
              <li><a href="{{route('blog')}}">Blog</a></li>
              <li>{{$post->title}}</li>
            </ol>
          </div>
  
        </div>
      </div><!-- End Breadcrumbs -->

  <section id="blog" class="blog">
    <div class="container">

      <div class="row g-5">

        <div class="col-lg-8">

          <article class="blog-details">

            <div class="post-img">
              <img src="{{ Voyager::image($post->image) }}" alt="" class="img-fluid">
            </div>

            <h2 class="title">{{$post->title}}</h2>

            <div class="meta-top">
              <ul>
                <li class="d-flex align-items-center"><i class="bi bi-clock"></i><time datetime="{{ $post->created_at->format('Y-m-d') }}">{{ $post->created_at->format('M j, Y') }}</time></li>
              </ul>
            </div><!-- End meta top -->

            <div class="content">
              <p>
                {!!$post->body!!}
              </p>
            </div><!-- End post content -->

          </article><!-- End blog post -->

        </div>

        <div class="col-lg-4">

            <div class="sidebardetail">
  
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
  </section><!-- End Blog Details Section -->

  <!-- ======= Footer ======= -->
  @include('front.includes.footer')
  <!-- End Footer -->

</body>

</html>