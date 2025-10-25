<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormomModel;

class FormomController extends Controller
{
    public function index()
    {
        $count = FormomModel::count();

        $thaiDigits = ['0'=>'๐','1'=>'๑','2'=>'๒','3'=>'๓','4'=>'๔','5'=>'๕','6'=>'๖','7'=>'๗','8'=>'๘','9'=>'๙', ','=>','];
        $thai_count = strtr(number_format($count), $thaiDigits);

        return view('index', compact('thai_count'));
    }

    public function store(Request $request)
    {
        FormomModel::create([
            'First_Name' => $request->input('firstname'),
            'Last_Name' => $request->input('lastname'),
            'Created_At' => now(), 
        ]);
        return redirect('/');
    }
}