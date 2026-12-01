<?php

echo "<pre>";

echo "PHP Version: " . PHP_VERSION . "\n";
echo "PHP SAPI: " . PHP_SAPI . "\n";
echo "Loaded php.ini: " . php_ini_loaded_file() . "\n\n";

echo "MySQLi extension: ";
var_dump(extension_loaded('mysqli'));

echo "MySQLi class: ";
var_dump(class_exists('mysqli'));

echo "MySQLi function: ";
var_dump(function_exists('mysqli_init'));

echo "\nPDO MySQL extension: ";
var_dump(extension_loaded('pdo_mysql'));

echo "Available PDO drivers: ";
print_r(PDO::getAvailableDrivers());
