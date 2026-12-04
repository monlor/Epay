<?php
/**
 * 支付插件页面
**/
include("../includes/common.php");
$title='支付插件页面';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
  <div class="container" style="padding-top:70px;">
    <div class="col-xs-12 col-sm-10 col-lg-8 center-block" style="float: none;">
<?php
$channelid = isset($_GET['channel'])?intval($_GET['channel']):0;
$func = isset($_GET['func'])?trim((string)$_GET['func']):'';
if($channelid == 0 || empty($func) || !preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $func)) showmsg('参数错误',3);
$blockedFuncs = ['submit','mapi','notify','return','webhook','refund','refund_combine','close','close_combine','transfer','transfer_query','transfer_cancel','transfer_proof','balance_query','settle'];
if(in_array(strtolower($func), $blockedFuncs, true)) showmsg('不支持的插件方法',3);
$channel = \lib\Channel::get($channelid);
if(!$channel) showmsg('当前支付通道不存在',3);

try{
    \lib\Plugin::loadForAdmin($func);
}catch(Exception $e){
    showmsg(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'),3);
}
?>
 </div>
</div>