@extends("Frontend.layoutFE.layoutIndex.main")
@section("contentFE")
	<section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb">
				  <li><a href="#">Home</a></li>
				  <li class="active">Shopping Cart</li>
				</ol>
			</div>
			<div class="table-responsive cart_info">
				<table class="table table-condensed">
					<thead>
						<tr class="cart_menu">
							<td class="image">Item</td>
							<td class="description"></td>
							<td class="price">Price</td>
							<td class="quantity">Quantity</td>
							<td class="total">Total</td>
							<td></td>
						</tr>
					</thead>
					<tbody>
					@if (!empty($lay_session))
							@foreach ($lay_session as $value )
								@php
									$images = json_decode($value['hinhanh'], true);
									$getArrImage = $images[0] ?? 'default.jpg';
								@endphp

								<tr>
									<td class="cart_product">
										<a href="">
											<img style="width: 100px; height: 100px;" src="{{ asset('upload/my_product/' . $getArrImage) }}" alt="Hình đại diện">
										</a>
									</td>
									<td class="cart_description">
										<h4><a href="">{{ $value['name'] }}</a></h4>
										<p class="id_product">Web ID:{{ $value['id'] }}</p>
									</td>
									<td class="cart_price">
										<p>{{ $value['price'] }}</p>
									</td>
									<td class="cart_quantity">
										<div class="cart_quantity_button">
											<a class="cart_quantity_up" href=""> + </a>
											<input class="cart_quantity_input" type="text" name="quantity" value="{{ $value['qty'] }}" autocomplete="off" size="2">
											<a class="cart_quantity_down" href=""> - </a>
										</div>
									</td>
									<td class="cart_total">
										<p class="cart_total_price">{{ $value['qty'] * $value['price'] }}</p>
									</td>
									<td class="cart_delete">
										<a class="cart_quantity_delete" id="{{ $value['id'] }}" href=""><i class="fa fa-times"></i></a>
									</td>
								</tr>
							@endforeach
						@else
							<tr>
								<td colspan="6" style="text-align: center;">Không có sản phẩm nào trong giỏ hàng</td>
							</tr>
						@endif

					</tbody>
				</table>
			</div>
		</div>
	</section> <!--/#cart_items-->

	<section id="do_action">
		<div class="container">
			<div class="heading">
				<h3>What would you like to do next?</h3>
				<p>Choose if you have a discount code or reward points you want to use or would like to estimate your delivery cost.</p>
			</div>
			<div class="row">
				<div class="col-sm-6">
					<div class="chose_area">
						<ul class="user_option">
							<li>
								<input type="checkbox">
								<label>Use Coupon Code</label>
							</li>
							<li>
								<input type="checkbox">
								<label>Use Gift Voucher</label>
							</li>
							<li>
								<input type="checkbox">
								<label>Estimate Shipping & Taxes</label>
							</li>
						</ul>
						<ul class="user_info">
							<li class="single_field">
								<label>Country:</label>
								<select>
									<option>United States</option>
									<option>Bangladesh</option>
									<option>UK</option>
									<option>India</option>
									<option>Pakistan</option>
									<option>Ucrane</option>
									<option>Canada</option>
									<option>Dubai</option>
								</select>
								
							</li>
							<li class="single_field">
								<label>Region / State:</label>
								<select>
									<option>Select</option>
									<option>Dhaka</option>
									<option>London</option>
									<option>Dillih</option>
									<option>Lahore</option>
									<option>Alaska</option>
									<option>Canada</option>
									<option>Dubai</option>
								</select>
							
							</li>
							<li class="single_field zip-field">
								<label>Zip Code:</label>
								<input type="text">
							</li>
						</ul>
						<a class="btn btn-default update" href="">Get Quotes</a>
						<a class="btn btn-default check_out" href="">Continue</a>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="total_area">
						<ul>
							<li>Cart Sub Total <span>$59</span></li>
							<li>Eco Tax <span>$2</span></li>
							<li>Shipping Cost <span>Free</span></li>
							<li >Total <span class="total_tong"></span></li>
						</ul>
							<a class="btn btn-default update" href="">Update</a>
							<a class="btn btn-default check_out" href="{{ url('/Frontend/check_out/checkout') }}">Check Out</a>
					</div>
				</div>
			</div>
		</div>
	</section><!--/#do_action-->
@endsection


@section('js_showCart')
<script>

			$(document).ready(function() {

				$.ajaxSetup({
			headers:{
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
			});
				// tong total 
				function capNhatTongGioHang() {
					var tongtien = 0;
					// Duyệt qua tất cả các mục `.cart_total_price` để tính tổng
					$(".cart_total_price").each(function () {
						var gia_tri_price = $(this).text(); // Lấy giá trị text trong .cart_total_price
						var gia = parseFloat(gia_tri_price.replace("$", "")); // Loại bỏ ký hiệu $ và chuyển thành số
						tongtien += gia; // Cộng dồn vào tổng tiền
					});

					// Cập nhật tổng giá trị vào phần tử .res (hoặc class Total trong HTML của bạn)
					$(".total_tong").text("$" + tongtien.toFixed(0)); // Hiển thị với 2 chữ số thập phân
   		 		}
				capNhatTongGioHang();


				// nut ++
				$('.cart_quantity_up').click(function(e){
					e.preventDefault();
					// $("a").removeAttr("href");
					var id_product = $(this).closest('tr').find('.cart_quantity_delete').attr('id');
					// alert(id_product);
					var tang_qty = $(this).closest(".cart_quantity_button").find(".cart_quantity_input").val();
				//  alert(tang_qty);
				//tang qty len 1
					tang_qty++;
					$(this).closest(".cart_quantity_button").find(".cart_quantity_input").val(tang_qty);
					// Lấy giá sản phẩm của dòng hiện tại
					var gia_tri_price = $(this).closest("tr").find(".cart_price p").text();
					var gia = parseFloat(gia_tri_price.replace("$", ""));

					// Tính tổng giá
					var tong = gia * tang_qty;

					// Cập nhật tổng giá vào cột tương ứng
					$(this).closest("tr").find(".cart_total_price").text("$" + tong.toFixed(0));

					

					capNhatTongGioHang();

					$.ajax({
						type: 'POST',
						url: '{{ url('/Frontend/cart/ajax_tang') }}',
						data:{
							id_product_cart: id_product,
							qty_tang: tang_qty
							
						},
							// data dc gui tu Controller ve ajax de xu ly 
							success:function(data){
							console.log(data);
							}	
							
					});
				})

				// nut tru  - #

				$('.cart_quantity_down').click(function(e){
					e.preventDefault();
					// $("a").removeAttr("href");
					var tang_qty = $(this).closest(".cart_quantity_button").find(".cart_quantity_input").val();
					var id_product = $(this).closest('tr').find('.cart_quantity_delete').attr('id');

				//  alert(tang_qty);
				//tang qty len 1
					tang_qty--;
					if(tang_qty < 1 ){
						alert('ko xoa product cuoi cung ');
						return;
					}
					$(this).closest(".cart_quantity_button").find(".cart_quantity_input").val(tang_qty);
					// Lấy giá sản phẩm của dòng hiện tại
					var gia_tri_price = $(this).closest("tr").find(".cart_price p").text();
					var gia = parseFloat(gia_tri_price.replace("$", ""));

					// Tính tổng giá
					var tong = gia * tang_qty;

					// Cập nhật tổng giá vào cột tương ứng
					$(this).closest("tr").find(".cart_total_price").text("$" + tong.toFixed(0));

					capNhatTongGioHang();
					$.ajax({
						type: 'POST',
						url: '{{ url('/Frontend/cart/ajax_tru') }}',
						data:{
							id_product_cart: id_product,
							qty_tang: tang_qty
							
						},
							// data dc gui tu Controller ve ajax de xu ly 
							success:function(data){
							console.log(data);
							}	
							
					});
				})
					// nut delete
					// xoa ko replay
				$(".cart_quantity_delete").click(function(e){
					e.preventDefault();
					// $("a").removeAttr("href")
					var id_product = $(this).closest('tr').find('.cart_quantity_delete').attr('id');
					// alert(id_product);
					var xoa_pr = $(this).closest('tr');
					xoa_pr.remove();
					var tr = $(this).closest('tr');
					tr.remove();
					var id =$(this).attr("id")
					//alert(id);
					capNhatTongGioHang();
					$.ajax({
						type: 'POST',
						url: '{{ url('/Frontend/cart/ajax_delete') }}',
						data:{
							id_product_cart: id_product,
							
							
						},
							// data dc gui tu Controller ve ajax de xu ly 
							success:function(data){
							console.log(data);
							}	
							
					});
				})
			});	

</script>

@endsection