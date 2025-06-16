
@extends("Frontend.layoutFE.layoutIndex.main")
@section("contentFE")
	<section id="form"><!--form-->
		<div class="container">
			<div class="row">
				
				<div class="col-sm-4">
					<div class="signup-form"><!--sign up form-->
						<h2>New User Signup!</h2>
						<form  method="POST" enctype="multipart/form-data" >
						@csrf
							<input type="text" name="name" placeholder="Name"/>
							<input type="email" name="email" placeholder="Email Address"/>
							<input type="password" name="password" placeholder="Password"/>
							<input type="text" name="phone" placeholder="so dien thoai">
							<input type="file" name="avatar" placeholder="file" id="">
							<button type="submit" name="submit" class="btn btn-default">Signup</button>
						</form>
					</div><!--/sign up form-->
				</div>
			</div>
		</div>
	</section><!--/form-->
	@endsection

