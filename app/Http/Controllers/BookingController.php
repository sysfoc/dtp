<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\Booking;
use App\Mail\BookingConfirmationMail;
use App\Mail\BookingNotificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        Log::info('BookingController store method called', $request->all());

        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'nop' => 'required|integer|min:1',
            'flight' => 'nullable|string|max:255',
            'starting' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
             'comments' => '',
            'trip_type' => 'required|in:oneWay,roundTrip,waitAndReturn',
            'return_date' => 'nullable|date|required_if:trip_type,round_trip',
            'return_time' => 'nullable|required_if:trip_type,round_trip',
            'ewt' => 'nullable|required_if:trip_type,wait_and_return',
        ]);
      
      $validator->after(function ($validator) use ($request) {
        if (str_contains(strtolower($request->starting), 'airport') && empty($request->flight)) {
            $validator->errors()->add('flight', 'The flight number is required.');
        }
    });

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()->toArray()
            ], 422);
        }

        // Save booking data and store it in $booking
        $booking = Booking::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'nop' => $request->nop,
            'flight' => $request->flight,
            'starting_location' => $request->starting,
            'destination' => $request->destination,
            'date' => $request->date,
            'time' => $request->time,
            'trip_type' => $request->trip_type,
            'return_date' => $request->return_date,
            'return_time' => $request->return_time,
            'estimated_waiting_time' => $request->ewt,
            'comments' => $request->comments,
        ]);

        
      
        
      
      
      
      
     
Mail::to($request->email)->send(new BookingConfirmationMail($booking));


$adminEmails = ['sysfoc@gmail.com', 'sydneysignaturelimos@gmail.com', 'booking@sydneysignaturelimos.com'];
Mail::to($adminEmails)->send(new BookingNotificationMail($booking));


        return response()->json([
            'success' => 'Your request has been successfully submitted. You will receive a confirmation call soon.'
        ]);
    }
}
