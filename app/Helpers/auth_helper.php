<?php

if(!function_exists('isLoggedIn')) {

    function isLoggedIn()
    {
        return session()->get('logged_in');
    }

}

if(!function_exists('userRole')) {

    function userRole()
    {
        return session()->get('role');
    }

}

if(!function_exists('username')) {

    function username()
    {
        return session()->get('username');
    }

}

if(!function_exists('userId')) {

    function userId()
    {
        return session()->get('user_id');
    }

}

if(!function_exists('hasRole')) {

    function hasRole($role)
    {
        return userRole() == $role;
    }

}