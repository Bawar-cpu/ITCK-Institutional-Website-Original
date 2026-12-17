<?php

namespace App\Http\Controllers\labs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lab;
class LabController extends Controller
{
   public function index(){


     return view('frontend.labs.index');

   }
   public function show($id){
    $lab=Lab::with(['department', 'headTeacher'])->findOrFail($id);
     return view('frontend.labs.show',compact('lab'));

   }
}
