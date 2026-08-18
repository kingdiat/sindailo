<?php
/*
function base58_encode($hex) {
    $alphabet = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
    $dec = gmp_init($hex, 16);
    $encoded = '';
    while (gmp_cmp($dec, 0) > 0) {
        list($dec, $rem) = gmp_div_qr($dec, 58);
        $encoded = $alphabet[gmp_intval($rem)] . $encoded;
    }

    // 加入前置的 0（代表前綴是 0x00）以符合 Base58Check
    foreach (str_split($hex, 2) as $byte) {
        if ($byte === '00') {
            $encoded = '1' . $encoded;
        } else {
            break;
        }
    }

    return $encoded;
}
*/

$cookie_name = "sindailo";
$privateKey = random_bytes(8);
$hexPriv = bin2hex($privateKey);
$prefix = '80';
$compressed = true;

$data = $prefix . $hexPriv . ($compressed ? '01': '');
$checksum = substr(hash('sha256', hex2bin(hash('sha256', hex2bin($data)))), 0, 8);
$wifHex = $data . $checksum;
echo $hexPriv;
//$wif = base58_encode($wifHex);
//echo "WIF: " . $wif . "\n";

$cookie_value = $hexPriv;
setcookie($cookie_name, $cookie_value, time() + 600, "/");
 
