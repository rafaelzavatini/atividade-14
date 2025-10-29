<?php

function get_pdo() {
    return new PDO('mysql:host=localhost;dbname=farmacia;charset=utf8', 'root', 'root');
}
function get_mysqli() {
    
    return new mysqli('localhost', 'root', 'root', 'farmacia');
}
?>