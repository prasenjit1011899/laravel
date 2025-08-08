<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InspectionModule;
use Illuminate\Http\Request;

class Mparidarshan extends Controller
{
    public function index()
    {
        $data = [];
        $data['title'] = 'Mparidarshan Home';
        $data['description'] = 'Welcome to the Mparidarshan application';
        
        $data['modules'] = InspectionModule::with('options')->get();



        return view('paridarshan.section01', $data);
    }
}
