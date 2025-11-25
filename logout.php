<?php

require 'helper.php';

session_unset();
session_destroy();

session_start();
$_SESSION['berhasil'] = 'Anda Berhasil Logout';
redirectUrl();
