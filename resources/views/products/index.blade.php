<h2>Danh sách sản phẩm</h2>

<a href="/products/create">Thêm sản phẩm</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Xóa</th>
    </tr>

@foreach($products as $p)

<tr>
    <td>{{$p->id}}</td>
    <td>{{$p->name}}</td>
    <td>{{$p->price}}</td>
    <td>{{$p->quantity}}</td>

    <td>
        <a href="/products/delete/{{$p->id}}">
            Xóa
        </a>
    </td>

</tr>

@endforeach

</table>