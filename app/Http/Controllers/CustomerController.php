<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    //1. create function contact() return Text
    public function contact()
    {
        return "Add Customer Service";
        //return view('contact');
    }
    //2. Create function about() return View
    public function about()
    {
        
        return view('contact');
    }
    //3. create function store => add_customer
    public function store(){
        return view('customer.add_customer');
    }
    //4. create function show => list_customer
    public function show(){
        return view('customer.list_customer');
    }
         
}
