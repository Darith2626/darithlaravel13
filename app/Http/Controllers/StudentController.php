<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //1.
    public function displaystudent()
    {
        return view('student.liststudent');
    }
    //2.
    public function getstudentbyid(int $id)
    {
        return view('student.liststudent')->with($id, 'studentid');
    }
}
