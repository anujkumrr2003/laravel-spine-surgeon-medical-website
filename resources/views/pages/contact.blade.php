@extends('layouts.app')
@php $img = asset('img').'/'; @endphp  {{-- saari images public/img folder se --}}

@section('seo')
{{-- =====================================================
     SEO  (is page ka)  -  neeche ke tags ko apne hisaab se edit karein
     ===================================================== --}}

{{-- 1) BASIC SEO --}}
<title>Contact Dr. Lokesh Kumar Sharma | Book Appointment Jaipur</title>
<meta name="description" content="Book an appointment with Dr. Lokesh Kumar Sharma, spine surgeon in Jaipur. Call 0141-2949967 or +91 8306005127. Clinic at Mansarovar. Online consultation available.">
<meta name="keywords" content="contact spine surgeon jaipur, book appointment spine surgeon jaipur, dr lokesh kumar sharma phone number, vaidik institute mansarovar address, online consultation spine">
<meta name="author" content="Dr. Lokesh Kumar Sharma">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<link rel="canonical" href="{{ url('/contact') }}">
<link rel="alternate" hreflang="en-in" href="{{ url('/contact') }}">
<link rel="alternate" hreflang="x-default" href="{{ url('/contact') }}">

{{-- 2) LOCAL / GEO SEO (Jaipur) --}}
<meta name="geo.region" content="IN-RJ">
<meta name="geo.placename" content="Jaipur">
<meta name="geo.position" content="26.8528;75.7589">
<meta name="ICBM" content="26.8528, 75.7589">

{{-- 3) OPEN GRAPH (Facebook, WhatsApp, LinkedIn share preview) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="Contact Dr. Lokesh Kumar Sharma | Book Appointment Jaipur">
<meta property="og:description" content="Book an appointment with Dr. Lokesh Kumar Sharma, spine surgeon in Jaipur. Call 0141-2949967 or +91 8306005127. Clinic at Mansarovar. Online consultation available.">
<meta property="og:url" content="{{ url('/contact') }}">
<meta property="og:image" content="{{ $img }}slider2.jpg">
<meta property="og:image:alt" content="Contact Dr. Lokesh Kumar Sharma, Spine Surgeon in Jaipur">

{{-- 4) TWITTER (X) CARD --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Contact Dr. Lokesh Kumar Sharma | Book Appointment Jaipur">
<meta name="twitter:description" content="Book an appointment with Dr. Lokesh Kumar Sharma, spine surgeon in Jaipur. Call 0141-2949967 or +91 8306005127. Clinic at Mansarovar. Online consultation available.">
<meta name="twitter:image" content="{{ $img }}slider2.jpg">
<meta name="twitter:image:alt" content="Contact Dr. Lokesh Kumar Sharma, Spine Surgeon in Jaipur">

{{-- 5) SCHEMA / STRUCTURED DATA (JSON-LD) - Google rich results ke liye
     NOTE: Blade me "@@context" hi likhna hai (do @). Browser me ye "@context" ban jata hai. --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@graph": [
      {
        "@type": "ContactPage",
        "@id": "{{ url('/contact') }}#webpage",
        "name": "Contact Dr. Lokesh Kumar Sharma",
        "description": "Book an appointment with Dr. Lokesh Kumar Sharma, spine surgeon in Jaipur. Call 0141-2949967 or +91 8306005127. Clinic at Mansarovar. Online consultation available.",
        "url": "{{ url('/contact') }}",
        "inLanguage": "en-IN",
        "about": { "@id": "{{ url('/') }}#hospital" }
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
        "contactPoint": [
          { "@type": "ContactPoint", "contactType": "appointments", "telephone": "+91-7737990686", "areaServed": "IN", "availableLanguage": ["English", "Hindi"] },
          { "@type": "ContactPoint", "contactType": "customer service", "telephone": "+91-8306005127", "areaServed": "IN", "availableLanguage": ["English", "Hindi"] }
        ],
        "hasMap": "https://www.google.com/maps/search/?api=1&query=Vaidik+Institute+Of+Medical+Sciences+And+Research+Centre+Mansarovar+Jaipur",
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
        "@type": "BreadcrumbList",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
          { "@type": "ListItem", "position": 2, "name": "Contact Us", "item": "{{ url('/contact') }}" }
        ]
      }
  ]
}
</script>
@endsection


@section('content')
@php
  $phoneList = array_map('trim', explode(',', $site['phones']));
  $slots = [];
  foreach (['timing' => 'bi-hospital', 'timing_online' => 'bi-laptop', 'timing_sunday' => 'bi-calendar-check'] as $k => $ic) {
      $p = explode(':', $site[$k], 2);
      $slots[] = [$ic, trim($p[0]), trim($p[1] ?? '')];
  }
@endphp
<section class="page-hero" style="--bg:url('{{ $img }}slider2.jpg')"><div class="container"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Contact Us</div><h1>Contact Us</h1></div></section>
<section class="sec cream"><div class="container">
  <div class="sec-title" data-aos="fade-up"><span class="eyebrow">Get In Touch</span><h2>We're Here To Help</h2><div class="bar"></div></div>
  <div class="row g-4 mb-4">
    <div class="col-md-6" data-aos="fade-up"><div class="info-card">
      <div class="i"><i class="bi bi-telephone"></i></div>
      <div class="w-100"><h5>Call Us</h5>
        @foreach($phoneList as $ph)
          <p class="mb-1"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $ph) }}" class="text-decoration-none" style="color:inherit"><i class="bi bi-dot"></i>{{ $ph }}</a></p>
        @endforeach
      </div></div></div>
    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100"><div class="info-card">
      <div class="i"><i class="bi bi-envelope"></i></div>
      <div class="w-100"><h5>Email</h5>
        <p class="mb-1" style="word-break:break-all"><a href="mailto:{{ $site['email'] }}" class="text-decoration-none" style="color:inherit"><i class="bi bi-dot"></i>{{ $site['email'] }}</a> <small>(primary)</small></p>
        <p class="mb-1" style="word-break:break-all"><a href="mailto:{{ $site['email_services'] }}" class="text-decoration-none" style="color:inherit"><i class="bi bi-dot"></i>{{ $site['email_services'] }}</a> <small>(for any services)</small></p>
      </div></div></div>
  </div>
  <div class="row g-4 mb-5">
    <div class="col-lg-7" data-aos="fade-up"><div class="info-card">
      <div class="i"><i class="bi bi-clock"></i></div>
      <div class="w-100"><h5 class="mb-3">Timing</h5>
        <div class="row g-3">
          @foreach($slots as $sl)
          <div class="col-sm-4"><div class="h-100 p-3" style="background:rgba(212,175,55,.08);border-radius:14px">
            <div class="mb-1"><i class="bi {{ $sl[0] }}"></i> <b>{{ $sl[1] }}</b></div>
            <div style="font-size:.9rem">{{ $sl[2] }}</div>
          </div></div>
          @endforeach
        </div>
      </div></div></div>
    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100"><div class="info-card">
      <div class="i"><i class="bi bi-geo-alt"></i></div>
      <div><h5>Address</h5><p><b>{{ $site['hospital'] }}</b><br>{{ $site['address'] }}</p></div></div></div>
  </div>
  <div class="row g-4 align-items-stretch">
    <div class="col-lg-5" data-aos="fade-right">@include('partials.enquiry', ['formClass' => 'light'])</div>
    <div class="col-lg-7" data-aos="fade-left"><div class="map h-100"><iframe src="{{ $site['map'] }}" loading="lazy" allowfullscreen></iframe></div></div>
  </div>
  <div class="text-center mt-5" data-aos="fade-up"><p class="contact-note mb-3">Prefer to talk right away? Clinic hours: 9:00 am – 2:00 pm &amp; 5:00 pm – 8:00 pm. Sunday by prior appointment only.</p>
    <a href="tel:{{ $site['tel'] }}" class="btn btn-gold me-2 mb-2"><i class="bi bi-telephone"></i> Call Now</a>
    <a href="https://api.whatsapp.com/send?phone={{ $site['tel'] }}" target="_blank" class="btn btn-gold mb-2"><i class="bi bi-whatsapp"></i> WhatsApp</a></div>
</div></section>
@endsection
