<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Toggle Teks jQuery + Bootstrap + Animasi</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body {
      background: linear-gradient(to right, #f0f4ff,rgb(6, 53, 114));
    }

    .card-custom {
      background-color: white;
      border-radius: 15px;
      padding: 2rem;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      transition: transform 0.4s ease;
    }

    .card-custom:hover {
      transform: scale(1.02);
    }

    #judul {
      transition: all 0.5s ease-in-out;
      font-family: 'Comic Sans MS', cursive, sans-serif;
    }

    .animate-pop {
      animation: pop 0.4s ease-in-out;
    }

    @keyframes pop {
      0% { transform: scale(1); }
      50% { transform: scale(1.4); }
      100% { transform: scale(1); }
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center" style="height: 100vh;">

  <div class="card-custom text-center">
    <h2 id="judul" class="text-primary mb-4">Halo, Dunia!</h2>
    <button id="ubahTeks" class="btn btn-outline-primary px-4 py-2">Klik Aku!</button>
  </div>

  <script>
    $(document).ready(function() {
      let teksAwal = "Halo, Dunia!";
      let teksGanti = "Teks telah diubah 🎉";
      let sedangDiubah = false;

      $("#ubahTeks").click(function() {
        $("#judul").addClass("animate-pop");

        setTimeout(() => {
          if (sedangDiubah) {
            $("#judul").text(teksAwal)
                       .removeClass("text-success")
                       .addClass("text-primary");
          } else {
            $("#judul").text(teksGanti)
                       .removeClass("text-primary")
                       .addClass("text-success");
          }
          sedangDiubah = !sedangDiubah;
        }, 150);

        setTimeout(() => {
          $("#judul").removeClass("animate-pop");
        }, 500);
      });
    });
  </script>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
