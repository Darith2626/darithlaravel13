<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //1. Create Function Get Category
    public function getCategory()
    {
        return view('category.list_category');
    }
    //2. Create Function getidname
    public function getidname(int $id, string $name)
    {
        return view('category.list_category', compact('id', 'name'));
    }
}
