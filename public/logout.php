<?php

require __DIR__ . '/_bootstrap.php';

// zrusim session a poslu uzivatele zpet na login
Auth::logout();

header('Location: login.php');
exit;
