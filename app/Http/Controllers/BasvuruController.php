<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BasvuruController extends Controller
{
    public function index()
    {
        return view('basvuru');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'surname' => 'required',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'tc' => 'required|digits:11',
            'gender' => 'required',
            'birthdate' => 'required|date',
            'birthplace' => 'required',
            'address' => 'required',
            'education' => 'required',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'contact' => 'required|array|min:1',
            'linkedin' => 'nullable|url',
            'portfolio' => 'nullable|url',
            'experience_years' => 'required|numeric|min:1',
            'last_company' => 'required',
            'last_position' => 'required',
            'desired_position' => 'required',
            'preferred_city' => 'required',
            'military_status' => 'required',
            'salary_expectation' => 'required|numeric',
            'travel_availability' => 'required',
            'shift_availability' => 'required',
            'software_tools' => 'required',
            'languages' => 'required',
            'reference_name' => 'required',
            'reference_phone' => 'required|digits:10',
            'reference_position' => 'required',
            'career_goal' => 'required',
            'strengths' => 'required',
            'improvements' => 'required',
            'future_vision' => 'required',
            'teamwork' => 'required',
            'stress_management'=> 'required',
            'hobbies'=> 'required',
            'why_this_position' => 'required',
            'website' => 'nullable|url',
            'certificates' => 'required',
            'about' => 'required',
        ]);

        return back()->with('success', 'Başvurunuz bize ulaşmıştır. Vaktinizi ayırdığınız için teşekkür ederiz.');
    }
}
