<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title','Hi')</title>
    <script src="{{ asset('js/script.js') }}"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  </head>

{{-- 
logo    home    about     books  categories   search    (register login , account logout) 

                                    # -> (register login , account logout) search books categories Borrow list history settings   

--}}

<body>
    <header class="header">
      <a href="/home"><img src="/storage/logo.png" alt="logo"></a> 
      
      <div class="nav-links" id="ii">
        <div class="div2" id="ii2" > {{--div2 -> logout   div3 -> login    "{{ Auth::check() ? 'div3' : 'div2' }}" --}}
          
          @if (Auth::check())
            <div class="raw">&#8595;</div>
              <img  src="/storage/profile.png" alt="img">
              <div class="dropdown">
                <a href="/cart">Cart</a>
                <a href="/reservation">Reservations</a>
                <a href="/notifications">Notification</a>
                <a href="/logout">Logout</a>
              </div>
          @else
            <a href="/login">Login</a>
            <a href="/register">Register</a>    
          @endif
        </div>  
        <a href="/home">Home</a>
        <a href="/#">About</a>
        <a href="/books">Books</a>
        <a href="/categories">Categories</a>
        <form class="search_card" action="/search">
          <input type="text" name="search" id="sh" placeholder="Search..." >
          <div>
            <button type="submit" ><img src="/storage/search.png" alt="Search"></button>          
          </div>
        </form>
      </div>
      <span id="menueBtn" class="menu-icon" onclick="toggleMenu()">☰</span>

    </header> 
    <div id="alert-container">
      @if (session('success'))
          <div id="alert-container" class="alert alert-success" style="padding-top: 70px;" role="alert">
            {{ session('success') }}
          </div>
      @endif 
    </div>
    <section class="main">
      
      <div class="container">
        @yield('content')

      </div>
      <section id="lSection" class="left-section">
        @yield('left-section')
      </section>
      
    </section>

      <!-- Site footer -->

 <div class="footer-clean">
  <footer>
    <div class="raw">
        <div class="col-sm-4 col-md-3 item">
            <h3>Services</h3>
            <ul>
                <li><a href="#">Web design</a></li>
                <li><a href="#">Development</a></li>
                <li><a href="#">Hosting</a></li>
                  </ul>
        </div>
        <div class="col-sm-4 col-md-3 item">
            <h3>About</h3>
            <ul>
                <li><a href="#">Company</a></li>
                <li><a href="#">Team</a></li>
                <li><a href="#">Legacy</a></li>
            </ul>
        </div>
        <div class="col-sm-4 col-md-3 item">
            <h3>Careers</h3>
            <ul>
                <li><a href="#">Job openings</a></li>
                <li><a href="#">Employee success</a></li>
                <li><a href="#">Benefits</a></li>
            </ul>
        </div>

      </div>
        </footer>
    </div>












</body>
<script>
  const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
  window.onload = function () {
    intr(isLoggedIn);
    lg = isLoggedIn
    init();
  }
</script>
</html>