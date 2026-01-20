<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewcarproductEmail;
use Illuminate\Http\Request;

class CarEmailController extends Controller
{
   public function store(Request $request)
{
    $car = Car::create($request->all());

    $emails = Customer::where('email', 'like', '%@gmail.com')
        ->pluck('email');

    Mail::to($emails)->send(new NewcarproductEmail($car));

    return redirect()->route('cars.index')
        ->with('success', 'Car added and emails sent!');
}
}
