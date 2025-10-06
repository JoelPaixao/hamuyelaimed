<div class="sidemenu-wrapper sidemenu-1 d-none d-md-block">
    <div class="sidemenu-content">
        <button class="closeButton sideMenuCls">
            <i class="far fa-times"></i>
        </button>
        <div class="widget">
            <div class="th-widget-about">
                <div class="about-logo">
                    <a href="/">
                        <img class="light-img" src="{{ url('site/assets/img/3-Photoroom.png') }}" alt="Tnews">
                    </a>
                    <a href="/">
                        <img class="dark-img" src="{{ url('site/assets/img/1-Photoroom.png') }}" alt="Tnews">
                    </a>
                </div>
                <p class="about-text">As revistas abrangem uma ampla gama de assuntos, incluindo, entre
                    outros, moda, estilo de vida,
                    política, negócios, entretenimento, desportos, ciência...</p>
                <div class="th-social style-black">
                    <a href="https://www.facebook.com">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.twitter.com">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://www.whatsapp.com">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="widget">
            <h3 class="widget_title">Postagens Recentes</h3>
            <div class="recent-post-wrap">
                @foreach ($Recent as $dados)
                    <div class="recent-post">
                        <div class="media-img img-footer">
                            <a href="blog-details.html">
                                <img src="{{ asset('img/news/' . $dados->image) }}" alt="Blog Image">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="post-title">
                                <a class="hover-line"
                                    href="blog-details.html">{{ Str::limit($dados->title, 45, '...') }}</a>
                            </h4>
                            <div class="recent-post-meta">
                                <a href="blog.html">
                                    <i class="fal fa-calendar-days"></i>{{ $dados->created_at->format('d M, Y') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
                {{-- <div class="recent-post">
                    <div class="media-img">
                        <a href="blog-details.html">
                            <img src="assets/img/blog/recent-post-1-2.jpg" alt="Blog Image">
                        </a>
                    </div>
                    <div class="media-body">
                        <h4 class="post-title">
                            <a class="hover-line" href="blog-details.html">Embrace the game Ignite your sporting</a>
                        </h4>
                        <div class="recent-post-meta">
                            <a href="blog.html">
                                <i class="fal fa-calendar-days"></i>22 June, 2025
                            </a>
                        </div>
                    </div>
                </div>
                <div class="recent-post">
                    <div class="media-img">
                        <a href="blog-details.html">
                            <img src="assets/img/blog/recent-post-1-3.jpg" alt="Blog Image">
                        </a>
                    </div>
                    <div class="media-body">
                        <h4 class="post-title">
                            <a class="hover-line" href="blog-details.html">Revolutionizing lives Through technology</a>
                        </h4>
                        <div class="recent-post-meta">
                            <a href="blog.html">
                                <i class="fal fa-calendar-days"></i>23 June, 2025
                            </a>
                        </div>
                    </div>
                </div>
                <div class="recent-post">
                    <div class="media-img">
                        <a href="blog-details.html">
                            <img src="assets/img/blog/recent-post-1-4.jpg" alt="Blog Image">
                        </a>
                    </div>
                    <div class="media-body">
                        <h4 class="post-title">
                            <a class="hover-line" href="blog-details.html">Enjoy the Virtual Reality embrace the</a>
                        </h4>
                        <div class="recent-post-meta">
                            <a href="blog.html">
                                <i class="fal fa-calendar-days"></i>25 June, 2025
                            </a>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
        <div class="widget newsletter-widget footer-widget">
            <h3 class="widget_title">Subscrição</h3>
            <p class="footer-text">Cadastre-se para receber atualizações sobre nós. Não tenha pressa, seu e-mail está
                seguro.</p>
            <form class="newsletter-form">
                <input class="form-control" type="email" placeholder="Enter Email" required>
                <button type="submit" class="icon-btn">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
            <div class="mt-30">
                <input type="checkbox" id="destroyPopup">
                <label for="destroyPopup">Não quero ver esse pop-up novamente.</label>
            </div>
        </div>
    </div>
</div>
{{--  <div class="sidemenu-wrapper cart-side-menu d-none d-lg-block">
      <div class="sidemenu-content">
        <button class="closeButton sideMenuCls">
          <i class="far fa-times"></i>
        </button>
        <div class="widget woocommerce widget_shopping_cart">
          <h3 class="widget_title">Shopping cart</h3>
          <div class="widget_shopping_cart_content">
            <ul class="woocommerce-mini-cart cart_list product_list_widget">
              <li class="woocommerce-mini-cart-item mini_cart_item">
                <a href="#" class="remove remove_from_cart_button">
                  <i class="far fa-times"></i>
                </a>
                <a href="#">
                  <img src="assets/img/product/product_thumb_1_1.png" alt="Cart Image">Car Safety Seat
                </a>
                <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>940.00</span></span>
              </li>
              <li class="woocommerce-mini-cart-item mini_cart_item">
                <a href="#" class="remove remove_from_cart_button">
                  <i class="far fa-times"></i>
                </a>
                <a href="#">
                  <img src="assets/img/product/product_thumb_1_2.png" alt="Cart Image">Bus Safety Hammer
                </a>
                <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>899.00</span></span>
              </li>
              <li class="woocommerce-mini-cart-item mini_cart_item">
                <a href="#" class="remove remove_from_cart_button">
                  <i class="far fa-times"></i>
                </a>
                <a href="#">
                  <img src="assets/img/product/product_thumb_1_3.png" alt="Cart Image">Car Steering Wheel
                </a>
                <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>756.00</span></span>
              </li>
              <li class="woocommerce-mini-cart-item mini_cart_item">
                <a href="#" class="remove remove_from_cart_button">
                  <i class="far fa-times"></i>
                </a>
                <a href="#">
                  <img src="assets/img/product/product_thumb_1_4.png" alt="Cart Image">Transponder Car Key
                </a>
                <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>723.00</span></span>
              </li>
              <li class="woocommerce-mini-cart-item mini_cart_item">
                <a href="#" class="remove remove_from_cart_button">
                  <i class="far fa-times"></i>
                </a>
                <a href="#">
                  <img src="assets/img/product/product_thumb_1_5.png" alt="Cart Image">Safety Hand Glove
                </a>
                <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>1080.00</span></span>
              </li>
            </ul>
            <p class="woocommerce-mini-cart__total total">
              <strong>Subtotal:</strong>
              <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>4398.00</span>
            </p>
            <p class="woocommerce-mini-cart__buttons buttons">
              <a href="cart.html" class="th-btn wc-forward">View cart</a>
              <a href="checkout.html" class="th-btn checkout wc-forward">Checkout</a>
            </p>
          </div>
        </div>
      </div>
    </div> --}}
