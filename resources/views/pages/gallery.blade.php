@extends('layouts.app')
@php $img = asset('img').'/'; @endphp  {{-- saari images public/img folder se --}}

@section('seo')
{{-- =====================================================
     SEO  (is page ka)  -  neeche ke tags ko apne hisaab se edit karein
     ===================================================== --}}

{{-- 1) BASIC SEO --}}
<title>Gallery | Dr. Lokesh Kumar Sharma, Spine Surgeon Jaipur</title>
<meta name="description" content="See photos of Dr. Lokesh Kumar Sharma, advanced spine care, minimally invasive procedures and patient recovery at Vaidik Institute, Jaipur.">
<meta name="keywords" content="spine surgeon jaipur gallery, spine surgery photos, vaidik institute jaipur photos, dr lokesh kumar sharma photos">
<meta name="author" content="Dr. Lokesh Kumar Sharma">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<link rel="canonical" href="{{ url('/gallery') }}">
<link rel="alternate" hreflang="en-in" href="{{ url('/gallery') }}">
<link rel="alternate" hreflang="x-default" href="{{ url('/gallery') }}">

{{-- 2) LOCAL / GEO SEO (Jaipur) --}}
<meta name="geo.region" content="IN-RJ">
<meta name="geo.placename" content="Jaipur">
<meta name="geo.position" content="26.8528;75.7589">
<meta name="ICBM" content="26.8528, 75.7589">

{{-- 3) OPEN GRAPH (Facebook, WhatsApp, LinkedIn share preview) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="Gallery | Dr. Lokesh Kumar Sharma, Spine Surgeon Jaipur">
<meta property="og:description" content="See photos of Dr. Lokesh Kumar Sharma, advanced spine care, minimally invasive procedures and patient recovery at Vaidik Institute, Jaipur.">
<meta property="og:url" content="{{ url('/gallery') }}">
<meta property="og:image" content="{{ $img }}slider3.jpg">
<meta property="og:image:alt" content="Gallery - Dr. Lokesh Kumar Sharma, Spine Surgeon Jaipur">

{{-- 4) TWITTER (X) CARD --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Gallery | Dr. Lokesh Kumar Sharma, Spine Surgeon Jaipur">
<meta name="twitter:description" content="See photos of Dr. Lokesh Kumar Sharma, advanced spine care, minimally invasive procedures and patient recovery at Vaidik Institute, Jaipur.">
<meta name="twitter:image" content="{{ $img }}slider3.jpg">
<meta name="twitter:image:alt" content="Gallery - Dr. Lokesh Kumar Sharma, Spine Surgeon Jaipur">

{{-- 5) SCHEMA / STRUCTURED DATA (JSON-LD) - Google rich results ke liye
     NOTE: Blade me "@@context" hi likhna hai (do @). Browser me ye "@context" ban jata hai. --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@graph": [
      {
        "@type": "ImageGallery",
        "@id": "{{ url('/gallery') }}#webpage",
        "name": "Our Gallery",
        "description": "See photos of Dr. Lokesh Kumar Sharma, advanced spine care, minimally invasive procedures and patient recovery at Vaidik Institute, Jaipur.",
        "url": "{{ url('/gallery') }}",
        "inLanguage": "en-IN",
        "image": [
          { "@type": "ImageObject", "contentUrl": "{{ $img }}slider1.jpg", "name": "Spine Surgeon Jaipur", "caption": "Spine Surgeon Jaipur" },
          { "@type": "ImageObject", "contentUrl": "{{ $img }}doctor.jpg", "name": "Dr. Lokesh Kumar Sharma", "caption": "Dr. Lokesh Kumar Sharma" },
          { "@type": "ImageObject", "contentUrl": "{{ $img }}slider2.jpg", "name": "Advanced Spine Care", "caption": "Advanced Spine Care" },
          { "@type": "ImageObject", "contentUrl": "{{ $img }}slider3.jpg", "name": "Minimally Invasive Procedures", "caption": "Minimally Invasive Procedures" },
          { "@type": "ImageObject", "contentUrl": "{{ $img }}slider4.jpg", "name": "Recovery and Care", "caption": "Recovery and Care" }
        ]
      },
      {
        "@type": "BreadcrumbList",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
          { "@type": "ListItem", "position": 2, "name": "Gallery", "item": "{{ url('/gallery') }}" }
        ]
      }
  ]
}
</script>
@endsection


@section('content')
<section class="page-hero" style="--bg:url('{{ $img }}slider3.jpg')"><div class="container"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Gallery</div><h1>Our Gallery</h1></div></section>
<section class="sec cream"><div class="container">
  <div class="sec-title" data-aos="fade-up"><span class="eyebrow">Moments &amp; Care</span><h2>A Glimpse Of Our Work</h2><div class="bar"></div></div>
  <div class="gallery">
  @foreach(config('doctor.gallery') as $n => $g)
    <a href="{{ $img.$g[0] }}" class="g-item" data-src="{{ $img.$g[0] }}" data-title="{{ $g[1] }}" data-aos="fade-up" data-aos-delay="{{ ($n % 3) * 120 }}">
      <img src="{{ $img.$g[0] }}" alt="{{ $g[1] }}" loading="lazy">
      <div class="cap"><i class="bi bi-zoom-in"></i>{{ $g[1] }}</div>
    </a>
  @endforeach
  </div>
</div></section>
<section class="sec dark"><div class="container text-center" data-aos="zoom-in"><span class="eyebrow">Need a consultation?</span><h2 class="my-3">Book Your Appointment Today</h2><a href="{{ route('contact') }}" class="btn btn-gold">Contact Us</a></div></section>
@endsection
