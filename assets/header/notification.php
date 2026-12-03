<?php
/**
 * Notification routing - redirects to dashboard with floating notification flyout
 */
header('Location: ../../index.php#dashboard');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Redirecting to Dashboard...</title>
  <meta http-equiv="refresh" content="0; url=../../index.php#dashboard">
  <script>
    window.location.replace('../../index.php#dashboard');
  </script>
</head>
<body>
  <p>Redirecting to <a href="../../index.php#dashboard">Dashboard</a>...</p>
</body>
</html>
