@extends("Frontend.layoutFE.layoutIndex.main")
@section("contentFE")

	<section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb">
				  <li><a href="#">Home</a></li>
				  <li class="active">Check out</li>
				</ol>
			</div><!--/breadcrums-->

			<div class="step-one">
				<h2 class="heading">Step1</h2>
			</div>
			<div class="checkout-options">
				<h3>New User</h3>
				<p>Checkout options</p>
				<ul class="nav">
					<li>
						<label><input type="checkbox"> Register Account</label>
					</li>
					<li>
						<label><input type="checkbox"> Guest Checkout</label>
					</li>
					<li>
						<a href=""><i class="fa fa-times"></i>Cancel</a>
					</li>
				</ul>
			</div><!--/checkout-options-->

			<div class="register-req">
				<p>Please use Register And Checkout to easily get access to your order history, or use Checkout as Guest</p>
			</div><!--/register-req-->

			<div class="shopper-informations">
				<div class="row">
					
						<div class="shopper-info">
							<p>Shopper Information</p>
							<div class="row">
				<div class="col-sm-4 col-sm-offset-1">
				@if(session('success'))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                                {{session('success')}}
                            </div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{$error}}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
					@if (!Auth::check())

						
					
					<div class="login-form"><!--login form-->
						<h2>Login to your account</h2>
						<form method="POST">
							@csrf
							<input type="email" name="email" placeholder="Email Address" />
							<input type="password" name="password" placeholder="pass" />
							<span>
								<input type="checkbox" name="remember_me" class="checkbox"> 
								Keep me signed in
							</span>
							<div class="form-group" style="margin-top: 15px;">
								<button type="submit" name="submit" class="btn btn-default btn-block">Login</button>

								<a href="{{ url('/Frontend/member/Register') }}" class="btn btn-default btn-block" style="margin-top: 10px;">Register</a>
							</div>


							@if ($errors->has('err'))
                              <div class="alert alert-danger">
                                  {{ $errors->first('err') }}
                              </div>
                          @endif
						</form>
					</div><!--/login form-->
					@endif
				</div>
				
			</div>
							<a class="btn btn-primary" href="">Get Quotes</a>
							
						
					</div>
					<!-- <div class="col-sm-5 clearfix">
						<div class="bill-to">
							<p>Bill To</p>
							<div class="form-one">
								<form>
									<input type="text" placeholder="Company Name">
									<input type="text" placeholder="Email*">
									<input type="text" placeholder="Title">
									<input type="text" placeholder="First Name *">
									<input type="text" placeholder="Middle Name">
									<input type="text" placeholder="Last Name *">
									<input type="text" placeholder="Address 1 *">
									<input type="text" placeholder="Address 2">
								</form>
							</div>
							<div class="form-two">
								<form>
									<input type="text" placeholder="Zip / Postal Code *">
									<select>
										<option>-- Country --</option>
										<option>United States</option>
										<option>Bangladesh</option>
										<option>UK</option>
										<option>India</option>
										<option>Pakistan</option>
										<option>Ucrane</option>
										<option>Canada</option>
										<option>Dubai</option>
									</select>
									<select>
										<option>-- State / Province / Region --</option>
										<option>United States</option>
										<option>Bangladesh</option>
										<option>UK</option>
										<option>India</option>
										<option>Pakistan</option>
										<option>Ucrane</option>
										<option>Canada</option>
										<option>Dubai</option>
									</select>
									<input type="password" placeholder="Confirm password">
									<input type="text" placeholder="Phone *">
									<input type="text" placeholder="Mobile Phone">
									<input type="text" placeholder="Fax">
								</form>
							</div>
						</div>
					</div>
					<div class="col-sm-4">
						<div class="order-message">
							<p>Shipping Order</p>
							<textarea name="message"  placeholder="Notes about your order, Special Notes for Delivery" rows="16"></textarea>
							<label><input type="checkbox"> Shipping to bill address</label>
						</div>	
					</div>					 -->
				</div>
			</div>
			<div class="review-payment">
				<h2>Review & Payment</h2>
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
											<!-- <a class="cart_quantity_up" href=""> + </a> -->
											<input class="cart_quantity_input" type="text" name="quantity" value="{{ $value['qty'] }}" autocomplete="off" size="2">
											<!-- <a class="cart_quantity_down" href=""> - </a> -->
										</div>
									</td>
									<td class="cart_total">
										<p class="cart_total_price">{{ $value['qty'] * $value['price'] }}</p>
									</td>
									<td class="cart_delete">
										<!-- <a class="cart_quantity_delete" id="{{ $value['id'] }}" href=""><i class="fa fa-times"></i></a> -->
									</td>
								</tr>
							@endforeach
						@else
							<tr>
								<td colspan="6" style="text-align: center;">Không có sản phẩm nào trong giỏ hàng</td>
							</tr>
						@endif

				
						<tr>
							<td colspan="4">&nbsp;</td>
							<td colspan="2">
								<table class="table table-condensed total-result">
									<tr>
										<td>Cart Sub Total</td>
										<td>$59</td>
									</tr>
									<tr>
										<td>Exo Tax</td>
										<td>$2</td>
									</tr>
									<tr class="shipping-cost">
										<td>Shipping Cost</td>
										<td>Free</td>										
									</tr>
									<tr>
										<td>Total</td>
										<td><span class="total_tong">$61</span></td>
									</tr>
								</table>
								<form id="orderForm" method="POST">
									@csrf
									<button type="submit" class="btn btn-primary">Mua Hàng</button>
								</form>

							</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="payment-options">
					<span>
						<label><input type="checkbox"> Direct Bank Transfer</label>
					</span>
					<span>
						<label><input type="checkbox"> Check Payment</label>
					</span>
					<span>
						<label><input type="checkbox"> Paypal</label>
					</span>
				</div>
		</div>
	</section> <!--/#cart_items-->

	
@endsection

@section('js_showcheck_out')
<script>
	function capNhatTongGioHang() {
					var tongtien = 0;
					// Duyệt qua tất cả các mục `.cart_total_price` để tính tổng
					$(".cart_total_price").each(function () {
						var gia_tri_price = $(this).text(); // Lấy giá trị text trong .cart_total_price
						var gia = parseFloat(gia_tri_price.replace("$", "")); // Loại bỏ ký hiệu $ và chuyển thành số
						tongtien += gia; // Cộng dồn vào tổng tiền
					});

					// Cập nhật tổng giá trị vào phần tử .res (hoặc class Total trong HTML của bạn)
					$(".total_tong").text(  tongtien.toFixed(0)+ " VND"); // Hiển thị với 2 chữ số thập phân
   		 		}
				capNhatTongGioHang();

</script>

@endsection