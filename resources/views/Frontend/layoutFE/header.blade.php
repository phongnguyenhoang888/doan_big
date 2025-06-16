<header id="header">
      <!--header-->
      <div class="header_top">
        <!--header_top-->
        <div class="container">
          <div class="row">
            <div class="col-sm-6">
              <div class="contactinfo">
                <ul class="nav nav-pills">
                  <li>
                    <a href="#"><i class="fa fa-phone"></i> +2 95 01 88 821</a>
                  </li>
                  <li>
                    <a href="#"
                      ><i class="fa fa-envelope"></i> info@domain.com</a
                    >
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="social-icons pull-right">
                <ul class="nav navbar-nav">
                  <li>
                    <a href="#"><i class="fa fa-facebook"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fa fa-linkedin"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fa fa-dribbble"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fa fa-google-plus"></i></a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--/header_top-->

      <div class="header-middle">
        <!--header-middle-->
        <div class="container">
          <div class="row">
            <div class="col-md-4 clearfix">
              <div class="logo pull-left">
                <a href="index.html"
                  ><img src="{{asset('FrontEnd/images/home/logo.png')}}" alt="lỗi"
                /></a>
              </div>
              <div class="btn-group pull-right clearfix">
                <div class="btn-group">
                  <button
                    type="button"
                    class="btn btn-default dropdown-toggle usa"
                    data-toggle="dropdown"
                  >
                    USA
                    <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu">
                    <li><a href="">Canada</a></li>
                    <li><a href="">UK</a></li>
                  </ul>
                </div>

                <div class="btn-group">
                  <button
                    type="button"
                    class="btn btn-default dropdown-toggle usa"
                    data-toggle="dropdown"
                  >
                    DOLLAR
                    <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu">
                    <li><a href="">Canadian Dollar</a></li>
                    <li><a href="">Pound</a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-md-8 clearfix">
              <div class="shop-menu clearfix pull-right">
                <ul class="nav navbar-nav">
                 
                  <li>
                    <a href=""><i class="fa fa-star"></i> Wishlist</a>
                  </li>
                  <li>
                    <a href="checkout.html"
                      ><i class="fa fa-crosshairs"></i> Checkout</a
                    >
                  </li>
                
                    @php
                        $cart = session()->get('product', []);
                        $totalQty = 0;
                        foreach ($cart as $item) {
                            $totalQty += $item['qty'];
                        }
                    @endphp
                    <li>
                        <a href="{{ url('/Frontend/cart/cart_product') }}">
                            <i class="roll fa fa-shopping-cart ng-cart"></i>
                            <span class="total_view">{{ $totalQty }}</span> Cart
                        </a>
                    </li>
             


 
                  @auth
                      <li>
                        <a href="{{ url('/Frontend/account/account') }}"><i class="fa fa-user"></i> Account</a>
                      </li>
                    
                      <li >
                            <form action="{{ route('logoutFE') }}" method="POST">
                                @csrf <!-- Bắt buộc để bảo mật -->

                                <button type="submit">
                                    <i class="fa fa-sign-out"></i> Logout
                                </button>
                            </form>
                            </li>
                    @else
                    <li>
                        <a href="{{ url('Frontend/member/Login') }}"><i class="fa fa-lock"></i> Login</a>
                          </li>
                         

                      <li>
                        <a href="{{url('/Frontend/member/Register')}}"><i class="fa fa-lock"></i> Register</a>
                      </li>
                  @endauth
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--/header-middle-->

      <div class="header-bottom">
        <!--header-bottom-->
        <div class="container">
          <div class="row">
            <div class="col-sm-9">
              <div class="navbar-header">
                <button
                  type="button"
                  class="navbar-toggle"
                  data-toggle="collapse"
                  data-target=".navbar-collapse"
                >
                  <span class="sr-only">Toggle navigation</span>
                  <span class="icon-bar"></span>
                  <span class="icon-bar"></span>
                  <span class="icon-bar"></span>
                </button>
              </div>
              <div class="mainmenu pull-left">
                <ul class="nav navbar-nav collapse navbar-collapse">
                  <li><a href="{{url('/Frontend/home/index')}}" class="active">Home</a></li>
                  <li class="dropdown">
                    <a href="#">Shop<i class="fa fa-angle-down"></i></a>
                    <ul role="menu" class="sub-menu">
                      <li><a href="shop.html">Products</a></li>
                      <li>
                        <a href="{{ url('/Frontend/product_detal/product-details') }}">Product Details</a>
                      </li>
                      <li><a href="checkout.html">Checkout</a></li>
                      <li><a href="cart.html">Cart</a></li>
                      <li><a href="{{url('/Frontend/member/Login')}}">Login</a></li>
                    </ul>
                  </li>
                  <li class="dropdown">
                    <a href="#">Blog<i class="fa fa-angle-down"></i></a>
                    <ul role="menu" class="sub-menu">
                      <li><a href="{{url('/Frontend/blog/Blog')}}">Blog List</a></li>
                      <li><a href="{{url('Frontend/blog/BlogDetail')}}">Blog Single</a></li>
                    </ul>
                  </li>
                  <li><a href="404.html">404</a></li>
                  <li><a href="contact-us.html">Contact</a></li>
                  <li><a href="{{ url('Frontend/seach/search_change') }}">SEARCH</a></li>
                </ul>
              </div>
            </div>
            <div class="col-sm-3">
              <div class="search_box pull-right">
                <input type="text" name="keyword" placeholder="Search" />
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--/header-bottom-->
    </header>