<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmailExampleJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    public function index()
    {
        return view('examples.email');
    }

    public function send(Request $request)
    {
        $emails = $request->input('emails');
        $emails = preg_split("/\r\n/", $emails);
        $chunks = array_chunk($emails, 10);
        foreach ($chunks as $key => $chunk) {
            foreach ($chunk as $keyChide => $email) {
                dispatch(new SendEmailExampleJob($email))->delay($key * 10);
            }
        }
        return back()->with('success', 'Emails sent successfully');
    }
}
