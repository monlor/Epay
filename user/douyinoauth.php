<?php
$nosession=true;
include("../includes/common.php");
if(isset($_GET['code']) && isset($_GET['state'])){
    $state = (string)$_GET['state'];
    if(preg_match('/^\/[a-zA-Z0-9\/._-]+$/', $state) && strpos($state, '..') === false && strpos($state, '//') === false){
        $redirect = $siteurl . ltrim($state, '/') . '?code='.rawurlencode((string)$_GET['code']);
    }else{
        $redirect = $siteurl;
    }
    header('Location: '.$redirect);
    exit;
}