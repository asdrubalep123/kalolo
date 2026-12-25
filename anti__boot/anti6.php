<?php
$c28dd9c = $_SERVER['REMOTE_ADDR'];
$c97e57ec = array();
if (in_array($c28dd9c, $c97e57ec)) {
    die(header('Location: https://www.google.com/'));
} else {
    foreach ($c97e57ec as $a4ade) {
        if (preg_match('/' . $a4ade . '/', $c28dd9c)) {
            header('Location: https://www.google.com/');
            echo("<h1>404 Not Found</h1>The page that you have requested could not be found.");
        }
    }
}
?>
