<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contatc');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'name'=>'required',
            'company'=>'required',
            'address'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'subject'=>'required',
            'message'=>'required'
        ]);

        $contact = Contact::create([
            'name'=>$request->name,
            'company'=>$request->company,
            'address'=>$request->address,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'subject'=>$request->subject,
            'message'=>$request->message
        ]);

        return view('contatc');
    }
}
