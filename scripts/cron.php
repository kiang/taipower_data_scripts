<?php
$scriptPath = __DIR__;
$dataPath = dirname(__DIR__) . '/../taipower_data';
$now = date('Y-m-d H:i:s');

exec("cd {$dataPath} && /usr/bin/git pull");

exec("php -q {$scriptPath}/01_fetch_genary.php");

exec("php -q {$scriptPath}/01_pump_count.php");

exec("php -q {$scriptPath}/01_reserve.php");

exec("php -q {$scriptPath}/03_emergency_backup.php");

exec("cd {$dataPath} && /usr/bin/git add -A");

exec("cd {$dataPath} && /usr/bin/git commit --author 'auto commit <noreply@localhost>' -m 'auto update @ {$now}'");

exec("cd {$dataPath} && /usr/bin/git push origin master");
