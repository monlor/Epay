<?php
$clientip=real_ip($conf['ip_type']?$conf['ip_type']:0);

if(isset($_COOKIE["admin_token"]))
{
	$token=authcode(daddslashes($_COOKIE['admin_token']), 'DECODE', SYS_KEY);
	$parts = is_string($token) ? explode("\t", $token) : [];
	if(count($parts) === 3){
		list($user, $sid, $expiretime) = $parts;
		$session=md5($conf['admin_user'].$conf['admin_pwd'].$password_hash);
		if(is_string($sid) && hash_equals($session, $sid) && intval($expiretime)>time()) {
			$islogin=1;
		}
	}
}
if(isset($_COOKIE["user_token"]))
{
	$token=authcode(daddslashes($_COOKIE['user_token']), 'DECODE', SYS_KEY);
	$parts = is_string($token) ? explode("\t", $token) : [];
	if(count($parts) === 3){
		list($uid, $sid, $expiretime) = $parts;
		$uid = intval($uid);
		$userrow=$DB->getRow("SELECT * FROM pre_user WHERE uid=:uid limit 1", [':uid'=>$uid]);
		if($userrow){
			$session=md5($userrow['uid'].$userrow['key'].$password_hash);
			if(is_string($sid) && hash_equals($session, $sid) && intval($expiretime)>time()) {
				$islogin2=1;
			}
		}
	}
}
?>