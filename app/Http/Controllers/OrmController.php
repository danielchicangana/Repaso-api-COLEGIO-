<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class OrmController extends Controller
{
     public function consulta(){
        $course=Course::find(1);
         return $course->students;
    }
}
