<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Suppport\Facades\Maill;
use App\Mail\contectmail;

class email extends Controller
{
    public function send(Request $req){
        $contact_data =[];
        $contact_data ['name'] = $req->input('name');
         $contact_data ['email'] = $req->input('email');
          $contact_data ['message'] = $req->input('message');

          Mail::to('ddugkystudent26@gmail.com')->send(new contectmail($contact_data));
    }
}
