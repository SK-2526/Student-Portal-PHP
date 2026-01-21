<?php 

define('HOSTNAME','localhost');
define('USERNAME','root');
define('PASSWORD','');
define('DATABASE','crud');

$connect= mysqli_connect(HOSTNAME,USERNAME,PASSWORD,DATABASE);

if (!$connect) {
    die('Not Connected TO DB');
}

?>

