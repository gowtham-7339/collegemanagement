<?php
 
namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\employee;

use Illuminate\Support\Facades\Mail;

use App\Mail\contectmail;

class EmployeeController extends Controller
{
    public function index(){
        return view("index");
    }

 public function store(Request $req)
{
    $img = time().".".$req->img->extension();

    $req->img->move(public_path('images'), $img);

    employee::create([
        'name'    => $req->name,
        'email'   => $req->email,
        'phone'   => $req->phone,
        'date'    => $req->date,
        'address' => $req->address,
        'img'     => $img   
    ]);

    return redirect("/employeeshow");
}

    public function show(){
     $data=employee::all();
     return view('admin.show',compact('data'));
    }

    public function delete($id){
     $delete=employee::find($id);
     $delete->delete();
     return redirect("/employeeshow");
    }
}