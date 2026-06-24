<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        $students = Student::orderby('lastname', 'asc')->limit(10)->get();

        // $students = Student::where('status', true)
        //             ->where('course', 'BSIT')
        //             ->whereBetween('id',[1,10])
        //             ->orderby('lastname', 'asc')
        //             ->get();

        // $students = Student::where('lastname', 'like' , '%a%')
        //             ->orderBy('lastname', 'asc')
        //             ->paginate(3);
        
        return view('students.index', compact('students'));
    }

    public function show($id){
        $students = Student::find($id);

        if($students){
            return response->json($students);
        }else{
            return response->json("Student Not Found");
        }
    }
}
