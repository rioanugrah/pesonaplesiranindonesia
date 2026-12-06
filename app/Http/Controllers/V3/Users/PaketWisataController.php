<?php

namespace App\Http\Controllers\V3\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaketWisataController extends Controller
{
    public function index()
    {
        return view('backend.v3.users.paketWisata.index');
    }
}
