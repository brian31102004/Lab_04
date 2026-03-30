<!DOCTYPE html>
<html>

<head>

<title>Add Student</title>

</head>

<body>

<h2>Thêm sinh viên</h2>

<form action="/students/store"
method="POST">

@csrf

Tên sinh viên:

<input type="text"
name="name">

<br><br>

Ngành:

<input type="text"
name="major">

<br><br>

<button type="submit">

Lưu

</button>

</form>

<a href="/students">

Quay lại

</a>

</body>

</html>