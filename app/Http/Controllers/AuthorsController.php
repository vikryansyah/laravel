<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Authors;

class AuthorsController extends Controller
{
    //
    public function index()
    {
        //get all authors from Model
        $authors = Authors::latest()->get();

        //passing authors to view
        return view('authors', compact('authors'));
    }
}
