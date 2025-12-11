@component('mail::message')
# New Booking Notification

A new booking has been made with the following details:

- **Booking ID:** {{ $booking->id }}
- **Customer Name:** {{ $booking->name }}
- **Email:** {{ $booking->email }}
- **Phone:** {{ $booking->phone }}
- **Number of Passengers:** {{ $booking->nop }}
@if(!empty($booking->flight))
 - **Flight No:** {{ $booking->flight }}
@endif

- **Starting Location:** {{ $booking->starting_location }}
- **Destination:** {{ $booking->destination }}
- **Date:** {{ \Carbon\Carbon::parse($booking->date)->format('F j, Y') }}

- **Time:** {{ $booking->time }}
- **Trip Type:** {{ ucfirst($booking->trip_type) }}

@if($booking->trip_type === 'roundTrip')
- **Return Date:** {{ \Carbon\Carbon::parse($booking->return_date)->format('F j, Y') }}
- **Return Time:** {{ $booking->return_time }}
@endif

@if($booking->trip_type === 'waitAndReturn')
- **Estimated Waiting Time:** {{ $booking->estimated_waiting_time }} minutes
@endif
- **Comments:** {{ $booking->comments }}

<hr>

Please review and prepare for the booking as required.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
