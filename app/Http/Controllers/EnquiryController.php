<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\enquiry;

class EnquiryController extends Controller
{
    public function store(Request $req)
{
    enquiry::create([
        'name'    => $req->name,
        'phone'   => $req->phone,
        'address'   => $req->address,
        'university' => $req->university,
        'course' => $req->course  
    ]);
    return redirect("/enqthank");
}


public function enqshow(){
     $enqdata=enquiry::all();
     return view('enquery.show',compact('enqdata'));
    }


public function thank(){
     return view('enquery.thanks');
    }


}