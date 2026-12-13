<?php
require 'fonksiyonlar.php';

$_SESSION = [];
session_destroy();
yonlendir('giris.php');
