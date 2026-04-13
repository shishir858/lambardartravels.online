<style>
  :root {
    --primary-red: #ec2128;
    --primary-blue: #03adee;
  }
  
  #footer_wrapper {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    padding: 50px 0 30px;
    margin-top: 60px;
  }
  
  #footer_wrapper .widget {
    margin-bottom: 30px;
  }
  
  #footer_wrapper .widget_text {
    border-left: 4px solid var(--primary-red);
    padding-left: 20px;
  }
  
  #footer_wrapper .widget_text img {
    height: 50px;
    margin-bottom: 15px;
    transition: transform 0.3s ease;
  }
  
  #footer_wrapper .widget_text img:hover {
    transform: scale(1.05);
  }
  
  #footer_wrapper .widget_text p {
    color: #bbb;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 15px;
  }
  
  #footer_wrapper .widget_text a {
    color: var(--primary-blue);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
  }
  
  #footer_wrapper .widget_text a:hover {
    color: var(--primary-red);
  }
  
  #footer_wrapper .widget_links {
    border-left: 4px solid var(--primary-blue);
    padding-left: 20px;
  }
  
  #footer_wrapper .widget_search_availability {
    border-left: 4px solid var(--primary-red);
    padding-left: 20px;
  }
  
  #footer_wrapper h4.widget-title {
    color: white;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    padding-bottom: 10px;
  }
  
  #footer_wrapper h4.widget-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(to right, var(--primary-red), var(--primary-blue));
  }
  
  #footer_wrapper .widget_links ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  #footer_wrapper .widget_links ul li {
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
  }
  
  #footer_wrapper .widget_links ul li:last-child {
    border-bottom: none;
  }
  
  #footer_wrapper .widget_links ul li a {
    color: #bbb;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
  }
  
  #footer_wrapper .widget_links ul li a:hover {
    color: var(--primary-blue);
    padding-left: 5px;
  }
  
  #footer_wrapper h6.widget-subtitle {
    color: var(--primary-red);
    font-size: 13px;
    font-weight: 700;
    margin-top: 15px;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  #footer_wrapper .widget_search_availability p {
    color: #bbb;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 10px;
  }
  
  #footer_wrapper hr {
    border: none;
    border-top: 1px solid rgba(236, 33, 40, 0.3);
    margin: 12px 0;
  }
  
  .copyright {
    background: linear-gradient(135deg, var(--primary-red) 0%, #c91020 100%);
    padding: 20px 0;
    border-top: 3px solid var(--primary-blue);
  }
  
  .copyright span {
    color: white;
    font-size: 14px;
    font-weight: 500;
  }
  
  .copyright a {
    margin-left: 10px;
    margin-right: 8px;
    font-size: 18px;
    transition: all 0.3s ease;
    display: inline-block;
  }
  
  .copyright a:hover {
    transform: scale(1.3) rotate(5deg);
  }
</style>

<!--footer start-->
  <footer id="footer_wrapper">
    <div class="container-fluid">
      <div class="row">
        <!-- About Section -->
        <div class="col-md-4 col-sm-6">
          <aside class="widget widget_text"> 
			    <a href="about.php"><img src="assets/media/logos/logo1.png" alt="Lambardar Tours" /></a> 
            <p><strong>LAMBARDAR TOUR AND TRAVELS</strong> is your trusted travel companion. We specialize in curated tour packages, comfortable cab services, and unforgettable travel experiences across India.</p>
            <a href="about.php">🔗 Learn More About Us <i class="fa fa-angle-right"></i></a> 
          </aside>
        </div>

        <!-- Quick Links -->
        <div class="col-md-4 col-sm-6">
          <aside class="widget widget_links">
            <h4 class="widget-title">Quick Links</h4>
            <ul>
              <li><a href="index.php">🏠 Home</a></li>
              <li><a href="about.php">ℹ️ About Us</a></li>
              <li><a href="services.php">🎯 Services</a></li>
              <li><a href="cities.php">🗺️ Tour Destinations</a></li>
              <li><a href="gallery.php">📸 Gallery</a></li>
              <li><a href="contact.php">📧 Contact Us</a></li>
            </ul>
          </aside>
        </div>

        <!-- Contact Info -->
        <div class="col-md-4 col-sm-6">
          <aside class="widget widget_search_availability">
            <h4 class="widget-title">Get In Touch</h4>
            
            <h6 class="widget-subtitle">📞 Phone Numbers</h6>
            <p>+91 8053612169<br>+91 8923665169<br>+91 9759427431<br>+91 9058298761</p>

            <h6 class="widget-subtitle">📍 Mathura Office</h6>
            <p>10, BihariLal Plaza<br>Opposite Brijwasi Centrum Hotel<br>New Bus Stand, Mathura-281001</p>

            <h6 class="widget-subtitle">📍 Bharatpur Office</h6>
            <p>Shop 7, Hiradass Pvt Bus Stand<br>Bharatpur-321001</p>

            <h6 class="widget-subtitle">✉️ Email</h6>
            <p><a href="mailto:lambardarr381@gmail.com" style="color: var(--primary-blue);">lambardarr381@gmail.com</a></p>
          </aside>
        </div>
      </div>
    </div>
  </footer>
  <!--footer end-->

  <!-- Copyright Section -->
  <div class="copyright">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-md-6 col-sm-6"> 
          <span>🌐 Follow Us On Social Media</span> 
          <a href="https://www.facebook.com/skytravels.co/" target="_blank" title="Facebook"><i class="fa fa-facebook" style="color: white;"></i></a>
          <a href="https://www.instagram.com/skytravelsafg/?hl=en" target="_blank" title="Instagram"><i class="fa fa-instagram" style="color: white;"></i></a> 
          <a href="https://twitter.com/skytravels3?lang=en" target="_blank" title="Twitter"><i class="fa fa-twitter" style="color: white;"></i></a>
        </div>
        <div class="col-md-6 col-sm-6 text-right"> 
          <span>© LAMBARDAR TOUR AND TRAVELS 2026 | All Rights Reserved</span> 
        </div>
      </div>
    </div>
  </div>
