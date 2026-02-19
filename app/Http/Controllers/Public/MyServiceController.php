<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyServiceController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }

        $userOrders = auth()->user()->orders;
        return view('my-services', compact('userOrders'));
    }
}
