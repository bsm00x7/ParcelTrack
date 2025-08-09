<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Flash Express - Login</title>
  <?php include 'header.php' ?>
</head>
<style>
  :root {
    --primary-color: #337ab7;
    --secondary-color: #2c699a;
    --accent-color: #5bc0de;
    --light-color: #f8f9fa;
    --text-color: #495057;
    --border-color: #dee2e6;
  }

  body.login-page {
    margin: 0;
    padding: 0;
    height: 100vh;
    overflow: hidden;
    background: var(--light-color);
  }

  .login-wrapper {
    display: flex;
    height: 100vh;
    width: 100vw;
    position: relative;
  }

  .login-illustration {
    display: none;
    width: 55%;
    height: 100vh;
    position: relative;
    overflow: hidden;
    box-shadow: 0 0 40px rgba(0,0,0,0.2);
    clip-path: polygon(0 0, 100% 0, 92% 100%, 0% 100%);
  }

  .login-illustration img {
    position: absolute;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 65% center; /* Adjust position to center the white vehicle */
    image-rendering: -webkit-optimize-contrast; /* Improve image sharpness */
    transform: scale(1.02); /* Slight scale to prevent white edges */
    transition: transform 0.3s ease-out;
    will-change: transform; /* Optimize performance */
    backface-visibility: hidden; /* Prevent pixelation during transform */
  }

  .login-illustration::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(
      to right,
      rgba(51, 122, 183, 0.3),
      rgba(91, 192, 222, 0.1)
    );
    pointer-events: none;
    backdrop-filter: contrast(1.05) brightness(1.02); /* Subtly enhance image */
  }

  @media (min-width: 992px) {
    .login-illustration {
      display: block;
    }
  }

  @media (min-width: 1200px) {
    .login-illustration img {
      object-position: 60% center; /* Further adjust position on larger screens */
    }
  }

  @media (max-width: 991.98px) {
    .login-wrapper {
      flex-direction: column;
    }
    .login-illustration {
      display: none;
    }
  }

  .login-box {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 2rem;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
    position: relative;
    z-index: 1;
  }

  .login-logo {
    margin-bottom: 2.5rem;
    text-align: center;
  }

  .login-logo svg {
    width: 70px;
    height: 70px;
    margin-bottom: 1rem;
    fill: var(--light-color);
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    animation: float 3s ease-in-out infinite;
  }

  .login-logo a {
    color: var(--light-color) !important;
    font-size: 2rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
  }

  .card {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    border: none;
    backdrop-filter: blur(10px);
    width: 100%;
    max-width: 400px;
    transform: translateY(0);
    transition: all 0.3s ease;
  }

  .login-card-body {
    border-radius: 20px;
    padding: 2.5rem;
  }

  .login-box-msg {
    color: var(--text-color);
    margin-bottom: 2rem;
    text-align: center;
    font-size: 1.1rem;
  }

  .input-group {
    margin-bottom: 1.5rem;
    transition: all 0.3s ease;
  }

  .input-group-text {
    background: var(--light-color);
    border-color: var(--border-color);
    color: var(--primary-color);
  }

  .form-control {
    border-color: var(--border-color);
    padding: 0.75rem 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
  }

  .form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(51, 122, 183, 0.15);
  }

  .btn-primary {
    background: var(--primary-color);
    border-color: var(--primary-color);
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    border-radius: 12px;
    font-size: 1rem;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
  }

  .btn-primary:hover {
    background: var(--secondary-color);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(51, 122, 183, 0.3);
  }

  @keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
  }

  .alert {
    border-radius: 12px;
    margin-bottom: 1.5rem;
  }
</style>

<body class="hold-transition login-page">
  <div class="login-wrapper">
    <div class="login-illustration">
      <img src="assets/img/login/delivery-banner.jpg" alt="Modern Delivery Service">
    </div>
    <div class="login-box">
      <div class="login-logo">
        <a href="#">
          <svg viewBox="0 0 24 24" fill="white">
            <path d="M3.5 13.5L8 18V14H14.1716L12.5858 15.5858C12.2107 15.9609 12 16.4696 12 17V23L20.5 13.5L12 4V10H8V6L3.5 13.5Z"/>
          </svg>
          Flash Express
        </a>
      </div>
      <!-- /.login-logo -->
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Sign in to start your session</p>

          <form action="" id="login-form">
            <div class="input-group">
              <input type="email" class="form-control" name="email" placeholder="Email">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-envelope"></span>
                </div>
              </div>
            </div>
            <div class="input-group">
              <input type="password" class="form-control" name="password" placeholder="Password">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-lock"></span>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
              </div>
            </div>
          </form>
        </div>
        <!-- /.login-card-body -->
      </div>
    </div>
  </div>
  <!-- /.login-wrapper -->
  <script>
    $(document).ready(function(){
      window.start_load = function(){
        $('body').prepend('<div id="preloader2"></div>')
      }
      window.end_load = function(){
        $('#preloader2').fadeOut('fast', function() {
            $(this).remove();
          })
      }
      
      $('#login-form').submit(function(e){
        e.preventDefault()
        start_load()
        if($(this).find('.alert-danger').length > 0 )
          $(this).find('.alert-danger').remove();
        $.ajax({
          url:'ajax.php?action=login',
          method:'POST',
          data:$(this).serialize(),
          error:err=>{
            console.log(err)
            end_load();
          },
          success:function(resp){
            if(resp == 1){
              location.href ='index.php?page=home';
            }else if(resp == 2){
              $('#login-form').prepend('<div class="alert alert-danger">Email or password is incorrect.</div>')
              end_load();
            }else{
              $('#login-form').prepend('<div class="alert alert-danger">Login failed due to system error. Please try again.</div>')
              end_load();
            }
          }
        })
      })
    })
  </script>
</body>
</html>
