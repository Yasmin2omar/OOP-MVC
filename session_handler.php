<?php
require_once("./Session.php");
if(isset($_SERVER['REQUEST_METHOD'])=="POST"){
    if (isset($_POST['key']) && isset($_POST['value'])){
        $key=$_POST['key'];
        $value=$_POST['value'];
    }
    if(isset($_POST['set'])){
        echo Session::set($key,$value);
        header("location: index.php");
        exit;
    }
    elseif(isset($_POST['get'])){
        echo Session::get($key);
    }
    elseif(isset($_POST['flash'])){
        echo Session::flash($key);
    }
    elseif(isset($_POST['remove'])){
        echo Session::remove($key);
        header("location: index.php");
        exit;
    }
    elseif(isset($_POST['showAll'])){
        print_r( Session::getAll());
    }
    elseif(isset($_POST['removeAll'])){
        echo Session::removeAll();
        header("location: index.php");
        exit;
    }    
    elseif(isset($_POST['check'])){
        echo Session::have($key);
        header("location: index.php");
        exit;
    }
    else{
        return false;
    }
}