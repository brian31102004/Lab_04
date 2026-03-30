<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

// Hiển thị danh sách + search + pagination

public function index(Request $request)
{

$search=$request->name;

$data=Student::where('name','like',"%$search%")
->orderBy('name','asc')
->paginate(5);

return view('students.index',compact('data'));

}


// thêm sinh viên

public function store(Request $request)
{

$request->validate([

'name'=>'required',

'major'=>'required',

'email'=>'required|email|unique:students'

]);

Student::create($request->all());

return back();

}

}