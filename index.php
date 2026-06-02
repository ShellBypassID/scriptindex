<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSSN - Penangkapan DPO Siber Y4nz404 (NIRWAN)</title>
    <link rel="icon" href="https://assets.zonalogo.com/government/bssn.go.id/logo-1772761800728-271.png" type="image/x-icon" />
    <link rel="shortcut icon" href="https://assets.zonalogo.com/government/bssn.go.id/logo-1772761800728-271.png" type="image/x-icon" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="description" content="DPO NIRWAN KEJAHATAN SIBER">
    <meta name="keywords" content="DPO, Nirwan, Y4nz404, BROTHEROOD CAPUNG INDONESIA, TRASER SEC TEAM">
    <meta name="author" content="bssn">
    <meta name="copyright" content="Badan Siber Sandi Negara">
    <link rel="canonical" href="<?= htmlspecialchars('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>">
    <!-- Bootstrap 5 CSS + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #ffffff;
            font-family: 'Segoe UI', 'Arial', sans-serif;
            color: #000000;
        }
        .header-border {
            border-bottom: 3px solid #0a4b8a;
        }
        .kemhan-icon {
            width: 40px;
            height: auto;
        }
        .bssn-logo {
            max-height: 100px;
            width: auto;
            display: block;
            margin: 0 auto;
        }
        .bssn-section {
            margin: 1.5rem 0;
            text-align: center;
        }
        .bssn-title {
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 0.5rem;
        }
        .badge-status {
            background-color: #dc3545;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 2rem;
            font-size: 0.8rem;
        }
        .info-block {
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #dee2e6;
        }
        .info-label {
            font-weight: 600;
            color: #0a4b8a;
            min-width: 140px;
            display: inline-block;
        }
        .info-value {
            color: #000000;
            font-weight: normal;
        }
        .pasal-box {
            background: #f8f9fa;
            border-left: 4px solid #0a4b8a;
            padding: 0.8rem;
            margin-bottom: 0.8rem;
        }
        footer {
            border-top: 1px solid #dee2e6;
            color: #6c757d;
        }
        hr {
            background-color: #dee2e6;
        }
        .ip-highlight {
            background: #e9ecef;
            padding: 0.2rem 0.8rem;
            border-radius: 2rem;
            font-family: monospace;
            font-size: 1.1rem;
        }
        .alert-warning-custom {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <!-- Header dengan Icon Kemhan -->
    <div class="header-border pb-3 mb-4 d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="https://www.kemhan.go.id/itjen/wp-content/uploads/2022/01/cropped-Kemhan-new-ico-180x180.png" 
                 alt="Kemhan RI" 
                 class="kemhan-icon"
                 onerror="this.onerror=null; this.src='https://placehold.co/40x40?text=Kemhan';">
            <div>
                <h2 class="fs-5 mb-0 fw-bold">KEMENTERIAN PERTAHANAN REPUBLIK INDONESIA</h2>
                <p class="mb-0 text-secondary" style="font-size: 0.8rem;">DIREKTORAT JENDERAL STRATEGI PERTAHANAN SIBER</p>
            </div>
        </div>
        <div class="mt-2 mt-sm-0">
            <span class="badge-status"><i class="bi bi-exclamation-triangle-fill"></i> DPO PRIORITAS</span>
        </div>
    </div>

    <div class="bssn-section">
        <img src="https://assets.zonalogo.com/government/bssn.go.id/logo-1772761800728-271.png" 
             alt="Logo BSSN" 
             class="bssn-logo"
             onerror="this.onerror=null; this.src='https://placehold.co/200x100?text=BSSN';">
        <div class="bssn-title">
            <h3 class="mb-0">BADAN SIBER DAN SANDI NEGARA</h3>
            <p class="text-secondary">DPO KEJAHATAN WEBSITE PEMERINTAHAN SURABAYA</p>
            <p class="text-secondary">[pemerintahan.surabaya.go.id & medan.pom.go.id]</p>
        </div>
    </div>

    <div class="mb-4">
        <h1 class="fw-bold" style="font-size: 1.8rem;">PENANGKAPAN TERSANGKA SIBER</h1>
        <p class="text-secondary">Nomor: B-112/SIBER/VI/2026 | Tanggal: <?php echo date('d F Y'); ?></p>
        <div class="alert alert-danger bg-white text-dark border-danger">
            <i class="bi bi-crosshair text-danger"></i> <strong>TARGET OPERASI: Y4nz404 (NIRWAN)</strong> - Tersangka peretasan website ilegal (hacking). 
            Tim gabungan <strong>BROTHEROOD CAPUNG INDONESIA</strong> & <strong>TRASER SEC TEAM</strong>.
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <h3> DATA JARINGAN & LOKASI</h3>
            <div class="info-block">
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-diagram-3"></i> IP Address :</span>
                    <span class="info-value ip-highlight"><?php echo htmlspecialchars(getClientIP()); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-building"></i> ISP / AS :</span>
                    <span class="info-value"><?php echo getIspInfo(); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-router-fill"></i> Kode Jaringan :</span>
                    <span class="info-value"><?php echo getNetworkCode(); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-geo-alt-fill"></i> Kota & Negara :</span>
                    <span class="info-value"><?php echo getCityFromIP(); ?>, <?php echo getCountry(); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-crosshair"></i> Koordinat :</span>
                    <span class="info-value"><?php echo getCoordinates(); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-clock"></i> Zona Waktu :</span>
                    <span class="info-value"><?php echo getTimeZoneSimulate(); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-clock"></i> Area :</span>
                    <span class="info-value">Pulau Jawa</span>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h3> BARANG BUKTI DIGITAL</h3>
            <div class="info-block">
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-browser-chrome"></i> User Agent :</span>
                    <span class="info-value small"><?php echo htmlspecialchars(getUserAgentSummary()); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-hdd-stack"></i> Port Terdeteksi :</span>
                    <span class="info-value">443(open), 22(filtered), 8080(closed)</span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-calendar-event"></i> Timestamp :</span>
                    <span class="info-value"><?php echo date('Y-m-d H:i:s e'); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-file-binary"></i> SHA256 Hash :</span>
                    <span class="info-value small"><?php echo hash('sha256', getClientIP() . ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown')); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-wifi"></i> SSID Gateway :</span>
                    <span class="info-value"><?php echo getMockSsid(); ?></span>
                </div>
                <div class="mb-2">
                    <span class="info-label"><i class="bi bi-wifi"></i> Archive/Mirror :</span>
                    <span class="info-value">https://zone-xsec.com/archive/attacker/Y4NZ404</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Dasar Hukum UU ITE - Tanpa Card -->
    <div class="mb-4">
        <h3><i class="bi bi-journal-bookmark-fill text-primary"></i> DASAR HUKUM - UNDANG-UNDANG ITE</h3>
        <p class="text-secondary mb-3">Pasal yang dilanggar oleh tersangka Y4nz404 (NIRWAN) - hacking website / akses ilegal sistem elektronik:</p>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="pasal-box">
                    <strong class="text-primary">Pasal 30 Ayat (3) UU ITE</strong>
                    <p class="small mb-1">Melanggar, menerobos, atau menjebol sistem pengamanan elektronik milik orang lain.</p>
                    <hr class="my-1">
                    <span class="text-danger fw-bold">Ancaman Pidana (Pasal 46 Ayat 3):</span>
                    <div class="fw-bold">Penjara maksimal <span class="text-danger">8 (delapan) TAHUN</span></div>
                    <div>Denda maksimal <span class="text-danger">Rp800.000.000</span></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="pasal-box">
                    <strong class="text-primary">Pasal 30 Ayat (2) UU ITE</strong>
                    <p class="small mb-1">Mengakses sistem elektronik untuk memperoleh informasi/dokumen elektronik.</p>
                    <hr class="my-1">
                    <span class="text-danger fw-bold">Ancaman Pidana (Pasal 46 Ayat 2):</span>
                    <div>Penjara maksimal <span class="text-danger">7 (tujuh) TAHUN</span></div>
                    <div>Denda maksimal <span class="text-danger">Rp700.000.000</span></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="pasal-box">
                    <strong class="text-primary">Pasal 52 UU ITE (Pemberatan)</strong>
                    <p class="small mb-1">Jika peretasan dilakukan terhadap sistem pemerintah / lembaga strategis.</p>
                    <hr class="my-1">
                    <span class="text-danger fw-bold">Pidana ditambah 1/3 (sepertiga):</span>
                    <div>Ancaman maksimal menjadi <span class="text-danger">10-13 tahun penjara</span></div>
                    <div>Denda dapat ditambah hingga <span class="text-danger">Rp1.000.000.000+</span></div>
                </div>
            </div>
        </div>
        <div class="alert alert-light bg-white border mt-3 small text-secondary">
            <i class="bi bi-info-circle-fill text-primary"></i> Sumber: Undang-Undang No. 11 Tahun 2008 tentang Informasi dan Transaksi Elektronik (UU ITE) sebagaimana diubah dengan UU No. 19 Tahun 2016.
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center mt-4 py-3 small">
        <i class="bi bi-c-circle"></i> BADAN SIBER DAN SANDI NEGARA (BSSN) - Operasi Siber Berdaulat
    </footer>
</div>

<?php
function getClientIP() {
    $ip = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($ipList[0]);
    } elseif (!empty($_SERVER['HTTP_X_REAL_IP'])) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function getGeoData() {
    $ip = getClientIP();
    if ($ip == '127.0.0.1' || $ip == '::1' || $ip == '0.0.0.0') {
        return [
            'country' => 'Indonesia',
            'city' => 'Jakarta Pusat',
            'isp' => 'PT. Telekomunikasi Indonesia (Telkom)',
            'as' => 'AS17974',
            'lat' => '-6.2088',
            'lon' => '106.8456',
            'timezone' => 'Asia/Jakarta'
        ];
    }
    $url = "http://ip-api.com/json/{$ip}?fields=status,country,city,isp,org,as,query,lat,lon,zip,timezone";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response && $httpCode == 200) {
        $data = json_decode($response, true);
        if ($data && isset($data['status']) && $data['status'] == 'success') {
            return $data;
        }
    }
    return [
        'country' => 'Indonesia',
        'city' => 'Jakarta Selatan',
        'isp' => 'Cyber Sec Nusantara',
        'as' => 'AS14988',
        'lat' => '-6.2146',
        'lon' => '106.8451',
        'timezone' => 'Asia/Jakarta'
    ];
}

$geo = getGeoData();

function getIspInfo() {
    global $geo;
    $isp = $geo['isp'] ?? 'Tidak terdeteksi';
    $as = $geo['as'] ?? '';
    return $isp . ($as ? " (" . $as . ")" : "");
}
function getNetworkCode() {
    global $geo;
    $as = $geo['as'] ?? '';
    if(preg_match('/AS\d+/', $as, $match)) return $match[0];
    return "AS17974";
}
function getCountry() { global $geo; return $geo['country'] ?? 'Indonesia'; }
function getCityFromIP() { global $geo; return $geo['city'] ?? 'Jakarta'; }
function getCoordinates() { 
    global $geo; 
    return ($geo['lat'] ?? '-6.2000') . ", " . ($geo['lon'] ?? '106.8167'); 
}
function getTimeZoneSimulate() { global $geo; return $geo['timezone'] ?? 'Asia/Jakarta (WIB)'; }
function getMockSsid() {
    $ssids = ['Jaringan_BSSN', 'WiFi_BCI_Secure', 'Hotspot_Publik', 'Gov_Secure_Net'];
    $ip = getClientIP();
    return $ssids[abs(crc32($ip)) % count($ssids)];
}
function getUserAgentSummary() {
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    if(strlen($ua) > 80) $ua = substr($ua, 0, 80) . '...';
    return $ua;
}
?>
</body>
</html>