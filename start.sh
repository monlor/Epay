#!/bin/bash

set -e

php -r '
$dbconfig = [
    "host" => getenv("DB_HOST") ?: "",
    "port" => intval(getenv("DB_PORT") ?: 3306),
    "user" => getenv("DB_USERNAME") ?: "",
    "pwd" => getenv("DB_PASSWORD") ?: "",
    "dbname" => getenv("DB_DATABASE") ?: "",
    "dbqz" => "pay",
];
file_put_contents("/var/www/html/config.php", "<?php\n/*数据库配置*/\n\$dbconfig=" . var_export($dbconfig, true) . ";\n");
'

LOCK_FILE=/var/www/html/install/install.lock

if [ -n "${DB_HOST}" ] && [ -n "${DB_USERNAME}" ]; then
    if php -r '
try {
    $pdo = new PDO(
        "mysql:host=" . getenv("DB_HOST") . ";port=" . (getenv("DB_PORT") ?: 3306) . ";dbname=" . getenv("DB_DATABASE"),
        getenv("DB_USERNAME"), getenv("DB_PASSWORD"),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]
    );
    $pdo->query("SELECT 1 FROM pay_config LIMIT 1");
    exit(0);
} catch (Exception $e) { exit(1); }
' > /dev/null 2>&1; then
        echo "检测到已安装，写入安装锁"
        echo "installed" > "$LOCK_FILE"
    fi
fi

chown -R www-data:www-data /var/www/html

exec /usr/bin/supervisord -n -c /etc/supervisor/supervisord.conf
