@component('mail::message')
# Booking Confirmation

Dear {{ $booking->name }},

Thank you for choosing Sydney Signature Limos! Your booking has been successfully received, and we’re delighted to provide you with a luxurious and seamless travel experience.

- 📌 **Booking ID:** {{ $booking->id }}
- 👤 **Name:** {{ $booking->name }}
- 📧 **Email:** {{ $booking->email }}
- 📱 **Phone:** {{ $booking->phone }}
- 👥 **Number of Passengers:** {{ $booking->nop }}
@if(!empty($booking->flight))
- 🧳 **Flight NO:** {{ $booking->flight }}
@endif
- 📍 **Starting Location:** {{ $booking->starting_location }}
- 🏁 **Destination:** {{ $booking->destination }}

- 🗓️ **Date:** {{ \Carbon\Carbon::parse($booking->date)->format('F j, Y') }}

- ⏰ **Time:** {{ $booking->time }}
- 🚗 **Trip Type:** {{ ucfirst($booking->trip_type) }}

@if($booking->trip_type === 'roundTrip')
- 🔄 **Return Date:** {{ \Carbon\Carbon::parse($booking->return_date)->format('F j, Y') }}
- ⏰ **Return Time:** {{ $booking->return_time }}
@endif

@if($booking->trip_type === 'waitAndReturn')
- ⏳ **Estimated Waiting Time:** {{ $booking->estimated_waiting_time }} minutes
@endif

- 📝 **Comments:** {{ $booking->comments }}

<br>
<hr>

Our professional chauffeur will arrive promptly at the scheduled time, ensuring a smooth and enjoyable journey. You will receive a reminder and driver details closer to your booking date for added convenience.<br>
If you need to modify your booking or have any specific requests, please don't hesitate to reach out to us.<br>
Contact Us<br>
<hr>

- 📞 **Phone:** (+61) 0422 112 307<br>
- 📧 **Email:** booking@sydneysignaturelimos.com<br>
- 🌐 **Website:** [sydneysignaturelimos.com](https://www.sydneysignaturelimos.com)<br>
<hr>

Thank you again for choosing Sydney Signature Limos. We look forward to serving you with the finest luxury car service in Sydney.<br>
{{ config('app.name') }}
@endcomponent
