@extends('layouts.app')
@php $img = asset('img').'/'; @endphp  {{-- saari images public/img folder se --}}

@section('seo')
{{-- =====================================================
     SEO  (is page ka)  -  neeche ke tags ko apne hisaab se edit karein
     ===================================================== --}}

{{-- 1) BASIC SEO --}}
<title>Spine Surgery Services in Jaipur | Dr. Lokesh Kumar Sharma</title>
<meta name="description" content="Endoscopic, microscopic, disc replacement, spine fusion, deformity correction, tumor, trauma and pediatric spine surgery in Jaipur by Dr. Lokesh Kumar Sharma.">
<meta name="keywords" content="spine surgery services jaipur, endoscopic spine surgery jaipur, disc replacement jaipur, spine fusion surgery, cervical spine surgery, scoliosis surgery jaipur, vertebroplasty kyphoplasty">
<meta name="author" content="Dr. Lokesh Kumar Sharma">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<link rel="canonical" href="{{ url('/services') }}">
<link rel="alternate" hreflang="en-in" href="{{ url('/services') }}">
<link rel="alternate" hreflang="x-default" href="{{ url('/services') }}">

{{-- 2) LOCAL / GEO SEO (Jaipur) --}}
<meta name="geo.region" content="IN-RJ">
<meta name="geo.placename" content="Jaipur">
<meta name="geo.position" content="26.8528;75.7589">
<meta name="ICBM" content="26.8528, 75.7589">

{{-- 3) OPEN GRAPH (Facebook, WhatsApp, LinkedIn share preview) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="Spine Surgery Services in Jaipur | Dr. Lokesh Kumar Sharma">
<meta property="og:description" content="Endoscopic, microscopic, disc replacement, spine fusion, deformity correction, tumor, trauma and pediatric spine surgery in Jaipur by Dr. Lokesh Kumar Sharma.">
<meta property="og:url" content="{{ url('/services') }}">
<meta property="og:image" content="{{ $img }}slider3.jpg">
<meta property="og:image:alt" content="Spine surgery services in Jaipur">

{{-- 4) TWITTER (X) CARD --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Spine Surgery Services in Jaipur | Dr. Lokesh Kumar Sharma">
<meta name="twitter:description" content="Endoscopic, microscopic, disc replacement, spine fusion, deformity correction, tumor, trauma and pediatric spine surgery in Jaipur by Dr. Lokesh Kumar Sharma.">
<meta name="twitter:image" content="{{ $img }}slider3.jpg">
<meta name="twitter:image:alt" content="Spine surgery services in Jaipur">

{{-- 5) SCHEMA / STRUCTURED DATA (JSON-LD) - Google rich results ke liye
     NOTE: Blade me "@@context" hi likhna hai (do @). Browser me ye "@context" ban jata hai. --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@graph": [
      {
        "@type": "CollectionPage",
        "@id": "{{ url('/services') }}#webpage",
        "name": "Our Spine Surgery Services",
        "description": "Endoscopic, microscopic, disc replacement, spine fusion, deformity correction, tumor, trauma and pediatric spine surgery in Jaipur by Dr. Lokesh Kumar Sharma.",
        "url": "{{ url('/services') }}",
        "inLanguage": "en-IN",
        "about": { "@id": "{{ url('/') }}#physician" }
      },
      {
        "@type": "ItemList",
        "name": "Spine Surgery Services",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "item": { "@type": "MedicalProcedure", "name": "Open Spine Surgery" } },
          { "@type": "ListItem", "position": 2, "item": { "@type": "MedicalProcedure", "name": "Deformity Correction Surgery" } },
          { "@type": "ListItem", "position": 3, "item": { "@type": "MedicalProcedure", "name": "Spinal Tumor Surgery" } },
          { "@type": "ListItem", "position": 4, "item": { "@type": "MedicalProcedure", "name": "Vertebroplasty and Kyphoplasty" } },
          { "@type": "ListItem", "position": 5, "item": { "@type": "MedicalProcedure", "name": "Tubercular Spine Surgery" } },
          { "@type": "ListItem", "position": 6, "item": { "@type": "MedicalProcedure", "name": "Endoscopic Spine Surgery" } },
          { "@type": "ListItem", "position": 7, "item": { "@type": "MedicalProcedure", "name": "Microscopic Spine Surgery" } },
          { "@type": "ListItem", "position": 8, "item": { "@type": "MedicalProcedure", "name": "Disc Replacement Surgery" } },
          { "@type": "ListItem", "position": 9, "item": { "@type": "MedicalProcedure", "name": "Spine Fusion Surgery" } },
          { "@type": "ListItem", "position": 10, "item": { "@type": "MedicalProcedure", "name": "Pediatric Spine Surgery" } },
          { "@type": "ListItem", "position": 11, "item": { "@type": "MedicalProcedure", "name": "Cervical Spine Surgery" } },
          { "@type": "ListItem", "position": 12, "item": { "@type": "MedicalProcedure", "name": "Spine Trauma" } }
        ]
      },
      {
        "@type": "BreadcrumbList",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
          { "@type": "ListItem", "position": 2, "name": "Services", "item": "{{ url('/services') }}" }
        ]
      }
  ]
}
</script>
@endsection


@section('content')
<section class="page-hero" style="--bg:url('{{ $img }}slider3.jpg')"><div class="container"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Services</div><h1>Our Services</h1></div></section>
<section class="sec cream"><div class="container">@include('partials.services-grid')</div></section>
@endsection
