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
</body>
</html>