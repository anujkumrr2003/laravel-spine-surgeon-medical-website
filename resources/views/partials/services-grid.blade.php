<div class="row g-4">
@foreach(config('doctor.services') as $i => $s)
  <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="zoom-in-up" data-aos-delay="{{ ($i % 4) * 100 }}">
    <div class="svc"><div class="ic"><img src="{{ $img.$s[1] }}" alt="{{ $s[0] }}"></div>
      <h4>{{ $s[0] }}</h4><p>{{ $s[2] }}</p>
      <a href="{{ route('contact') }}" class="more">Consult Now <i class="bi bi-arrow-right"></i></a></div>
  </div>
@endforeach
</div>
