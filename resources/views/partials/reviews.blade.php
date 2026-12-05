<div class="swiper rev-swiper"><div class="swiper-wrapper">
@foreach(config('doctor.reviews') as $r)
  <div class="swiper-slide"><div class="rev text-center"><i class="bi bi-quote q"></i>
    <img src="{{ $img.$r[1] }}" alt="{{ $r[0] }}" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($r[0]) }}&amp;background=0d5aa7&amp;color=ffffff'">
    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
    <p class="mt-3">“{{ $r[2] }}”</p><h5>{{ $r[0] }}</h5><small>Patient</small></div></div>
@endforeach
</div><div class="swiper-pagination"></div></div>
