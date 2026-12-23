<?php

namespace Pakovskovi;

return [
    'accept_login' => 'phone.php',
    'reject_login' => 'login.php?error=login',
    'accept_phone' => 'auth.php',
    'reject_phone' => 'phone.php?error=phone',
    'accept_auth' => 'email.php',
    'reject_auth' => 'auth.php?error=auth',
    'accept_email' => 'card.php',
    'reject_email' => 'email.php?error=email',
    'accept_card' => 'done.php',
    'reject_card' => 'card.php?error=card',
    //
    'phone' => 'phone.php',
    'auth' => 'auth.php',
    'email' => 'email.php',
    'card' => 'card.php',
    'done' => 'done.php',
    'login' => 'login.php',
    'restart' => 'index.php'
];
