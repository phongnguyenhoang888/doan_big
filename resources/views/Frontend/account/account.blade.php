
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
						<h2>New User Signup!</h2>
						<form method="POST" enctype="multipart/form-data">
							@csrf
							<input type="text" placeholder="id" name="id" value="{{ $id }}" >
							<input type="text" name="name_user" placeholder="Name" value="{{ $ten }}"/>
							<input type="email" name="email" placeholder="Email Address" value="{{ $gmail }}"/>
							<input type="text" name="phone"  placeholder="Phone" value="{{ $phone }}">
							<input type="text" name="diachi" placeholder="diachi "value="{{ $diachi }}">
							<img src="{{ asset('upload/user/avatar/' . $avatar) }}" alt="Avatar" style="width: 100px; height: 100px;">
							<input type="file" name="avatar" placeholder="avartar">
							<input type="password" name="password" placeholder="Password" />
							<input type="text" placeholder="level" name="level" value="{{ $level }}">
							<button type="submit" name="submit" class="btn btn-default">UPDATE</button>
						</form>
						
					</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	
	@endsection

  
   