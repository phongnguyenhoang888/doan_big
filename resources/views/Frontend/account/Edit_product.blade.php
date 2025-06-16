
@extends("Frontend.layoutFE.layoutIndex.main")
	@section('contentFE')	
	<section>
	
		<div class="container">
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
			<div class="row">
				<div class="col-sm-3">
					<div class="left-sidebar">
						<h2>Account</h2>
						
						<div class="panel-group category-products" id="accordian"><!--category-productsr-->
							
							
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="#">account</a></h4>
								</div>
							</div>
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="{{ url('/Frontend/account/my_product') }}">My product</a></h4>
								</div>
							</div>
							
						</div><!--/category-products-->
					
						
					</div>
				</div>
				<div class="col-sm-9">
					<div class="blog-post-area">
						<h2 class="title text-center">Update user</h2>
						 <div class="signup-form"><!--sign up form-->
						<h2>ADD them san pham </h2>
						<form method="POST" enctype="multipart/form-data">
							@csrf
							<input type="text" value="{{ $id_user}}" name="id_user">
                            <input type="text" value="{{ $data_show->id}}" name="id_sanpham">
							<input type="text" value="{{ $data_show->name }}" name="name" placeholder="Name san pham"/>
							<input type="text" name="price" value="{{ $data_show->price }}"  placeholder="price" >
							<select name="id_category" value="{{ $data_show->id_category }}" class="form-control form-control-line">
                                    @foreach($data_category as $value)
                                        <option value="{{ $value->id }}" {{ $data_show->id_category == $value->id ? 'selected' : '' }}>
                                            {{ $value->category }}
                                        </option>
                                    @endforeach
                            </select>
							<select name="id_brand"   class="form-control form-control-line">
                                    @foreach($data_brand as $value)
                                    <option value="{{ $value->id }}" {{ $data_show->id_brand == $value->id ? 'selected' : '' }}>
                                        {{ $value->brand }}
                                    </option>
                                    @endforeach
                            </select>
							<select class="status" name="status">
								
								<option value="0" {{ $data_show->status == 0 }}>New</option>
								<option value="1" {{ $data_show->status == 1 }}>Sale</option>
							</select> 

							<div class="sale_price_container" style="display: none;">
								<label for="sale_price">Giá Sale:</label>
								<input type="text" id="sale_price" value="{{ $data_show->sale }}" name="sale" min="0">
							</div>

							<input type="text" placeholder="company" value="{{ $data_show->company }}" name="company">
                            <label>Hình ảnh hiện có:</label>
                               
                            <div style="display: flex; ">
                                @foreach ($imagelist as $value)
                                    <div style="text-align: center;">
                                        <img  src="{{ asset('upload/my_product/' . $value) }}" width="100" height="100">
                                        <br>
                                        <input type="checkbox" name="hinhxoa[]" value="{{ $value }}"> Xóa
                                    </div>
                                @endforeach
                                <input type="file" id="files" name="hinhanh[]" multiple><br><br>
                            </div>

                            


							<textarea rows="5" name="description"  class="form-control form-control-line" placeholder="mess">{{ $data_show->description }}</textarea>

							<button type="submit" name="submit" class="btn btn-default">update</button>
						</form>
						
					</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	
	@endsection

	@section("js_addproduct")
		<script>

		$(document).ready(function() {
			$('.status').click(function() {
				if ($(this).val() == "1") {
					$('.sale_price_container').show();
				} else {
					$('.sale_price_container').hide();
					$('.sale_price').val(''); // Reset giá sale khi ẩn
				}
			});
		});

		</script> 
	@endsection
	
   