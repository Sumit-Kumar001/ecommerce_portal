<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <title>E Commerce</title> -->
     <title>@yield('title', 'Default Title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

  </head>
  <body>
    <nav class="navbar navbar-expand-lg theme-navbar navbar-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">E Commerce</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarScroll">
          <!-- Search -->
          <form class="d-flex ms-auto my-2 my-lg-0" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
            <button class="btn btn-light" type="submit">Search</button>
          </form>
          
          <!-- Right Side Links -->
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
            <li class="nav-item mx-2">
              <a href="#" class="nav-link text-light">Become a Seller</a>
            </li>
            <li class="nav-item mx-1">
              <a href="#" class="btn theme-green-btn btn-sm"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
            </li>
            <li class="nav-item mx-1">
              <a href="/login" class="btn theme-orange-btn btn-sm"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
            </li>
            <li class="nav-item mx-1">
             <a href="/register" class="btn btn-danger btn-sm"><i class="fa-solid fa-right-to-bracket me-1"></i> Register</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>