<?php

namespace App\Http\Controllers;

use App\Mail\SendMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function homepage()
    {
        return view('welcome');
    }
    public function send(Request $request)
    {
        $request->validate([
            'username' => ['string', 'min:3'],
            'email' => ['email', 'required'],
        ]);
        // dd($request->username); //metodo all
        //Mapping dei dati
        $data = [
            'username' =>  strtolower($request->input('username', 'Tizio Caio')),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ];

        Mail::to('admin@email.com')->send(new SendMail($data));

        return redirect()
            ->route('homepage')
            ->with('success', 'Email inviata!');
    }
}
