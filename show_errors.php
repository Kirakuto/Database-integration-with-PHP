<?php

$errors = [];

if(isset($_SESSION["errors"])){
    $errors = $_SESSION["errors"];
    unset($_SESSION["errors"]);
    if(count($errors) != 0){
        echo "<div>";
        foreach ($errors as $error) {
            echo "$error<br>";
        }
        echo "</div>";
    }
}