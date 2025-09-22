@include('layouts.header')
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Form</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
  body { font-family: 'Segoe UI', sans-serif; background: #112240; color: white; margin-top:20px;}
  .service-card { background: #112240; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px white; width: 250px; text-align:center; }
  .service-card h3 { color: #FFB600; margin-bottom:10px; }
  .book-btn { background:#FFB600; border:none; padding:8px 16px; cursor:pointer; border-radius:6px; font-weight:bold; color:black; }
  .message { margin-top:10px; font-weight:bold; }
</style>
</head>
<body>

<h2 style="color:#FFB600;text-align:center;margin-bottom:20px;">Available Services</h2>

<div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;">
@foreach($services as $service)
  <div class="service-card" id="service-{{ $service->id }}">
    <h3>{{ $service->name }}</h3>
    <p>{{ $service->description }}</p>
    <p><strong>Price:</strong> {{ $service->price }} RWF</p>
    <button class="book-btn" onclick="addToSession({{ $service->id }})">Book Now</button>
    <div class="message" id="msg-{{ $service->id }}"></div>
  </div>
@endforeach
</div>

<div style="text-align:center;margin-top:20px;">
  <a href="{{ route('bookings.confirm') }}" style="color:#FFB600;font-weight:bold;">Go to My Bookings</a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
function addToSession(serviceId) {
    $.ajax({
        url: '/bookings/add-session/' + serviceId,
        type: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(response) {
            $('#msg-' + serviceId).text(response.message);
        },
        error: function(xhr) {
            let msg = 'Error adding service';
            if(xhr.responseJSON && xhr.responseJSON.message){
                msg = xhr.responseJSON.message;
            }
            $('#msg-' + serviceId).text(msg);
        }
    });
}
</script>

</body>
</html>
