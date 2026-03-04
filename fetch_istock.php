<?php
$urls = [
    "https://www.istockphoto.com/photo/financial-advisor-with-clients-gm1305434549-399839943",
    "https://www.istockphoto.com/photo/woman-working-at-office-using-laptop-and-checking-paper-bill-gm1433282791-475253896",
    "https://www.istockphoto.com/photo/online-payment-mans-hands-holding-a-credit-card-and-using-smart-phone-for-online-gm1340253342-420286390"
];

foreach ($urls as $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36");
    $html = curl_exec($ch);
    curl_close($ch);

    if ($html && preg_match('/property="og:image"\s+content="(.*?)"/i', $html, $matches)) {
        echo $matches[1] . "\n";
    } else {
        echo "Failed to fetch or parse $url\n";
    }
}
