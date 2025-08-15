<?php
// File: generate_password.php

$plainPassword = 'admin123';
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

echo "Password hash untuk '$plainPassword' adalah:<br> - generate_password.php:7";
echo $hash;
