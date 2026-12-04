<?php
include("./inc.php");
@header('Content-Type: application/json; charset=UTF-8');

if(!checkRefererHost())exit('{"code":403}');

$biz_no = trim((string)($_POST['n'] ?? ''));
$time = trim((string)($_POST['t'] ?? ''));
$sign = trim((string)($_POST['s'] ?? ''));
$openid = isset($_SESSION['red_openid'][$biz_no]) ? trim((string)$_SESSION['red_openid'][$biz_no]) : '';
if(empty($biz_no) || empty($time) || empty($sign) || empty($openid)) showerrorjson('参数错误');
if(!hash_equals(md5(SYS_KEY.$biz_no.$time.SYS_KEY), $sign)) showerrorjson('签名错误');
if($time < time() - 86400) showerrorjson('红包已过期');

$result = \lib\Transfer::red_receive($biz_no, $openid);
if($result['code'] == 0){
    $result['redirect_url'] = './red.php?do=success&n='.$biz_no.'&t='.$time.'&s='.$sign;
}
exit(json_encode($result));