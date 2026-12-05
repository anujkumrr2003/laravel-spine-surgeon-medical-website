<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  {{-- Har page ka apna SEO (title, description, og, twitter, schema) yahan aata hai.
     Wo code har page file ke andar @section('seo') me likha hai. --}}
  @yield('seo')
  <meta name="theme-color" content="#0d5aa7">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}?v=5" rel="stylesheet">
</head>

<body @hasSection('loader') class="lock" @endif>

  @hasSection('loader')
  <div id="preloader" class="d-none">
    <div class="pl-curtain top"></div>
    <div class="pl-curtain bottom"></div>
    <div class="pl-glow"></div>
    <div class="pl-center">
      <div class="pl-orb">
        <span class="ring r1"></span><span class="ring r2"></span><span class="ring r3"></span>
        <div class="spine"><i class="cord"></i><b class="vb v1"></b><b class="vb v2"></b><b class="vb v3"></b><b class="vb v4"></b><b class="vb v5"></b><b class="vb v6"></b></div>
      </div>
      <h2 class="pl-name">Dr. Lokesh Kumar Sharma</h2>
      <p class="pl-sub">Spine Surgeon &middot; Jaipur</p>
      <div class="pl-bar"><span></span></div>
      <div class="pl-pct"><span id="plNum">0</span>%</div>
    </div>
    <i class="pl-p p1"></i><i class="pl-p p2"></i><i class="pl-p p3"></i><i class="pl-p p4"></i><i class="pl-p p5"></i><i class="pl-p p6"></i>
  </div>
  @endif
  <div id="progress"></div>
  <div class="cursor-glow"></div>

  <div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
      <div><a href="tel:{{ $site['tel'] }}"><i class="bi bi-telephone-fill"></i> {{ $site['phone'] }}</a>
        <a href="mailto:{{ $site['email'] }}" class="ms-4"><i class="bi bi-envelope-fill"></i> {{ $site['email'] }}</a>
      </div>
      <div><i class="bi bi-clock-fill"></i> {{ $site['timing'] }} &middot; Sun by appointment</div>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg main-nav" id="nav">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">
        <img src="{{ asset('img/logo.png') }}" alt="Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur" class="brand-logo" width="192" height="41">
      </a>

      <style>
        .navbar-toggler .close-ico {
          display: none !important
        }

        .navbar-toggler .open-ico {
          display: inline-block !important
        }

        .navbar-toggler .bi-x-lg {
          display: none !important
        }
      </style>
      <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation">
        <i class="bi bi-list open-ico"></i>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="bi bi-house-door"></i> Home</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"><i class="bi bi-person-badge"></i> About Us</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}"><i class="bi bi-bandaid"></i> Services</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}"><i class="bi bi-images"></i> Gallery</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('reviews') ? 'active' : '' }}" href="{{ route('reviews') }}"><i class="bi bi-stars"></i> Reviews</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}"><i class="bi bi-geo-alt"></i> Contact Us</a></li>
          <li class="nav-item ms-lg-3 mt-3 mt-lg-0"><a href="#" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#callbackModal"><i class="bi bi-calendar2-check"></i> Book Appointment</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- @yield('content') -->

  <main id="page">
@yield('content')
</main>

  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4" data-aos="fade-up">
          <a class="navbar-brand mb-3" href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="Spine Surgeon Jaipur" class="brand-logo footer-logo" width="192" height="41"></a>
          <p>Bone &amp; Spine Department, Vaidik Institute of Medical Sciences and Research Centre, Mansarovar, Jaipur — comprehensive, evidence-based and affordable spine care.</p>
          <div class="social">
            <a href="{{ $site['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="{{ $site['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-2" data-aos="fade-up" data-aos-delay="100">
          <h5>Quick Links</h5>
          <ul class="list-unstyled flinks">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('gallery') }}">Gallery</a></li>
            <li><a href="{{ route('reviews') }}">Reviews</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
          <h5>Timing</h5>
          <p class="mb-1"><i class="bi bi-clock"></i> {{ $site['timing'] }}</p>
          <p class="mb-1"><i class="bi bi-laptop"></i> {{ $site['timing_online'] }}</p>
          <p class="mb-1"><i class="bi bi-calendar-check"></i> {{ $site['timing_sunday'] }}</p>
          <h5 class="mt-4">Contact</h5>
          <p class="mb-1"><i class="bi bi-telephone"></i> {{ $site['phones'] }}</p>
          <p><i class="bi bi-envelope"></i> {{ $site['email'] }}<br><i class="bi bi-envelope-paper"></i> {{ $site['email_services'] }} <small>(services)</small></p>
        </div>
        <div class="col-lg-3" data-aos="fade-up" data-aos-delay="300">
          <h5>Address</h5>
          <p><i class="bi bi-geo-alt"></i> {{ $site['hospital'] }}, {{ $site['address'] }}</p>
        </div>
      </div>
      <div class="copy">© {{ date('Y') }} Spine Surgeon Jaipur. Designed &amp; Developed By <a href="https://www.spinesurgeonjaipur.co.in/">Vedic Ortho Superspeciality Center</a></div>
    </div>
  </footer>

  <div class="float-btns">
    <a href="https://api.whatsapp.com/send?phone={{ $site['tel'] }}" target="_blank" class="wa" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
    <a href="tel:{{ $site['tel'] }}" class="ph" aria-label="Call"><i class="bi bi-telephone-fill"></i></a>
    <a href="#" id="toTop" aria-label="Top"><i class="bi bi-arrow-up"></i></a>
  </div>

  <div class="modal fade" id="callbackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content lux-modal">
        <div class="modal-header border-0">
          <h5 class="modal-title">Request a Call Back!</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form class="ajax-form" action="{{ route('enquiry.store') }}" method="post">
            @csrf
            <input class="form-control" name="name" placeholder="Name" required>
            <input class="form-control" name="phone" placeholder="Phone No." required>
            <input class="form-control" type="email" name="email" placeholder="Email">
            <textarea class="form-control" name="message" rows="3" placeholder="Describe your problem"></textarea>
            <button class="btn btn-gold w-100">Submit Request</button>
            <div class="form-msg"></div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="{{ asset('assets/js/main.js') }}?v=3"></script>
</body>

</html>