<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login Page dengan Bootstrap & jQuery</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body {
      background: linear-gradient(to right, #dae2f8, #d6a4a4);
      height: 100vh;
    }
    .login-card {
      background-color: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center">

  <div class="login-card">
    <h3 class="text-center mb-4">Login</h3>
    <form id="loginForm">
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" placeholder="Masukkan email">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Masukkan password">
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <div id="message" class="mt-3 text-danger text-center" style="display: none;"></div>
  </div>

  <script>
    $(document).ready(function() {
      $("#loginForm").submit(function(event) {
        event.preventDefault();
        let email = $("#email").val().trim();
        let password = $("#password").val().trim();

        if (email === "" || password === "") {
          $("#message").text("Email dan password tidak boleh kosong!").fadeIn();
        } else {
          $("#message").fadeOut();
          // Simulasi login sukses (nanti bisa diganti AJAX ke backend Laravel)
          alert("Login berhasil! Email: " + email);
        }
      });
    });
  </script>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
