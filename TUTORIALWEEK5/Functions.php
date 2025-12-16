<?php
//create user-defined function
function greetUser($name){
    return "Hello, $name! Welcome to PHP. ";

}

echo greetUser("Sara");

//function with multiple arguments
function calculateArea($length, $width) {
    return $length * $width;
}

echo "Area: " . calculateArea(10, 4);

// Variable Scope
$globalVar = "I am global";
function displayGlobalVar() {
    global $globalVar;
    return $globalVar;
}
 echo displayGlobalVar();

?>