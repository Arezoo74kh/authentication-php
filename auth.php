<?php
require "bootstrap/init.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $action = $_GET['action'];
    $params = $_POST;
    if($action == 'register'){
        if(empty($params['name']) || empty($params['email']) || empty($params['phone'])){
            setErrorAndRedirect('All input feilds required!','auth.php?action=register');
        }
        if(!filter_var($params['email'],FILTER_VALIDATE_EMAIL)){
            setErrorAndRedirect('Enter the valid email address!','auth.php?action=register');
        }
        if(!preg_match('/^(\\+98|0)9\\d{9}$/', $params['phone'])) {
            setErrorAndRedirect('Enter the valid phone number!','auth.php?action=register');   
        }
        if(isUserExists($params['email'],$params['phone'])){
            setErrorAndRedirect('User exists with this data!','auth.php?action=register');
        }
        if(createUser($params)){
            $_SESSION['email'] = $params['email'];
            redirect('auth.php?action=verify');
        }
    }
}

if(isset($_GET['action']) && $_GET['action'] == 'verify' && !empty( $_SESSION['email'] )){
    if(!isUserExists($_SESSION['email'])){
        setErrorAndRedirect('User not exists with this data!','auth.php?action=login');
    }
    if(isset($_SESSION['hash']) && isAliveToken($_SESSION['hash'])){
        sendTokenByMail($_SESSION['email'],findTokenByHash($_SESSION['hash'])->token);
    }else{
        $tokenResult = createLoginToken();
        sendTokenByMail($_SESSION['email'],$tokenResult['token']);
        $_SESSION['hash'] = $tokenResult['hash'];
    }
    include "tpl/verify-tpl.php";
}else{
    if(isset($_GET['action']) && $_GET['action'] == 'register'){
        include "tpl/register-tpl.php";
    }else{
        include "tpl/login-tpl.php";
    }
}



