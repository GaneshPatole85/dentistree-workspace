<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $happyPatientsCount = Appointment::visitedPatientCount();

        return view('home', compact('happyPatientsCount'));
    }

    public function appointment()
    {
        return view('appointment');
    }

    public function gallery()
    {
        $happyPatientsCount = Appointment::visitedPatientCount();

        return view('gallery', compact('happyPatientsCount'));
    }
}
