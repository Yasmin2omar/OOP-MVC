<?php
session_start();
class Session{
    public static function set($key,$value){
        $_SESSION[$key]=$value;
    }
    public static function get($key)  {
        if(isset($_SESSION[$key])){
            return $_SESSION[$key];
        }else{
            return false;
        }
    }
    public static function flash($key){
        if(isset($_SESSION[$key])){
            echo $_SESSION[$key];
            unset($_SESSION[$key]);
        }else{
            return false;
        }
    }
    public static function remove($key){
        if(isset($_SESSION[$key])){
            unset($_SESSION[$key]);
        }else{
            return false;
        }
    }
    public static function removeAll(){
        session_unset();
        session_destroy();
    }
    public static function getAll(){
        return $_SESSION;
    }
    public static function have($key){
         if(isset($_SESSION[$key])){
            return true;
        }else{
            return false;
        }
    }
}