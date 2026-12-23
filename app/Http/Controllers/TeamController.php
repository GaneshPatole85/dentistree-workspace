<?php

namespace App\Http\Controllers;

use App\Models\Appointment;

class TeamController extends Controller
{
    public function index()
    {
        $happyPatientsCount = Appointment::visitedPatientCount();

        return view('ourteam', compact('happyPatientsCount'));
    }
}
