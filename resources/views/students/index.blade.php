<form method="GET">

<input type="text" name="name">

<button>Tìm</button>

</form>


<form method="POST">

@csrf

<input name="name" placeholder="Tên">

<input name="major" placeholder="Ngành">

<input name="email" placeholder="Email">

<button>Thêm</button>

</form>


<table border=1>

<tr>

<th>Tên</th>

<th>Ngành</th>

<th>Email</th>

</tr>

@foreach($data as $s)

<tr>

<td>{{$s->name}}</td>

<td>{{$s->major}}</td>

<td>{{$s->email}}</td>

</tr>

@endforeach

</table>


{{$data->links()}}