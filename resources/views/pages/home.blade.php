@extends('layouts.app')
@php $img = asset('img').'/'; @endphp  {{-- saari images public/img folder se --}}
@php
  // ====== HOME PAGE FAQ (yahi data page par dikhta hai aur yahi Google schema me jaata hai) ======
  $brand     = 'Vaidik Institute of Medical Sciences and Research Centre';
  $brandLink = '<a href="'.url('/').'" title="Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur">'.$brand.'</a>';
  $faqs = [
    ['Who is the best spine surgeon in Jaipur?',
     'Dr. Lokesh Kumar Sharma is a senior orthopaedic and spine surgeon in Jaipur (MBBS, D.Ortho, DNB Orthopaedics, MNAMS) with more than 5,000 surgeries performed. He treats patients at the Bone &amp; Spine Department of '.$brandLink.', Mansarovar, offering microscopic, endoscopic, minimally invasive and complex spine surgery along with non-surgical care.'],
    ['Where is Dr. Lokesh Kumar Sharma’s spine clinic in Jaipur and how can I book an appointment?',
     'The clinic is at '.$brandLink.', 119/150 Vikramaditya Marg, SFS, Agarwal Farm, Mansarovar, Jaipur, Rajasthan 302020. To book a consultation call +91 7737990686 or +91 141 2949967, message on WhatsApp, or use the &ldquo;Book Appointment&rdquo; button on <a href="'.url('/').'">'.parse_url(url('/'), PHP_URL_HOST).'</a>.'],
    ['What are the consultation timings of the spine surgeon in Jaipur?',
     'Dr. Lokesh Kumar Sharma consults at '.$brand.' during '.$site['timing'].'; Sunday consultation is by appointment. Please call ahead to confirm your slot, especially for follow-up visits and online consultation.'],
    ['Does every back pain or leg pain need spine surgery?',
     'No. Most patients with back pain or leg pain do not need an operation. After a full clinical assessment, many spinal problems are managed with non-surgical treatment, medicines and physiotherapy. Surgery is advised only when it is truly indicated, so that every patient receives the right treatment at the right time.'],
    ['Which spine surgeries are performed by Dr. Lokesh Kumar Sharma in Jaipur?',
     'Procedures include open spine surgery, microscopic spine surgery, endoscopic spine surgery, cervical spine surgery, disc replacement, spine fusion, deformity correction, spinal tumor surgery, vertebroplasty and kyphoplasty, tubercular spine surgery, pediatric spine surgery and spine trauma treatment. See all <a href="'.route('services').'">spine surgery services in Jaipur</a>.'],
    ['What is endoscopic spine surgery and who is it suitable for?',
     'Endoscopic spine surgery is a minimally invasive technique in which the spine problem, such as a slipped (herniated) disc, is treated through a very small incision using a thin camera and fine instruments. It generally means less tissue damage and a faster return to routine activity. Whether it suits you depends on your scan findings and symptoms, which Dr. Lokesh Kumar Sharma evaluates at '.$brand.'.'],
    ['What non-surgical treatments are available for spine problems in Jaipur?',
     'Depending on the diagnosis, non-surgical care can include medicines, rest and activity modification, posture correction and a planned physiotherapy programme. These options are tried first wherever clinically appropriate, and surgery is discussed only if symptoms do not settle or if there is a serious nerve or spinal cord problem.'],
    ['When should I see a spine specialist?',
     'Consult a spine specialist if back or neck pain lasts more than a few weeks, pain travels to the arm or leg, or you notice tingling, numbness or weakness. Sudden leg weakness, loss of bladder or bowel control, or pain after an injury or fall needs urgent medical attention. You can <a href="'.route('contact').'">contact Dr. Lokesh Kumar Sharma</a> for an assessment.'],
    ['What is the cost of spine surgery in Jaipur?',
     'The cost depends on the diagnosis, the type of procedure (microscopic, endoscopic, fusion, etc.), implants if needed, and the length of hospital stay. '.$brand.' focuses on comprehensive, evidence-based and affordable spine care. Call +91 7737990686 for a personalised estimate after consultation.'],
    ['Do you provide rehabilitation for spinal cord injury patients?',
     'Yes. Rehabilitation after spinal cord injury is an important part of care at '.$brandLink.'. A structured, scientifically proven rehabilitation programme helps patients become as independent as possible in daily life, with the support of the patient and family members.'],
  ];
  $faqSchema = array_map(fn($f) => [
      '@type' => 'Question',
      'name'  => html_entity_decode(strip_tags($f[0])),
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
  ], $faqs);
@endphp

@section('seo')
{{-- =====================================================
     SEO  (is page ka)  -  neeche ke tags ko apne hisaab se edit karein
     ===================================================== --}}

{{-- 1) BASIC SEO --}}
<title>Best Spine Surgeon in Jaipur | Dr. Lokesh Kumar Sharma</title>
<meta name="description" content="Dr. Lokesh Kumar Sharma, best spine surgeon in Jaipur. Microscopic, endoscopic and minimally invasive spine surgery at Vaidik Institute, Mansarovar.">
<meta name="keywords" content="spine surgeon jaipur, best spine surgeon in jaipur, spine surgery jaipur, endoscopic spine surgery, microscopic spine surgery, minimally invasive spine surgery, back pain treatment jaipur, Dr Lokesh Kumar Sharma">
<meta name="author" content="Dr. Lokesh Kumar Sharma">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<link rel="canonical" href="{{ url('/') }}">
<link rel="alternate" hreflang="en-in" href="{{ url('/') }}">
<link rel="alternate" hreflang="x-default" href="{{ url('/') }}">

{{-- 2) LOCAL / GEO SEO (Jaipur) --}}
<meta name="geo.region" content="IN-RJ">
<meta name="geo.placename" content="Jaipur">
<meta name="geo.position" content="26.8528;75.7589">
<meta name="ICBM" content="26.8528, 75.7589">

{{-- 3) OPEN GRAPH (Facebook, WhatsApp, LinkedIn share preview) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="Best Spine Surgeon in Jaipur | Dr. Lokesh Kumar Sharma">
<meta property="og:description" content="Dr. Lokesh Kumar Sharma, best spine surgeon in Jaipur. Microscopic, endoscopic and minimally invasive spine surgery at Vaidik Institute, Mansarovar.">
<meta property="og:url" content="{{ url('/') }}">
<meta property="og:image" content="{{ $img }}slider1.jpg">
<meta property="og:image:alt" content="Best Spine Surgeon in Jaipur - Dr. Lokesh Kumar Sharma">

{{-- 4) TWITTER (X) CARD --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Best Spine Surgeon in Jaipur | Dr. Lokesh Kumar Sharma">
<meta name="twitter:description" content="Dr. Lokesh Kumar Sharma, best spine surgeon in Jaipur. Microscopic, endoscopic and minimally invasive spine surgery at Vaidik Institute, Mansarovar.">
<meta name="twitter:image" content="{{ $img }}slider1.jpg">
<meta name="twitter:image:alt" content="Best Spine Surgeon in Jaipur - Dr. Lokesh Kumar Sharma">

{{-- 5) SCHEMA / STRUCTURED DATA (JSON-LD) - Google rich results ke liye
     NOTE: Blade me "@@context" hi likhna hai (do @). Browser me ye "@context" ban jata hai. --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@graph": [
      {
        "@type": "WebSite",
        "@id": "{{ url('/') }}#website",
        "url": "{{ url('/') }}",
        "name": "Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur",
        "inLanguage": "en-IN"
      },
      {
        "@type": "WebPage",
        "@id": "{{ url('/') }}#webpage",
        "name": "Best Spine Surgeon in Jaipur | Dr. Lokesh Kumar Sharma",
        "description": "Dr. Lokesh Kumar Sharma, best spine surgeon in Jaipur. Microscopic, endoscopic and minimally invasive spine surgery at Vaidik Institute, Mansarovar.",
        "url": "{{ url('/') }}",
        "inLanguage": "en-IN",
        "isPartOf": { "@id": "{{ url('/') }}#website" }
      },
      {
        "@type": "Hospital",
        "@id": "{{ url('/') }}#hospital",
        "name": "Vaidik Institute Of Medical Sciences And Research Centre",
        "alternateName": "Dr. Lokesh Kumar Sharma - Spine Surgeon in Jaipur",
        "url": "{{ url('/') }}",
        "image": "{{ $img }}slider1.jpg",
        "telephone": "+91-141-2949967",
        "email": "vimsrcjpr@gmail.com",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "119/150, Vikramaditya Marg, SFS, Agarwal Farm, Mansarovar",
          "addressLocality": "Jaipur",
          "addressRegion": "Rajasthan",
          "postalCode": "302020",
          "addressCountry": "IN"
        },
        "geo": { "@type": "GeoCoordinates", "latitude": 26.8528144, "longitude": 75.7588972 },
        "openingHoursSpecification": [
          { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"], "opens": "09:00", "closes": "14:00" },
          { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"], "opens": "17:00", "closes": "20:00" }
        ],
        "sameAs": [
          "https://www.facebook.com/vaidikhospitalmansarovar",
          "https://youtube.com/@bonespinevaidiksuperspecia847"
        ]
      },
      {
        "@type": "Physician",
        "@id": "{{ url('/') }}#physician",
        "name": "Dr. Lokesh Kumar Sharma",
        "description": "Senior Orthopaedic Surgeon and Spine Specialist in Jaipur. MBBS, D.Ortho, DNB (Orthopaedics), MNAMS. More than 5,000 surgeries performed.",
        "url": "{{ url('/') }}",
        "image": "{{ $img }}doctor.jpg",
        "telephone": "+91-7737990686",
        "email": "vimsrcjpr@gmail.com",
        "medicalSpecialty": ["Musculoskeletal", "Surgical"],
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "119/150, Vikramaditya Marg, SFS, Agarwal Farm, Mansarovar",
          "addressLocality": "Jaipur",
          "addressRegion": "Rajasthan",
          "postalCode": "302020",
          "addressCountry": "IN"
        },
        "geo": { "@type": "GeoCoordinates", "latitude": 26.8528144, "longitude": 75.7588972 },
        "openingHoursSpecification": [
          { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"], "opens": "09:00", "closes": "14:00" },
          { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"], "opens": "17:00", "closes": "20:00" }
        ],
        "worksFor": { "@type": "Hospital", "name": "Vaidik Institute Of Medical Sciences And Research Centre" },
        "sameAs": [
          "https://www.facebook.com/vaidikhospitalmansarovar",
          "https://youtube.com/@bonespinevaidiksuperspecia847"
        ]
      },
      {
        "@type": "FAQPage",
        "@id": "{{ url('/') }}#faq",
        "url": "{{ url('/') }}#faq",
        "inLanguage": "en-IN",
        "isPartOf": { "@id": "{{ url('/') }}#webpage" },
        "about": { "@id": "{{ url('/') }}#physician" },
        "mainEntity": {!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
      }
  ]
}
</script>
@endsection

@section('loader', 'yes')

@section('content')
<section class="hero">
  <div class="dots"><span style="width:14px;height:14px;left:8%;top:20%"></span><span style="width:8px;height:8px;left:45%;top:75%;animation-delay:1s"></span><span style="width:18px;height:18px;right:12%;top:30%;animation-delay:2s"></span></div>
  <div class="swiper hero-swiper"><div class="swiper-wrapper">
  @foreach(config('doctor.slides') as $i => $s)
    @php
      // slider1.jpg  ->  desktop: slider1-desktop.jpg | mobile: slider1-mobile.jpg  (public/img me)
      // agar -desktop / -mobile file na mile to purani slider1.jpg apne aap use hogi
      $nm  = pathinfo($s[0], PATHINFO_FILENAME);
      $ex  = pathinfo($s[0], PATHINFO_EXTENSION) ?: 'jpg';
      $has = fn($f) => file_exists(public_path('img/'.$f));
      $desk = $has("$nm-desktop.$ex") ? "$nm-desktop.$ex" : $s[0];
      $mob  = $has("$nm-mobile.$ex")  ? "$nm-mobile.$ex"  : $desk;
    @endphp
    <div class="swiper-slide">
      <picture>
        <source media="(max-width: 767px)" srcset="{{ $img.$mob }}">
        <img class="bg" src="{{ $img.$desk }}" alt="{{ $s[1] }}" @if($i === 0) fetchpriority="high" @endif decoding="async">
      </picture>
      <div class="ov"></div>
      <div class="container h-100"><div class="cap">
        <span class="eyebrow">{{ $s[1] }}</span>
        <h1>{{ $s[2] }}</h1>
        <p>{{ $s[3] }}</p>
        <div class="mt-4 d-flex flex-wrap gap-3"><a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal" class="btn btn-gold">Book Appointment</a><a href="{{ route('services') }}" class="btn-line">Our Services</a></div>
      </div></div>
    </div>
  @endforeach
  </div>
  <div class="swiper-button-prev"></div><div class="swiper-button-next"></div><div class="swiper-pagination"></div></div>
</section>

@php
  $stripItems = ['Microscopic Surgery','Endoscopic Spine Surgery','Minimally Invasive','Complex Spine Surgery','Non-Surgical Treatment','Physiotherapy'];
  $stripHtml = '';
  for ($i = 0; $i < 2; $i++) {
      foreach ($stripItems as $t) {
          $stripHtml .= e($t)." <i class='bi bi-gem'></i>";
      }
  }
@endphp
<div class="strip"><div>{!! $stripHtml !!}</div></div>

<section class="sec about" id="about">
  <div class="container"><div class="row align-items-center ">
    <div class="col-lg-5" data-aos="fade-right"><div class="about-img"><img src="{{ $img }}doctor.jpg" alt="Spine Surgeon Jaipur"><div class="badge-float"><b>Dr. Lokesh Kumar Sharma</b><small>Spine Surgeon, Jaipur</small></div></div></div>
    <div class="col-lg-7" data-aos="fade-left">
      <span class="eyebrow serif" style="color:var(--gold3);font-size:1.5rem;font-style:italic">Welcome to</span>
      <h2 class="mb-3">Spine Surgeon <span class="gold-text">Jaipur</span></h2>
      <p>The Bone &amp; Spine Department at Vaidik Institute of Medical Sciences and Research Centre, Mansarovar, Jaipur, established by us, is equipped with all the essential state-of-the-art medical facilities and advanced instruments required for the comprehensive diagnosis and treatment of bone and spinal disorders.</p>
      <p>Not every patient suffering from back pain or leg pain requires surgery. In many cases, spinal problems can be successfully managed through non-surgical interventions, medications, and appropriate physiotherapy.</p>
      <p>We provide both surgical and non-surgical options, with a treatment plan tailored to each patient after a thorough clinical assessment — including microscopic, minimally invasive, endoscopic and complex spine surgery.</p>
      <p><b>The right treatment for the right patient at the right time.</b></p>
      <a href="{{ route('about') }}" class="btn btn-gold mt-2">Read More</a>
    </div>
  </div></div>
</section>

<section class="sec dark" id="why">
  <div class="container">
    <div class="sec-title" data-aos="fade-up"><span class="eyebrow">Why Choose Us</span><h2>Excellence in Spine Care</h2><div class="bar"></div></div>
    <div class="row g-4">
      <div class="col-md-4" data-aos="fade-up"><div class="feat"><i class="bi bi-shield-check"></i><h4 class="mt-3">Surgical &amp; Non-Surgical</h4><p class="mb-0">Treatment chosen after full clinical assessment — surgery only when it is truly needed.</p></div></div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="150"><div class="feat"><i class="bi bi-cpu"></i><h4 class="mt-3">Latest Techniques</h4><p class="mb-0">Microscopic, minimally invasive, endoscopic and complex spine surgery using modern technologies.</p></div></div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300"><div class="feat"><i class="bi bi-heart-pulse"></i><h4 class="mt-3">Patient-Centred Care</h4><p class="mb-0">Medications and appropriate physiotherapy for spinal problems that don't need surgery.</p></div></div>
    </div>
  </div>
</section>

<section class="sec cream" id="services">
  <div class="container">
    <div class="sec-title" data-aos="fade-up"><span class="eyebrow">What We Offer</span><h2>Our Services</h2><div class="bar"></div></div>
    @include('partials.services-grid')
  </div>
</section>

<section class="cta" style="--bg:url('{{ $img }}slider2.jpg')">
  <div class="container" data-aos="zoom-in"><span class="eyebrow">Your spine health matters</span><h2 class="my-3">Back Pain or Leg Pain? Consult <span class="gold-text">Dr. Lokesh Kumar Sharma</span></h2>
  <a href="tel:{{ $site['tel'] }}" class="btn btn-gold me-2"><i class="bi bi-telephone"></i> {{ $site['phone'] }}</a></div>
</section>

<section class="sec" id="reviews">
  <div class="container">
    <div class="sec-title" data-aos="fade-up"><span class="eyebrow">Testimonials</span><h2>What Our Patients Say</h2><div class="bar"></div></div>
    <div data-aos="fade-up">@include('partials.reviews')</div>
  </div>
</section>

<section class="sec cream faq" id="faq">
  <div class="container">
    <div class="sec-title" data-aos="fade-up"><span class="eyebrow">Spine Care Questions</span><h2>Frequently Asked Questions</h2><div class="bar"></div>
      <p class="mt-3 mb-0 faq-intro">Answers to common questions about spine surgery in Jaipur by Dr. Lokesh Kumar Sharma at {!! $brandLink !!}.</p></div>
    <div class="row justify-content-center"><div class="col-lg-10 col-xl-9" data-aos="fade-up">
      <div class="accordion faq-acc" id="faqAcc">
      @foreach($faqs as $i => $f)
        <div class="accordion-item">
          <h3 class="accordion-header" id="fq{{ $i }}">
            <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#fa{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="fa{{ $i }}">{{ $f[0] }}</button>
          </h3>
          <div id="fa{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" aria-labelledby="fq{{ $i }}" data-bs-parent="#faqAcc">
            <div class="accordion-body">{!! $f[1] !!}</div>
          </div>
        </div>
      @endforeach
      </div>
      <div class="text-center mt-4"><a href="#" data-bs-toggle="modal" data-bs-target="#callbackModal" class="btn btn-gold">Ask Your Question</a></div>
    </div></div>
  </div>
</section>

<section class="sec dark" id="contact">
  <div class="container"><div class="row align-items-stretch">
    <div class="col-lg-5" data-aos="fade-right">@include('partials.enquiry')</div>
    <div class="col-lg-7" data-aos="fade-left"><div class="map h-100"><iframe src="{{ $site['map'] }}" loading="lazy" allowfullscreen></iframe></div></div>
  </div></div>
</section>
@endsection
