<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{

public function students()
{
$students = DB::table('students')->get();

return view('course.students',
compact('students'));
}

public function courses()
{
$courses = DB::table('courses')->get();

return view('course.courses',
compact('courses'));
}

public function enrollForm()
{
$students = DB::table('students')->get();

$courses = DB::table('courses')->get();

return view('course.enroll',
compact('students','courses'));
}

public function storeEnroll(Request $request)
{

$check = DB::table('enrollments')
->where('student_id',$request->student_id)
->where('course_id',$request->course_id)
->first();

if($check)
{
return "Đã đăng ký rồi";
}

$total = DB::table('enrollments')
->join('courses',
'enrollments.course_id','=','courses.id')
->where('student_id',$request->student_id)
->sum('credits');

$course = DB::table('courses')
->where('id',$request->course_id)
->first();

if(($total + $course->credits) > 18)
{
return "Quá 18 tín chỉ";
}

DB::table('enrollments')->insert([

'student_id'=>$request->student_id,

'course_id'=>$request->course_id

]);

return redirect('/enrollments');

}

public function enrollments()
{

$data = DB::table('enrollments')

->join('students',
'enrollments.student_id','=','students.id')

->join('courses',
'enrollments.course_id','=','courses.id')

->select(
'students.name as student',
'courses.name as course',
'courses.credits'
)

->get();

return view('course.list',
compact('data'));

}

}