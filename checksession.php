<?php
session_start();
function checkUser(){
    $_SESSION['URI'] ='';

    if($_SESSION['loggedin'] == 1){
        return true;
    }else{
        $_SESSION['URI'] ='/'. $_SERVER['REQUEST_URI'];
        header(('Location:/BNB/login.php'), true, 303);
        exit();
    }
}
function loginStatus(){
    $un = $_SESSION['username'];

    if ($_SESSION['loggedin'] == 1){
        echo "<h3>Logged in as $un</h3>";
    }else {
        echo "<h6>Logged out</h6>";
    }
}
function login($id, $username){
    if ($_SESSION['loggedin'] == 0 and !empty($_SESSION['URI'])) {
        $uri = $_SESSION["URI"];
    }else {
        $_SESSION['URI'] ='/BNB/CurrentBookings.php';
    }
    $_SESSION['loggedin']=1;
    $_SESSION['userid']= $id;
    $_SESSION['username']= $username;
    $_SESSION['URI']= '';
    header('Location:/BNB/CurrentBookings.php', true, 303);
}
function logout(){
    $_SESSION['loggedin']=0;
    $_SESSION['userid']= -1;
    $_SESSION['username']= '';
    $_SESSION['URI']= '';
    header('Location:/BNB/login.php', true, 303);
}
?>