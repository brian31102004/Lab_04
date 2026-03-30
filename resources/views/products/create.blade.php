<h2>Thêm sản phẩm</h2>

<form action="/products/store" method="post">

@csrf

Tên:
<input type="text" name="name">

<br><br>

Giá:
<input type="text" name="price">

<br><br>

Số lượng:
<input type="text" name="quantity">

<br><br>

<button type="submit">
Thêm
</button>

</form>