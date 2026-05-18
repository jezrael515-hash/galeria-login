<?php
require_once __DIR__ . '/classes/Auth.php';
Auth::logout();
redirect('login.php');
