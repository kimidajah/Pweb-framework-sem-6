<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Chatbot Sederhana</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body {
      background: linear-gradient(to right, #dceefb, #f1f5fc);
      height: 100vh;
    }

    .chat-container {
      max-width: 600px;
      margin: auto;
      background-color: white;
      padding: 1.5rem;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      height: 80vh;
      display: flex;
      flex-direction: column;
    }

    .chat-box {
      flex-grow: 1;
      overflow-y: auto;
      margin-bottom: 1rem;
    }

    .chat-bubble {
      padding: 10px 15px;
      margin: 5px 0;
      border-radius: 15px;
      max-width: 75%;
      word-wrap: break-word;
    }

    .user {
      background-color: #d1e7dd;
      align-self: flex-end;
    }

    .bot {
      background-color: #e2e3e5;
      align-self: flex-start;
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center">

  <div class="chat-container">
    <div id="chatBox" class="chat-box d-flex flex-column"></div>

    <form id="chatForm" class="input-group">
      <input type="text" id="userInput" class="form-control" placeholder="Ketik pesan..." required>
      <button type="submit" class="btn btn-primary">Kirim</button>
    </form>
  </div>

  <script>
    const botResponses = {
      "halo": "Hai juga! Ada yang bisa aku bantu?",
      "siapa kamu": "Aku chatbot sederhana buatan jQuery 😄",
      "terima kasih": "Sama-sama ya!",
      "default": "Maaf, aku belum paham maksudnya..."
    };

    function getBotReply(message) {
      let msg = message.toLowerCase();
      return botResponses[msg] || botResponses["default"];
    }

    $(document).ready(function() {
      $("#chatForm").submit(function(e) {
        e.preventDefault();
        const userText = $("#userInput").val().trim();
        if (userText === "") return;

        $("#chatBox").append(`<div class='chat-bubble user'>${userText}</div>`);
        $("#userInput").val("");
        
        setTimeout(() => {
          const botReply = getBotReply(userText);
          $("#chatBox").append(`<div class='chat-bubble bot'>${botReply}</div>`);
          $("#chatBox").scrollTop($("#chatBox")[0].scrollHeight);
        }, 500);
      });
    });
  </script>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
