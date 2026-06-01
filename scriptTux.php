<?php
$user_prompt = "root@chmod0777:~$ whoami";
$last_prompt = 'root@chmod0777:~$ <a style="color: black;" href="https://github.com/ShellBypassID/scriptindex/blob/main/scriptTux.php">Gotchu!</a>';
function getSystemInfo() {
    $user = get_current_user();
    if (function_exists('exec')) {
        $whoami = exec('whoami 2>/dev/null');
        if (!empty($whoami)) $user = $whoami;
    }
    $host = gethostname();
    $os = php_uname('s') . ' ' . php_uname('r') . ' ' . php_uname('m');
    $kernel = php_uname('r');

    $uptime = 'Unknown';
    if (is_readable('/proc/uptime')) {
        $uptime_seconds = (float) file_get_contents('/proc/uptime');
        $days = floor($uptime_seconds / 86400);
        $hours = floor(($uptime_seconds % 86400) / 3600);
        $minutes = floor(($uptime_seconds % 3600) / 60);
        $uptime = "{$days}d {$hours}h {$minutes}m";
    } elseif (function_exists('exec')) {
        $uptime_str = @exec('uptime -p 2>/dev/null');
        if ($uptime_str) $uptime = str_replace('up ', '', $uptime_str);
    }

    $host_model = 'Generic Host';
    if (is_readable('/sys/class/dmi/id/product_name')) {
        $model = trim(file_get_contents('/sys/class/dmi/id/product_name'));
        if (!empty($model)) $host_model = $model;
    } elseif (function_exists('exec')) {
        $model = @exec('cat /sys/class/dmi/id/product_name 2>/dev/null');
        if ($model) $host_model = $model;
    }

    $cpu = 'Unknown CPU';
    if (is_readable('/proc/cpuinfo')) {
        $cpuinfo = file_get_contents('/proc/cpuinfo');
        if (preg_match('/model name\s*:\s*(.+)/', $cpuinfo, $match)) {
            $cpu = trim($match[1]);
        } elseif (preg_match('/Processor\s*:\s*(.+)/', $cpuinfo, $match)) {
            $cpu = trim($match[1]);
        }
        if (strlen($cpu) > 45) $cpu = substr($cpu, 0, 42) . '...';
    } elseif (function_exists('exec')) {
        $cpu_cmd = @exec("lscpu | grep 'Model name' | cut -d':' -f2 2>/dev/null");
        if ($cpu_cmd) $cpu = trim($cpu_cmd);
    }

    $mem_total = 0;
    $mem_used = 0;
    if (is_readable('/proc/meminfo')) {
        $meminfo = file_get_contents('/proc/meminfo');
        preg_match('/MemTotal:\s+(\d+)/', $meminfo, $total_match);
        preg_match('/MemAvailable:\s+(\d+)/', $meminfo, $avail_match);
        if (!empty($total_match) && !empty($avail_match)) {
            $mem_total = round($total_match[1] / 1024);
            $mem_avail = round($avail_match[1] / 1024);
            $mem_used = $mem_total - $mem_avail;
        }
    } elseif (function_exists('exec')) {
        $free = @exec("free -m | grep 'Mem:' | awk '{print $2, $3}' 2>/dev/null");
        if ($free) {
            list($total, $used) = explode(' ', $free);
            $mem_total = (int)$total;
            $mem_used = (int)$used;
        }
    }

    return [
        'os' => $os,
        'kernel' => $kernel,
        'uptime' => $uptime,
        'host_model' => $host_model,
        'cpu' => $cpu,
        'mem_total' => $mem_total,
        'mem_used' => $mem_used,
    ];
}

$info = getSystemInfo();
if ($info['mem_total'] > 0) {
    $memory_str = "{$info['mem_used']}MiB / {$info['mem_total']}MiB";
} else {
    $memory_str = "N/A";
}

$ascii_art = [
   '   .--.          ',
   '  |o_o |         ',
   '  |:_/ |         ',
   ' //   \\ \\        ',
   '(|     | )       ',
   '/\'\\_   _/`\\      ',
   '\\___)=(___/      '
];

$info_lines = [
    "ribelcyberteam@gmail.com",
    "-------------------",
    "OS: " . $info['os'],
    "Host: " . $info['host_model'],
    "Kernel: " . $info['kernel'],
    "Uptime: " . $info['uptime'],
    "Shell: php-cli",
    "CPU: " . $info['cpu'],
    "Memory: " . $memory_str,
    "ID: uid=0(root) gid=0(root) groups=0(root)" 
];

$max_ascii_len = 18;
$output_lines = [];
$line_count = max(count($ascii_art), count($info_lines));
for ($i = 0; $i < $line_count; $i++) {
    $left = isset($ascii_art[$i]) ? $ascii_art[$i] : str_repeat(' ', $max_ascii_len);
    $right = isset($info_lines[$i]) ? $info_lines[$i] : '';
    $left_padded = str_pad($left, $max_ascii_len);
    $output_lines[] = $left_padded . '   ' . $right;
}
$info_block = implode("\n", $output_lines);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Hacked By chmod0777 | RibelCyberTeam</title>
    <link rel="icon" href="https://backlinkku.id/images/icon/kurakura.ico" type="image/x-icon" />
    <link rel="shortcut icon" href="https://backlinkku.id/images/icon/kurakura.ico" type="image/x-icon" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="description" content="Access??? XD">
    <meta name="keywords" content="Hacked, chmod0777, RibelCyberTeam, Hacked By chmod0777, Hacked By RibelCyberTeam">
    <meta name="author" content="chmod0777">
    <meta name="copyright" content="RibelCyberTeam, 2017">
    <link rel="canonical" href="<?= htmlspecialchars('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>">
    <style>
        body {
            background-color: white;
            color: black;
            font-family: 'Courier New', Courier, monospace;
            padding: 30px 20px;
            margin: 0;
            line-height: 1.4;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .chmod0777-line, .gotchu-cmd {
            font-size: 14px;
            margin-bottom: 20px;
        }
        .gotchu-cmd {
            margin-top: 30px;
        }
        .info-RibelCyberTeam-block {
            font-size: 14px;
            margin: 20px 0;
            white-space: pre;
            overflow-x: auto;
            font-family: 'Courier New', Courier, monospace;
        }
        @media (max-width: 700px) {
            .info-RibelCyberTeam-block {
                white-space: pre-wrap;
                font-size: 12px;
            }
            body {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="chmod0777-line"><?php echo htmlspecialchars($user_prompt); ?></div>
    <div class="info-RibelCyberTeam-block"><?php echo htmlspecialchars($info_block); ?></div>
    <div class="gotchu-cmd"><?php echo $last_prompt; ?></div>
</div>
</body>
</html>
