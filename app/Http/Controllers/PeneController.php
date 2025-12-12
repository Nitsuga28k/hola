<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pene;

class PeneController extends Controller
{
    public function index()
    {
        return view('pene.index');
    }
}
