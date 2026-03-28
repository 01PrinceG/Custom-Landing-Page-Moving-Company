<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Success - Moving Quotes</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #4CAF50, #2E7D32);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .card {
      background: #fff;
      color: #333;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      text-align: center;
      max-width: 500px;
      animation: fadeInUp 0.8s ease-out;
    }
    .card h1 {
      color: #4CAF50;
      margin-bottom: 20px;
      font-size: 2.2em;
    }
    .card p {
      font-size: 1.1em;
      margin-bottom: 30px;
    }
    .card a {
      display: inline-block;
      padding: 12px 24px;
      background: #4CAF50;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .card a:hover {
      background: #388E3C;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>🎉 Success!</h1>
    <p>Your request has been submitted successfully. Our team will reach out with your discounted moving quotes shortly.</p>
    <a href="/moving/">Back to Home</a>
  </div>
</body>
</html>
