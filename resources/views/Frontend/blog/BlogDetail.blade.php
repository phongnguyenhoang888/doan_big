

	@extends("Frontend.layoutFE.layoutIndex.main")
	@section('contentFE')
		<section>
			<div class="container">
				<div class="row">
					<div class="col-sm-3">
						<div class="left-sidebar">
							<h2>Category</h2>
							<div class="panel-group category-products" id="accordian"><!--category-productsr-->
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title">
											<a data-toggle="collapse" data-parent="#accordian" href="#sportswear">
												<span class="badge pull-right"><i class="fa fa-plus"></i></span>
												Sportswear
											</a>
										</h4>
									</div>
									<div id="sportswear" class="panel-collapse collapse">
										<div class="panel-body">
											<ul>
												<li><a href="">Nike </a></li>
												<li><a href="">Under Armour </a></li>
												<li><a href="">Adidas </a></li>
												<li><a href="">Puma</a></li>
												<li><a href="">ASICS </a></li>
											</ul>
										</div>
									</div>
								</div>
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title">
											<a data-toggle="collapse" data-parent="#accordian" href="#mens">
												<span class="badge pull-right"><i class="fa fa-plus"></i></span>
												Mens
											</a>
										</h4>
									</div>
									<div id="mens" class="panel-collapse collapse">
										<div class="panel-body">
											<ul>
												<li><a href="">Fendi</a></li>
												<li><a href="">Guess</a></li>
												<li><a href="">Valentino</a></li>
												<li><a href="">Dior</a></li>
												<li><a href="">Versace</a></li>
												<li><a href="">Armani</a></li>
												<li><a href="">Prada</a></li>
												<li><a href="">Dolce and Gabbana</a></li>
												<li><a href="">Chanel</a></li>
												<li><a href="">Gucci</a></li>
											</ul>
										</div>
									</div>
								</div>
								
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title">
											<a data-toggle="collapse" data-parent="#accordian" href="#womens">
												<span class="badge pull-right"><i class="fa fa-plus"></i></span>
												Womens
											</a>
										</h4>
									</div>
									<div id="womens" class="panel-collapse collapse">
										<div class="panel-body">
											<ul>
												<li><a href="">Fendi</a></li>
												<li><a href="">Guess</a></li>
												<li><a href="">Valentino</a></li>
												<li><a href="">Dior</a></li>
												<li><a href="">Versace</a></li>
											</ul>
										</div>
									</div>
								</div>
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title"><a href="#">Kids</a></h4>
									</div>
								</div>
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title"><a href="#">Fashion</a></h4>
									</div>
								</div>
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title"><a href="#">Households</a></h4>
									</div>
								</div>
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title"><a href="#">Interiors</a></h4>
									</div>
								</div>
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title"><a href="#">Clothing</a></h4>
									</div>
								</div>
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title"><a href="#">Bags</a></h4>
									</div>
								</div>
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title"><a href="#">Shoes</a></h4>
									</div>
								</div>
							</div><!--/category-products-->
						
							<div class="brands_products"><!--brands_products-->
								<h2>Brands</h2>
								<div class="brands-name">
									<ul class="nav nav-pills nav-stacked">
										<li><a href=""> <span class="pull-right">(50)</span>Acne</a></li>
										<li><a href=""> <span class="pull-right">(56)</span>Grüne Erde</a></li>
										<li><a href=""> <span class="pull-right">(27)</span>Albiro</a></li>
										<li><a href=""> <span class="pull-right">(32)</span>Ronhill</a></li>
										<li><a href=""> <span class="pull-right">(5)</span>Oddmolly</a></li>
										<li><a href=""> <span class="pull-right">(9)</span>Boudestijn</a></li>
										<li><a href=""> <span class="pull-right">(4)</span>Rösch creative culture</a></li>
									</ul>
								</div>
							</div><!--/brands_products-->
							
							<div class="price-range"><!--price-range-->
								<h2>Price Range</h2>
								<div class="well">
									<input type="text" class="span2" value="" data-slider-min="0" data-slider-max="600" data-slider-step="5" data-slider-value="[250,450]" id="sl2" ><br />
									<b>$ 0</b> <b class="pull-right">$ 600</b>
								</div>
							</div><!--/price-range-->
							
							<div class="shipping text-center"><!--shipping-->
								<img src="images/home/shipping.jpg" alt="" />
							</div><!--/shipping-->
						</div>
					</div>
					<div class="col-sm-9">
						<div class="blog-post-area">
							<h2 class="title text-center">Latest From our Blog</h2>
							
							<div class="single-blog-post">
								
								<div class="post-meta">
									<ul>
										<li><i class="fa fa-user"></i> Mac Doe</li>
										<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
										<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
									</ul>
								</div>

								<a href="">
									<img src="{{ asset('upload/product/avatar/' . $data_detail->avatar) }}" alt="Avatar">
								</a>

								<p>{{ $data_detail->mo_ta }}</p>
								<p class="rating_id_blog" style="display: none;">{{ $data_detail->id }}</p>
								<input type="hidden" class="rating_id_user" value="{{ auth()->id() }}">
								<!-- <p value="{{auth()->id()}}"></p> -->

								<div class="pager-area">
									<ul class="pager pull-right">
										@if($pre)
											<li><a href="{{ url('/Frontend/blog/BlogDetail/' . $pre->id) }}"> Pre</a></li>
										@endif

										@if($next)
											<li><a href="{{ url('/Frontend/blog/BlogDetail/' . $next->id) }}">Next</a></li>
										@endif
									</ul>
								</div>
								
							</div>

							
							
						</div><!--/blog-post-area-->

						<div class="rating-area">
						<div class="rate">
							
						<span>vote</span><br>
								<div class="vote">
									@for ($i=1; $i<=5; $i++)
										<!-- nếu  $i nhỏ hơn đánh giá thì trả về ratings_hover và ngược lại thì trả về rỗng  -->
										<div class="star_1 ratings_stars {{ $i <= $danh_gia ? 'ratings_hover' : ''  }}  "><input value="{{ $i }}" type="hidden"></div>
									
									@endfor
										<span class="rate-np">{{ $danh_gia }}</span>
								</div> 
							
							<ul class="tag">
								<li>TAG:</li>
								<li><a class="color" href="">Pink <span>/</span></a></li>
								<li><a class="color" href="">T-Shirt <span>/</span></a></li>
								<li><a class="color" href="">Girls</a></li>
							</ul>
						</div><!--/rating-area-->

						<div class="socials-share">
							<a href=""><img src="images/blog/socials.png" alt=""></a>
						</div><!--/socials-share-->

					
						
						<div class="response-area">
							<h2>3 RESPONSES</h2>
							
							
							
							<!-- foreach1(){
								if(level==0){
									LI cha

									foreach2(){
										if(level.foreach2 = id.foreach1){
											Li con
										}
									}
								}  
 } -->
							<ul class="media-list">
								@foreach ($comment as $cmt_cha )
									@if($cmt_cha->level == 0)
										<li class="media" id="reply-list{{$cmt_cha->id}}">
											<a class="pull-left" href="#">
												<img class="media-object" src="{{ $cmt_cha->avatar_user }}" alt="">
											</a>
											<div class="media-body">
												<ul class="sinlge-post-meta">
													<!-- them o day  -->
													<li class="id_cmt_cha" style="display: none;"><i  class="fa fa-clock-o"></i>{{ $cmt_cha->id }}</li>
													<li><i class="fa fa-user"></i>{{ $cmt_cha->name_user }}</li>
													
													<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
													<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
												</ul>
												<p>{{ $cmt_cha->cmt }}</p>
												<a class="btn btn-primary btn-reply" href=""><i class="fa fa-reply"></i> Replay</a>
												<!-- <ul id="reply-list-{{ $cmt_cha->id }}"></ul> -->
												<div class="comment-box" style="display: none;">
													<textarea name="message_Replay" class="mess_Replay" rows="5"></textarea>
													<a class="btn btn-primary btn_message_replay Comment" href="#">Post Comment</a>
												</div>

											</div>
										</li>
										
										@foreach ($comment_replay as $cmt_con )
											
											@if($cmt_con->level == $cmt_cha->id)
													<li class="media second-media" id="reply-list{{$cmt_con->id}}">
														<a class="pull-left" href="#">
															<img class="media-object" src="{{ $cmt_con->avatar_user }}" alt="">
														</a>
														<div class="media-body">
														
															<ul class="sinlge-post-meta">
							
																<li><i class="fa fa-user"></i>{{ $cmt_con->name_user }}</li>
																<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
																<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
															</ul>
															<p>{{ $cmt_con->cmt }}</p>
															<a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>
															
														</div>
													</li>
											@endif

										@endforeach
										@endif
								@endforeach
								
							</ul>
									
	

						</div><!--/Response-area-->
						<div class="replay-box">
							<div class="row">
								<div class="col-sm-12">
									<h2>Leave a replay</h2>
									
									<div class="text-area">
									<div class="blank-arrow">
									

									<!-- kiem tra thong tin neu chuwa dang nhap thif bao loi , 
									neu dang nhap roi thi lau=y name va anh cua user bo vao phan comment -->
									@if(Auth::check())
										<p class="name_user">Xin chào, {{ Auth::user()->name }}!</p>
										<img class="anh_avatar" src="{{ asset('upload/user/avatar/' . Auth::user()->avatar) }}" alt="Avatar" width="50">
									@else
										<p>Bạn chưa đăng nhập.</p>
									@endif

									
										</div>
										<span>*</span>
										<textarea name="message" class="mess"  rows="11"></textarea>
										<a class="btn btn-primary btn_message Comment" href="">post comment</a>
									</div>
								</div>
							</div>
						</div><!--/Repaly Box-->
					</div>	
				</div>
			</div>
			
		</section>
		
	@endsection


	@section("js")
	<script>
			

		
		$(document).ready(function(){
		$.ajaxSetup({
			headers:{
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
			});
				//vote
				$('.ratings_stars').hover(
					// Handles the mouseover
					function() {
				// var danh_gia = $(".rate-np").text();

					// alert(danh_gia);
					// var danh_gia = $(this).find("input").val();
					// alert(danh_gia);
					
						$(this).prevAll().addBack().addClass('ratings_hover');
						// $(this).nextAll().removeClass('ratings_vote'); 
					
					
					},
					function() {
						$(this).prevAll().addBack().removeClass('ratings_hover');
						// set_votes($(this).parent());
					}
				);

				$('.ratings_stars').click(function(){
			var checkLogin = "{{Auth::Check()}}";
			if(checkLogin){
			// rate danh gia 
				var Values =  $(this).find("input").val();
			//   alert(Values);
				var id_user = $(".rating_id_user").val(); // Lấy ID user
			var id_blog = $(".rating_id_blog").text(); // Lấy ID blog
			// var rate = $(this).find("input").val(); // Lấy giá trị đánh giá

			//  alert("User ID: " + id_user + "\nBlog ID: " + id_blog + "\nRate: " + Values);

			if ($(this).hasClass('ratings_over')) {
						$('.ratings_stars').removeClass('ratings_over');
						$(this).prevAll().andSelf().addClass('ratings_over');
					} else {
						$(this).prevAll().andSelf().addClass('ratings_over');
					}

				$.ajax({
				type:'POST',
				url: '{{url('/blog/rate/ajax')}}',
				data:{
					rate: Values,
					id_user: id_user,
					id_blog: id_blog
					
				},
					success:function(data){
					console.log(data);
				}
				

				});

			}else{
				alert("vui long login");
				location.href = "{{url('/Frontend/member/Login')}}";
			}
			
					
			});


			$('.btn_message').click(function(e){
			// ngawn chan nut a khi chuyen trang
			e.preventDefault();
			var check = "{{Auth::Check()}}";

			if(check){
			
				var cmt = $(".mess").val(); // lay cmt 
				var ten_user = $(".name_user").text(); // lay ten user
				var avatar_user = $(".anh_avatar").attr("src") // lay link anh 
				var id_user = $(".rating_id_user").val(); // Lấy ID user
				var id_blog = $(".rating_id_blog").text(); // Lấy ID blog
				//alert("User ID: " + id_user + "\nBlog ID: " + id_blog + "\nRate: " + cmt +  "\nten_user: "+ ten_user + "\navatar: " + avatar_user );
				$.ajax({
				type: 'POST',
				url: '{{ url('/blog/cmt/ajax_cmt') }}',
				data:{
					id_user :id_user,
					Comment: cmt,
					name_user: ten_user,
					avatar_user: avatar_user,
					id_blog: id_blog
				},
					// data dc gui tu Controller ve ajax de xu ly 
					
					success:function(data){
					console.log(data);
					

						var html= '<li class="media">' +
										'<a class="pull-left" href="#">' +
											'<img class="media-object" src="'+data.data['avatar_user']+'" alt="">'+
										'</a>'+
									' <div class="media-body">' +
										'<ul class="sinlge-post-meta">'+
											'<li><i class="fa fa-user"></i>'+ data.data["name_user"] +'</li>' +
											'<li><i class="fa fa-clock-o"></i> 1:33 pm</li>' +
											' <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>' +
										'</ul>'+
										'<p>'+  data.data["cmt"]+'</p>'+
										'<a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>'+
									'</div>'+
								'</li>';
								


						$("ul.media-list").append(html);
					//   console.log(html)
					}	
					
				});


			}else{
				alert("vui long logisssn");
			}
			});
			




			// Nếu phần tử đang ẩn → .toggle() sẽ hiện nó lên.
			// Nếu phần tử đang hiện → .toggle() sẽ ẩn nó đi.
			$(".btn-reply").click(function(e){
				e.preventDefault(); // Ngăn load trang
					// tim class comment-box trong phan tu cha parent() va an/ hien

					$(this).parent().find(".comment-box").toggle(); // Hiện/ẩn textarea + nút Post Comment
			});
			
			// lay cmt con
			$(".btn_message_replay").click(function(e) {

				e.preventDefault();
				var cmt_replay = $(this).closest(".comment-box").find(".mess_Replay").val();
				var id_cmt_s = $(this).closest(".media-body").find(".id_cmt_cha").text().trim();
				var id_blog = $(".rating_id_blog").text(); // Lấy ID blog
				var id_user = $(".rating_id_user").val(); // Lấy ID user
				var ten_user = $(".name_user").text(); // lay ten user
				var avatar_user = $(".anh_avatar").attr("src") // lay link anh 
			
				// alert("cmt: " + cmt_replay +"\nid_u"+ id_cmt_s + "\nid_bl"+ id_blog  );
				//alert("User ID: " + id_user + "\nBlog ID: " + id_blog + "\nRate: " + cmt +  "\nten_user: "+ ten_user + "\navatar: " + avatar_user );
				$.ajax({
						type: 'POST',
						url: '{{ url('/blog/cmt_replay/ajax_cmtReplay') }}', // Kiểm tra cú pháp trong Blade nếu dùng Laravel
						data: {
							id_cmt: id_cmt_s, 
							cmt_replay: cmt_replay, 
							id_blog: id_blog,
							id_user: id_user,
							ten_user: ten_user,
							avatar_user: avatar_user
						},
						success:function(data_cmtrep){
							console.log(data_cmtrep);



						var html_cmt=	 '<li class="media second-media">' +
									'<a class="pull-left" href="#">'+
										'<img class="media-object" src="'+data_cmtrep.data_cmtrep['avatar_user']+'" alt="">'+
									'</a>'+
									'<div class="media-body">'+
									
										'<ul class="sinlge-post-meta">'+
										
											'<li><i class="fa fa-user"></i>'+data_cmtrep.data_cmtrep["name_user"]+'</li>'+
											'<li><i class="fa fa-clock-o"></i> 1:33 pm</li>'+
											'<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>'+
										'</ul>'+
										'<p>'+data_cmtrep.data_cmtrep["cmt"]+'</p>'+
										'<a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>'+
										
									'</div>'+
								'</li>';

								$("#reply-list" + id_cmt_s).append(html_cmt);
						}
						
					});

			});
			
	});



		</script> 
	@endsection
	
