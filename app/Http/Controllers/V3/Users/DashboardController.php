<?php

namespace App\Http\Controllers\V3\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\FrontendTripsResource;

use App\Models\Trip;

class DashboardController extends Controller
{
    function __construct(
        Trip $trips
    )
    {
        $this->trip = $trips;
    }

    public function index()
    {
        $data['trips'] = $this->trip->where('status','Active')->orderBy('created_at','desc')->paginate(8);
        
        return view('backend.v3.users.dashboard',$data);
    }
}
