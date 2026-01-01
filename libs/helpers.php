<?php

function assets(string $path):string{
    return site_url('/assets/' . $path);
}

function site_url(string $url = ''){
    return BASE_URL .'/'. $url;
}
function redirect(string $target = BASE_URL) : void{
    header('location:' . $target);
    die();
}
function setErrorAndRedirect(string $message,string $target) : void{
    $_SESSION['error'] = $message;
    redirect(site_url($target));
}