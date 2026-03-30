<table border="1">

<tr>

<th>Student</th>

<th>Course</th>

<th>Credits</th>

</tr>

@foreach($data as $d)

<tr>

<td>{{$d->student}}</td>

<td>{{$d->course}}</td>

<td>{{$d->credits}}</td>

</tr>

@endforeach

</table>