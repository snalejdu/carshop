<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Customer;
use App\Mail\AnnouncementMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AnnouncementController extends Controller
{
    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Save to database
        $announcement = Announcement::create([
            'title' => $data['title'],
            'message' => $data['message'],
            'date_sent' => now(),
        ]);

        // Get gmail customers
        $customers = Customer::where('email', 'like', '%@gmail.com')->get();

        // Send announcement email
        foreach ($customers as $customer) {
            Mail::to($customer->email)
                ->send(new AnnouncementMail($announcement));
        }

        return back()->with('success', 'Announcement sent and saved successfully!');
    }
}
