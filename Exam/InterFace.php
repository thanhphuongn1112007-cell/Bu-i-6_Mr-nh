<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Notification</title>
</head>
<body>
  <h1>Notification</h1>

  <form method="POST" action="processing.php">
    <label for="msg">Enter email or SMS</label>
    <input type="text" id="msg" name="msg" value="<?= htmlspecialchars($msg ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <?php if (!empty($loi)): ?>
      <p style="color:red"><?= htmlspecialchars($loi, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <button type="submit">Send</button>
  </form>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: linear-gradient(135deg, #e0e7ff, #f8fafc);
      font-family: Arial, sans-serif;
      color: #1e293b;
    }

    form {
      width: min(100%, 420px);
      padding: 32px;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
    }

    h1 {
      margin: 0 0 24px;
      text-align: center;
      color: #4f46e5;
      font-size: 28px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }

    input {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      font-size: 16px;
      outline: none;
    }

    input:focus {
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    button {
      width: 100%;
      margin-top: 16px;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #4f46e5;
      color: #ffffff;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background: #4338ca;
    }

    p {
      margin: 10px 0 0;
      color: #dc2626;
      font-size: 14px;
    }
  </style>
</body>
</html>