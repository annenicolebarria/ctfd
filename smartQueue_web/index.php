<?php
session_start();
include("phpscripts/database-connection.php");
include("phpscripts/check-login.php");
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>QuickServe</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
  <main class="secRegistration">
    <div class="secRegistration__inner">
      <form id="loginForm">
        <div class="row mb-3">
          <div class="col">
            <div class="secRegistration__logo">
              <img src="assets/images/logo.png" alt="STI Logo">
            </div>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col">
            <div class="form-floating">
              <input type="email" class="form-control" id="loginEmail" placeholder="name@example.com"
                autocomplete="off">
              <label for="loginEmail">Email address</label>
            </div>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col">
            <div class="form-floating">
              <input type="password" class="form-control" id="loginPassword" placeholder="Password" autocomplete="off">
              <label for="loginPassword">Password</label>
            </div>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col">
            <div class="secRegistration__button">
              <button class="btn btn-warning w-100 mb-3" type="submit">Login</button>
              <button class="btn btn-primary w-100" type="button" data-bs-toggle="modal"
                data-bs-target="#modalSignup">Signup</button>
            </div>
          </div>
        </div>
        <div class="row text-center">
          <div class="col">
            <a href="#" class="forget-password text-primary text-decoration-none">Forgot Password?</a>
          </div>
        </div>
      </form>
    </div>
  </main>
  <!-- Modal Signup -->
  <div class="modal fade" id="modalSignup" tabindex="-1" aria-labelledby="modalSignup" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h1 class="modal-title fs-5">Signup Form</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="signupForm">
            <div class="row mb-3">
              <div class="col">
                <div class="form-floating">
                  <input type="text" class="form-control" id="fName" placeholder="First Name" autocomplete="off">
                  <label for="fName">First Name</label>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col">
                <div class="form-floating">
                  <input type="text" class="form-control" id="lName" placeholder="Last Name" autocomplete="off">
                  <label for="lName">Last Name</label>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col">
                <div class="form-floating">
                  <input type="email" class="form-control" id="email" placeholder="name@example.com" autocomplete="off">
                  <label for="email">Email address</label>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col">
                <div class="form-floating">
                  <input type="password" class="form-control" id="password" placeholder="Password">
                  <label for="password">Password</label>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col">
                <div class="secRegistration__button">
                  <button class="btn btn-primary w-100 mb-3" type="submit">Create Account</button>
                </div>
              </div>
            </div>
            <div class="row text-center">
              <div class="col">
                <a href="#" class="forget-password text-primary text-decoration-none">Forgot Password?</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- JQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>
  <script src="assets/js/registration.js"></script>
</body>

</html>