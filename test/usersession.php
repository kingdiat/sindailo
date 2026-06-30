<?php
  $lifetime = 600;
  session_set_cookie_params([
    'lifetime' => $lifetime,
    'path' => '/',
    'domain' => '',
    'secure' => true,
    'httponly' => true, 
    'samesite' => 'Lax'
  ]);

  session_start();
  if (!isset($_SESSION['visitor_id'])) {
    $_SESSION['visitor_id'] = uniqid('visitor_', true);
    echo 'Welcome , your id: ' . $_SESSION['visitor_id'];
  }
  else {
    echo 'welcome backup, your id: ' . $_SESSION['visitor_id'];
  }
  ?>
