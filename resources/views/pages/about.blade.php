@extends('layouts.app')
@php $img = asset('img').'/'; @endphp  {{-- saari images public/img folder se --}}

@section('seo')
{{-- =====================================================
     SEO  (is page ka)  -  neeche ke tags ko apne hisaab se edit karein
     ===================================================== --}}

{{-- 1) BASIC SEO --}}



<title>About Dr. Lokesh Kumar Sharma | Spine Surgeon Jaipur</title>
<meta name="description" content="Meet Dr. Lokesh Kumar Sharma, senior spine surgeon in Jaipur with 5,000+ surgeries. Surgical and non-surgical spine care at Vaidik Institute, Mansarovar.">
<meta name="keywords" content="about dr lokesh kumar sharma, spine specialist jaipur, orthopaedic surgeon jaipur, vaidik institute mansarovar, spine surgeon jaipur">
<meta name="author" content="Dr. Lokesh Kumar Sharma">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<link rel="canonical" href="{{ url('/about') }}">
<link rel="alternate" hreflang="en-in" href="{{ url('/about') }}">
<link rel="alternate" hreflang="x-default" href="{{ url('/about') }}">

{{-- 2) LOCAL / GEO SEO (Jaipur) --}}
<meta name="geo.region" content="IN-RJ">
<meta name="geo.placename" content="Jaipur">
<meta name="geo.position" content="26.8528;75.7589">
<meta name="ICBM" content="26.8528, 75.7589">

{{-- 3) OPEN GRAPH (Facebook, WhatsApp, LinkedIn share preview) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="About Dr. Lokesh Kumar Sharma | Spine Surgeon Jaipur">
<meta property="og:description" content="Meet Dr. Lokesh Kumar Sharma, senior spine surgeon in Jaipur with 5,000+ surgeries. Surgical and non-surgical spine care at Vaidik Institute, Mansarovar.">
<meta property="og:url" content="{{ url('/about') }}">
<meta property="og:image" content="{{ $img }}doctor.jpg">
<meta property="og:image:alt" content="Dr. Lokesh Kumar Sharma - Spine Surgeon in Jaipur">

{{-- 4) TWITTER (X) CARD --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="About Dr. Lokesh Kumar Sharma | Spine Surgeon Jaipur">
<meta name="twitter:description" content="Meet Dr. Lokesh Kumar Sharma, senior spine surgeon in Jaipur with 5,000+ surgeries. Surgical and non-surgical spine care at Vaidik Institute, Mansarovar.">
<meta name="twitter:image" content="{{ $img }}doctor.jpg">
<meta name="twitter:image:alt" content="Dr. Lokesh Kumar Sharma - Spine Surgeon in Jaipur">

{{-- 5) SCHEMA / STRUCTURED DATA (JSON-LD) - Google rich results ke liye
     NOTE: Blade me "@@context" hi likhna hai (do @). Browser me ye "@context" ban jata hai. --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@graph": [
      {
        "@type": "AboutPage",
        "@id": "{{ url('/about') }}#webpage",
        "name": "About Dr. Lokesh Kumar Sharma",
        "description": "Meet Dr. Lokesh Kumar Sharma, senior spine surgeon in Jaipur with 5,000+ surgeries. Surgical and non-surgical spine care at Vaidik Institute, Mansarovar.",
        "url": "{{ url('/about') }}",
        "inLanguage": "en-IN",
        "about": { "@id": "{{ url('/') }}#physician" }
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
        "@type": "BreadcrumbList",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
          { "@type": "ListItem", "position": 2, "name": "About Us", "item": "{{ url('/about') }}" }
        ]
      }
  ]
}
</script>
@endsection


@section('content')
<section class="page-hero" style="--bg:url('{{ $img }}slider1.jpg')">
  <div class="container">
    <div class="crumb"><a href="{{ route('home') }}">Home</a> / About Us</div>
    <h1>About Us</h1>
  </div>
</section>
<section class="sec about">
  <div class="container">
    <div class="row align-items-center ">
      <div class="col-lg-5" data-aos="fade-right">
        <div class="about-img"><img src="{{ $img }}doctor.jpg" alt="Dr. Lokesh Kumar Sharma">
          <div class="badge-float"><b>Dr. Lokesh Kumar Sharma</b><small>Spine Surgeon, Jaipur</small></div>
        </div>
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <h2 class="mb-3">Spine Surgeon <span class="gold-text">Jaipur</span></h2>
        <p>The Bone &amp; Spine Department at Vaidik Institute of Medical Sciences and Research Centre, Mansarovar, Jaipur, established by us, is equipped with all the essential state-of-the-art medical facilities and advanced instruments required for the comprehensive diagnosis and treatment of bone and spinal disorders.</p>
        <p>The treatments offered at our institute have been widely appreciated for their effectiveness and patient outcomes, while remaining affordable and accessible.</p>
        <p>It is important to understand that not every patient suffering from back pain or leg pain requires surgery. In many cases, spinal problems can be successfully managed through non-surgical interventions, medications, and appropriate physiotherapy.</p>
        <p>At our institute, we provide both surgical and non-surgical treatment options for various spinal conditions. Every patient undergoes a thorough clinical assessment, and the treatment plan is carefully tailored according to the medical condition, clinical indications, and individual needs of the patient.</p>
        <p>We are committed to providing advanced spine care using the latest surgical techniques and modern technologies. Our expertise includes a wide range of spinal procedures, such as:</p>
        <ul class="tick ps-0 mt-3">
          <li><i class="bi bi-check-circle-fill"></i>Microscopic Spine Surgery</li>
          <li><i class="bi bi-check-circle-fill"></i>Minimally Invasive Spine Surgery</li>
          <li><i class="bi bi-check-circle-fill"></i>Endoscopic Spine Surgery</li>
          <li><i class="bi bi-check-circle-fill"></i>Complex Spine Surgery</li>
        </ul>
        <p class="mt-3">Our primary objective is to deliver comprehensive, evidence-based and affordable spine care with a patient-centred approach, ensuring the best possible treatment outcomes and an improved quality of life.</p>
        <p class="mb-0"><b>At Vaidik Institute, our philosophy is simple: <i>The right treatment for the right patient at the right time.</i></b></p>
      </div>
    </div>
  </div>
</section>
<section class="sec cream" id="meet-doctor">
  <div class="container">
    <div class="sec-title" data-aos="fade-up"><span class="eyebrow">Meet The Surgeon</span><h2>Dr. Lokesh Kumar <span class="gold-text">Sharma</span></h2><div class="bar"></div></div>
    <div class="row align-items-center g-4">
      <div class="col-lg-5 text-center" data-aos="fade-right">
        <div class="about-img"><img src="{{ $img }}doctor.jpg" alt="Dr. Lokesh Kumar Sharma - Senior Orthopaedic Surgeon and Spine Specialist"></div>
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <h3 class="mb-1">Dr. Lokesh Kumar Sharma</h3>
        <p class="mb-1"><b>MBBS, D.Ortho, DNB (Orthopaedics), MNAMS</b></p>
        <p class="mb-3"><i>Senior Orthopaedic Surgeon | Spine Specialist</i></p>
        <p>Dr. Lokesh Kumar Sharma is a Senior Orthopaedic Surgeon specializing in spine care and spine surgery. He has completed advanced fellowship training in Pune, Mumbai, Germany, Ahmedabad, and Hong Kong.</p>
        <p>With more than 5,000 surgeries performed, Dr. Sharma offers experienced, evidence-based, and personalized care for patients seeking diagnosis, treatment guidance, or a second opinion.</p>
        <div class="mt-4 p-4" style="border:1px solid var(--gold3,#c9a24b);border-radius:12px">
          <h5 class="mb-2">Book Your Consultation</h5>
          <p class="mb-2">Online and in-person consultations available.</p>
          <p class="mb-2"><i class="bi bi-telephone"></i> Call now: <a href="tel:+911412949967">0141-2949967</a> | <a href="tel:+918306005127">+91-8306005127</a></p>
          <p class="mb-0"><i class="bi bi-geo-alt"></i> <b>{{ $site['hospital'] }}</b>, 119/150, Vikramaditya Marg, Agarwal Farm, Mansarovar, Jaipur, Rajasthan 302020</p>
          <div class="mt-3 d-flex flex-wrap gap-2">
            <a href="{{ route('contact') }}" class="btn btn-gold"><i class="bi bi-geo-alt"></i> Location &amp; Map</a>
            <a href="#" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#callbackModal"><i class="bi bi-calendar2-check"></i> Book Appointment</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="sec dark">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4" data-aos="fade-up">
        <div class="feat"><i class="bi bi-shield-check"></i>
          <h4 class="mt-3">Surgical &amp; Non-Surgical</h4>
          <p class="mb-0">Thorough clinical assessment, with treatment tailored to each patient.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
        <div class="feat"><i class="bi bi-cpu"></i>
          <h4 class="mt-3">Latest Techniques</h4>
          <p class="mb-0">State-of-the-art facilities and advanced instruments.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="feat"><i class="bi bi-currency-rupee"></i>
          <h4 class="mt-3">Affordable Prices</h4>
          <p class="mb-0">Evidence-based care that is affordable and accessible.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
