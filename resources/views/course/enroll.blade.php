<form action="/enroll/store" method="post">

@csrf

Student:

<select name="student_id">

@foreach($students as $s)

<option value="{{$s->id}}">
{{$s->name}}
</option>

@endforeach

</select>

<br><br>

Course:

<select name="course_id">

@foreach($courses as $c)

<option value="{{$c->id}}">
{{$c->name}} ({{$c->credits}})
</option>

@endforeach

</select>

<br><br>

<button type="submit">

Đăng ký

</button>

</form>