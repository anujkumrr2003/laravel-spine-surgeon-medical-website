@extends('layouts.app')
@php $img = asset('img').'/'; @endphp  {{-- saari images public/img folder se --}}

@section('seo')
{{-- =====================================================
     SEO  (is page ka)  -  neeche ke tags ko apne hisaab se edit karein
     ===================================================== --}}

{{-- 1) BASIC SEO --}}
<title>Patient Reviews | Best Spine Surgeon in Jaipur</title>
<meta name="description" content="Read what patients say about Dr. Lokesh Kumar Sharma, spine surgeon in Jaipur, and their experience at Vaidik Institute of Medical Sciences.">
<meta name="keywords" content="dr lokesh kumar sharma reviews, spine surgeon jaipur reviews, patient testimonials, best spine surgeon jaipur reviews">
<meta name="author" content="Dr. Lokesh Kumar Sharma">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<link rel="canonical" href="{{ url('/reviews') }}">
<link rel="alternate" hreflang="en-in" href="{{ url('/reviews') }}">
<link rel="alternate" hreflang="x-default" href="{{ url('/reviews') }}">

{{-- 2) LOCAL / GEO SEO (Jaipur) --}}
<meta name="geo.region" content="IN-RJ">
<meta name="geo.placename" content="Jaipur">
<meta name="geo.position" content="26.8528;75.7589">
<meta name="ICBM" content="26.8528, 75.7589">

{{-- 3) OPEN GRAPH (Facebook, WhatsApp, LinkedIn share preview) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="Dr. Lokesh Kumar Sharma - Spine Surgeon Jaipur">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="Patient Reviews | Best Spine Surgeon in Jaipur">
<meta property="og:description" content="Read what patients say about Dr. Lokesh Kumar Sharma, spine surgeon in Jaipur, and their experience at Vaidik Institute of Medical Sciences.">
<meta property="og:url" content="{{ url('/reviews') }}">
<meta property="og:image" content="{{ $img }}slider4.jpg">
<meta property="og:image:alt" content="Patient reviews for Dr. Lokesh Kumar Sharma, Spine Surgeon Jaipur">

{{-- 4) TWITTER (X) CARD --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Patient Reviews | Best Spine Surgeon in Jaipur">
<meta name="twitter:description" content="Read what patients say about Dr. Lokesh Kumar Sharma, spine surgeon in Jaipur, and their experience at Vaidik Institute of Medical Sciences.">
<meta name="twitter:image" content="{{ $img }}slider4.jpg">
<meta name="twitter:image:alt" content="Patient reviews for Dr. Lokesh Kumar Sharma, Spine Surgeon Jaipur">

{{-- 5) SCHEMA / STRUCTURED DATA (JSON-LD) - Google rich results ke liye
     NOTE: Blade me "@@context" hi likhna hai (do @). Browser me ye "@context" ban jata hai. --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@graph": [
      {
        "@type": "WebPage",
        "@id": "{{ url('/reviews') }}#webpage",
        "name": "Patient Reviews",
        "description": "Read what patients say about Dr. Lokesh Kumar Sharma, spine surgeon in Jaipur, and their experience at Vaidik Institute of Medical Sciences.",
        "url": "{{ url('/reviews') }}",
        "inLanguage": "en-IN",
        "review": [
          {
            "@type": "Review",
            "author": { "@type": "Person", "name": "Sakshi Singh" },
            "reviewBody": "Dr. Lokesh Kumar Sharma is a Good Surgeon. I am very confident in his abilities. I feel he listens to my concerns, and solve my Problem. I highly recommend him.",
            "itemReviewed": { "@type": "Physician", "name": "Dr. Lokesh Kumar Sharma" }
          },
          {
            "@type": "Review",
            "author": { "@type": "Person", "name": "Anubhav Jain" },
            "reviewBody": "I never could have expected such quality of service and medical expertise as which was found at Vedic Ortho Speciality Center, Jaipur. You cannot find this level of comfort anywhere else in the world.",
            "itemReviewed": { "@type": "Physician", "name": "Dr. Lokesh Kumar Sharma" }
          },
          {
            "@type": "Review",
            "author": { "@type": "Person", "name": "Mohd. Rashid" },
            "reviewBody": "I had an excellent experience here at Vedic Ortho Speciality Center. Everyone has been extremely caring and kind to me and my family. I would highly recommend Dr. Lokesh Kumar Sharma. In fact, I already have.",
            "itemReviewed": { "@type": "Physician", "name": "Dr. Lokesh Kumar Sharma" }
          },
          {
            "@type": "Review",
            "author": { "@type": "Person", "name": "Rohan Kapoor" },
            "reviewBody": "Your team has been great! Very encouraging and willing to answer questions - from simplistic to the more complicated. Thank you very much for care and comfort provided by you.",
            "itemReviewed": { "@type": "Physician", "name": "Dr. Lokesh Kumar Sharma" }
          }
        ]
      },
      {
        "@type": "BreadcrumbList",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
          { "@type": "ListItem", "position": 2, "name": "Reviews", "item": "{{ url('/reviews') }}" }
        ]
      }
  ]
}
</script>
@endsection


@section('content')
<section class="page-hero" style="--bg:url('{{ $img }}slider4.jpg')"><div class="container"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Reviews</div><h1>Patient Reviews</h1></div></section>
<section class="sec"><div class="container">@include('partials.reviews')</div></section>
<section class="sec dark"><div class="container text-center" data-aos="zoom-in"><h2>Book Your Consultation</h2><p class="my-3">9:00 am - 2:00 pm &amp; 5:00 pm - 8:00 pm &middot; Sunday by prior appointment</p><a href="{{ route('contact') }}" class="btn btn-gold">Contact Us</a></div></section>
@endsection
