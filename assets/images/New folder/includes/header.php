<style>
  :root {
    --primary-red: #ec2128;
    --primary-blue: #03adee;
  }
  
  header#header_wrapper {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }
  
  .header_top {
    background: linear-gradient(135deg, var(--primary-red) 0%, #c91020 100%);
    padding: 12px 0;
    border-bottom: 3px solid var(--primary-blue);
  }
  
  .header_top p {
    margin: 0;
    color: white;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.5px;
  }
  
  .header_top i {
    color: var(--primary-blue);
    margin-right: 8px;
    font-size: 16px;
  }
  
  .header_top span {
    color: #f0f0f0;
  }
  
  .header_bottom {
    background: white;
    padding: 15px 0;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
  }
  
  .travel_logo img {
    height: 50px;
    transition: transform 0.3s ease;
  }
  
  .travel_logo a:hover img {
    transform: scale(1.05);
  }
  
  .main_menu ul {
    list-style: none;
    display: flex;
    justify-content: flex-end;
    gap: 0;
    margin: 0;
    padding: 0;
  }
  
  .main_menu .nav-item {
    position: relative;
  }
  
  .main_menu .nav-item > a {
    display: block;
    padding: 18px 22px;
    color: #333;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    text-transform: capitalize;
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
    white-space: nowrap;
  }
  
  .main_menu .nav-item > a:hover {
    background: linear-gradient(to bottom, rgba(236, 33, 40, 0.1), transparent);
    color: var(--primary-red);
    border-bottom-color: var(--primary-red);
  }
  
  .main_menu .nav-item.active > a {
    color: var(--primary-red);
    border-bottom-color: var(--primary-red);
  }
</style>

<header id="header_wrapper">
    <!-- Top Header with Contact Info -->
    <div class="header_top">
      <div class="container-fluid">
        <div class="row align-items-center">	
          <div class="col-12">
            <p><i class="fa fa-phone"></i><span>📞 +91 8053612169 | +91 8923665169 | +91 9759427431 | +91 9058298761</span></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Header with Logo & Navigation -->
    <div class="header_bottom">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-md-3 col-sm-4 col-6">
            <div class="travel_logo">
				<a href="index.php"><img src="assets/media/logos/logo1.png" alt="Lambardar Tours Logo" /></a> 
			</div>
          </div>
          <div class="col-md-9 col-sm-8 col-6 text-right"> 
            <a href="javascript:;" class="menu-toggle"></a>
            <div class="main_menu">
              <ul>
                <li class="nav-item"><a href="index.php">Home</a></li>
				<li class="nav-item"><a href="about.php">About Us</a></li>
                <li class="nav-item"><a href="services.php">Services</a></li>
                <li class="nav-item"><a href="cities.php">Tour Destinations</a></li>
				<li class="nav-item"><a href="gallery.php">Gallery</a></li>
				<li class="nav-item"><a href="contact.php">Contact Us</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
