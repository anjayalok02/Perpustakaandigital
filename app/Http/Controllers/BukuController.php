<?php

namespace App\Http\Controllers;

use App\Models\buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index() {
        return view('buku.buku',[
            "buku"  =>   buku::all()
        ]);
    }
}
