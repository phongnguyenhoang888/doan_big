
@extends("Frontend.layoutFE.layoutIndex.main")
	@section('contentFE')	
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					<div class="left-sidebar">
						<h2>Account</h2>
						<div class="panel-group category-products" id="accordian"><!--category-productsr-->
							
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
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="{{ url('/Frontend/account/account') }}">account</a></h4>
								</div>
							</div>
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="#">My product</a></h4>
								</div>
							</div>
							
						</div><!--/category-products-->
					
						
					</div>
				</div>
				<div class="col-sm-9">
					<div class="table-responsive cart_info">
						<table class="table table-condensed">
							<thead>
								<tr class="cart_menu">
									<td class="image">image</td>
									<td class="description">name</td>
									<td class="price">price</td>
									
									<td class="total">action</td>
									
								</tr>
								
							</thead>
							<tbody>
							@if ($data->isEmpty())
								<tr>
									<td colspan="4" style="text-align: center;">Không có sản phẩm nào!</td>
								</tr>
							@else
								@foreach ($data as $value)
									@php
												$images = json_decode($value->hinhanh, true); // Chuyển JSON thành mảng
												$getArrImage = $images[0]; // Lấy ảnh đầu tiên
									@endphp
									<tr>
										<td class="cart_product">
											<a href="">
												<img style="width: 100px; height: 100px;;" src="{{ asset('upload/my_product/' . $getArrImage) }}" alt="Hình đại diện">
											</a>
										</td>
										<td class="cart_description">
											<h4><a href="">{{ $value->name }}</a></h4>
										</td>
										<td class="cart_price">
											<p>${{ $value->price }}</p>
										</td>
										<td class="cart_total">
											<a href="{{ url('Frontend/account/Edit_product/' . $value->id ) }}">Edit</a>
											<a href="{{ url('Frontend/account/my_product/' . $value->id ) }}">Delete</a>
										</td>
									</tr>
								@endforeach

							@endif


								


							
							</tbody>
							

						</table>
						<a href="{{ url('/Frontend/account/add_product') }}" class="btn btn-primary">Add Product</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	@endsection

 