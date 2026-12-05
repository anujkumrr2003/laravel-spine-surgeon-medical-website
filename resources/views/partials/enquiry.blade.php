<form class="ajax-form lux-form {{ $formClass ?? '' }}" action="{{ route('enquiry.store') }}" method="post">
  @csrf
  <h3 class="mb-4">Enquiry Now</h3>
  <input class="form-control" name="name" placeholder="Name" value="{{ old('name') }}" required>
  <input class="form-control" type="email" name="email" placeholder="Email" value="{{ old('email') }}">
  <input class="form-control" name="phone" placeholder="Mobile No." value="{{ old('phone') }}" required>
  <textarea class="form-control" name="message" rows="4" placeholder="Message">{{ old('message') }}</textarea>
  <button class="btn btn-gold w-100"><i class="bi bi-send"></i> Send Enquiry</button>
  <div class="form-msg">@if(session('enquiry_success')){{ session('enquiry_success') }}@elseif($errors->any()){{ $errors->first() }}@endif</div>
</form>
