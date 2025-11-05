<?php
declare(strict_types=1);



define('ENCRYPTION_KEY_3DES', 'mysecretkey1234567890123456'); 


define('ENCRYPTION_KEY_CHACHA20', 'mysecretkey123456789012345678901234'); 


define('IV_3DES', '12345678'); 






function encrypt3DES(string $data): string {
    if (empty($data)) {
        return '';
    }
    
    
    $padded = $data;
    $blockSize = 8;
    $pad = $blockSize - (strlen($padded) % $blockSize);
    $padded .= str_repeat(chr($pad), $pad);
    
    $encrypted = openssl_encrypt(
        $padded,
        'DES-EDE3-CBC',
        ENCRYPTION_KEY_3DES,
        OPENSSL_RAW_DATA,
        IV_3DES
    );
    
    if ($encrypted === false) {
        throw new Exception('3DES encryption failed');
    }
    
    return base64_encode($encrypted);
}






function decrypt3DES(string $encryptedData): string {
    if (empty($encryptedData)) {
        return '';
    }
    
    $data = base64_decode($encryptedData, true);
    if ($data === false) {
        throw new Exception('Invalid base64 data');
    }
    
    $decrypted = openssl_decrypt(
        $data,
        'DES-EDE3-CBC',
        ENCRYPTION_KEY_3DES,
        OPENSSL_RAW_DATA,
        IV_3DES
    );
    
    if ($decrypted === false) {
        throw new Exception('3DES decryption failed');
    }
    
    
    $pad = ord($decrypted[strlen($decrypted) - 1]);
    return substr($decrypted, 0, -$pad);
}







function rc4(string $key, string $data): string {
    $s = range(0, 255);
    $j = 0;
    $keyLength = strlen($key);
    for ($i = 0; $i < 256; $i++) {
        $j = ($j + $s[$i] + ord($key[$i % $keyLength])) % 256;
        $tmp = $s[$i];
        $s[$i] = $s[$j];
        $s[$j] = $tmp;
    }
    $i = 0; $j = 0; $res = '';
    $len = strlen($data);
    for ($n = 0; $n < $len; $n++) {
        $i = ($i + 1) % 256;
        $j = ($j + $s[$i]) % 256;
        $tmp = $s[$i];
        $s[$i] = $s[$j];
        $s[$j] = $tmp;
        $k = $s[($s[$i] + $s[$j]) % 256];
        $res .= chr(ord($data[$n]) ^ $k);
    }
    return $res;
}




function caesarShiftBytes(string $data, int $shift): string {
    $shift = $shift % 256; if ($shift < 0) { $shift += 256; }
    $out = '';
    $len = strlen($data);
    for ($i = 0; $i < $len; $i++) {
        $out .= chr((ord($data[$i]) + $shift) % 256);
    }
    return $out;
}




function deriveCaesarShift(string $key): int {
    return (int)(crc32($key) % 256);
}




function encryptSuperCaesarRc4(string $plaintext, string $key): string {
    if ($plaintext === '') { return ''; }
    $shift = deriveCaesarShift($key);
    $afterCaesar = caesarShiftBytes($plaintext, $shift);
    $afterRc4 = rc4($key, $afterCaesar);
    return base64_encode($afterRc4);
}




function decryptSuperCaesarRc4(string $cipherB64, string $key): string {
    if ($cipherB64 === '') { return ''; }
    $raw = base64_decode($cipherB64, true);
    if ($raw === false) { throw new Exception('Invalid base64 for super cipher'); }
    $afterRc4 = rc4($key, $raw);
    $shift = deriveCaesarShift($key);
    
    return caesarShiftBytes($afterRc4, 256 - $shift);
}






function extractLsbFromPng(string $filePath): string
{
    if (!extension_loaded('gd') || !function_exists('imagecreatefrompng')) {
        throw new Exception('GD extension not available');
    }
    if (!is_file($filePath)) {
        throw new Exception('File not found');
    }
    $im = @imagecreatefrompng($filePath);
    if (!$im) {
        throw new Exception('Unable to open PNG');
    }
    
    if (function_exists('imageistruecolor') && !imageistruecolor($im)) {
        if (function_exists('imagepalettetotruecolor')) {
            @imagepalettetotruecolor($im);
        } else {
            $w = imagesx($im); $h = imagesy($im);
            $tmp = imagecreatetruecolor($w, $h);
            imagealphablending($tmp, false);
            imagesavealpha($tmp, true);
            imagecopy($tmp, $im, 0, 0, 0, 0, $w, $h);
            imagedestroy($im);
            $im = $tmp;
        }
    }
    $w = imagesx($im);
    $h = imagesy($im);
    $bits = '';
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgb = imagecolorat($im, $x, $y);
            $b = $rgb & 0xFF;
            $bits .= ($b & 1) ? '1' : '0';
        }
    }
    
    if (strlen($bits) < 16) {
        imagedestroy($im);
        throw new Exception('Corrupted stego data');
    }
    $len = bindec(substr($bits, 0, 16));
    $expectedBits = 16 + $len * 8;
    if (strlen($bits) < $expectedBits) {
        imagedestroy($im);
        throw new Exception('Incomplete stego payload');
    }
    $payloadBits = substr($bits, 16, $len * 8);
    imagedestroy($im);
    $out = '';
    for ($i = 0; $i < $len; $i++) {
        $byte = substr($payloadBits, $i * 8, 8);
        $out .= chr(bindec($byte));
    }
    return $out;
}







function encryptFileChaCha20(string $filePath, string $outputPath): bool {
    if (!file_exists($filePath)) {
        throw new Exception('File tidak ditemukan: ' . $filePath);
    }
    
    $fileContent = file_get_contents($filePath);
    if ($fileContent === false) {
        throw new Exception('Gagal membaca file');
    }
    
    
    $nonce = random_bytes(12);
    
    
    $encrypted = openssl_encrypt(
        $fileContent,
        'ChaCha20-Poly1305',
        ENCRYPTION_KEY_CHACHA20,
        OPENSSL_RAW_DATA,
        $nonce,
        $tag
    );
    
    if ($encrypted === false) {
        throw new Exception('ChaCha20 encryption failed');
    }
    
    
    $result = $nonce . $tag . $encrypted;
    
    return file_put_contents($outputPath, $result) !== false;
}







function decryptFileChaCha20(string $encryptedFilePath, string $outputPath): bool {
    if (!file_exists($encryptedFilePath)) {
        throw new Exception('File tidak ditemukan: ' . $encryptedFilePath);
    }
    
    $encryptedData = file_get_contents($encryptedFilePath);
    if ($encryptedData === false) {
        throw new Exception('Gagal membaca file terenkripsi');
    }
    
    
    $nonce = substr($encryptedData, 0, 12);
    $tag = substr($encryptedData, 12, 16);
    $encrypted = substr($encryptedData, 28);
    
    
    $decrypted = openssl_decrypt(
        $encrypted,
        'ChaCha20-Poly1305',
        ENCRYPTION_KEY_CHACHA20,
        OPENSSL_RAW_DATA,
        $nonce,
        $tag
    );
    
    if ($decrypted === false) {
        throw new Exception('ChaCha20 decryption failed');
    }
    
    return file_put_contents($outputPath, $decrypted) !== false;
}






function embedLsbToPngBlueAlpha(string $srcPath, string $outPath, string $payload): bool
{
    if (!extension_loaded('gd') || !function_exists('imagecreatefrompng')) {
        throw new Exception('GD extension not available');
    }
    $src = @imagecreatefrompng($srcPath);
    if (!$src) { throw new Exception('Unable to open PNG'); }

    if (function_exists('imageistruecolor') && !imageistruecolor($src)) {
        if (function_exists('imagepalettetotruecolor')) { @imagepalettetotruecolor($src); }
        else {
            $w = imagesx($src); $h = imagesy($src);
            $tmp = imagecreatetruecolor($w, $h);
            imagealphablending($tmp, false);
            imagesavealpha($tmp, true);
            imagecopy($tmp, $src, 0, 0, 0, 0, $w, $h);
            imagedestroy($src);
            $src = $tmp;
        }
    }
    imagealphablending($src, false);
    imagesavealpha($src, true);

    $w = imagesx($src); $h = imagesy($src);

    
    $len = strlen($payload);
    $bits = str_pad(decbin($len), 16, '0', STR_PAD_LEFT);
    for ($i = 0; $i < $len; $i++) {
        $bits .= str_pad(decbin(ord($payload[$i])), 8, '0', STR_PAD_LEFT);
    }

    $capacityBits = $w * $h * 2; 
    if (strlen($bits) > $capacityBits) {
        imagedestroy($src);
        throw new Exception('Image capacity too small for payload (blue+alpha).');
    }

    $idx = 0; $total = strlen($bits);
    for ($y = 0; $y < $h && $idx < $total; $y++) {
        for ($x = 0; $x < $w && $idx < $total; $x++) {
            $rgb = imagecolorat($src, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            $a = ($rgb & 0x7F000000) >> 24; if ($a < 0) { $a = 0; }

            
            if ($idx < $total) { $bitB = ($bits[$idx++] === '1') ? 1 : 0; $b = ($b & ~1) | $bitB; }
            
            if ($idx < $total) { $bitA = ($bits[$idx++] === '1') ? 1 : 0; $a = ($a & ~1) | $bitA; }

            $col = imagecolorallocatealpha($src, $r, $g, $b, $a);
            imagesetpixel($src, $x, $y, $col);
        }
    }

    $ok = imagepng($src, $outPath, 6);
    imagedestroy($src);
    return $ok;
}




function extractLsbFromPngBlueAlpha(string $filePath): string
{
    if (!extension_loaded('gd') || !function_exists('imagecreatefrompng')) {
        throw new Exception('GD extension not available');
    }
    $im = @imagecreatefrompng($filePath);
    if (!$im) { throw new Exception('Unable to open PNG'); }

    if (function_exists('imageistruecolor') && !imageistruecolor($im)) {
        if (function_exists('imagepalettetotruecolor')) { @imagepalettetotruecolor($im); }
        else {
            $w = imagesx($im); $h = imagesy($im);
            $tmp = imagecreatetruecolor($w, $h);
            imagealphablending($tmp, false);
            imagesavealpha($tmp, true);
            imagecopy($tmp, $im, 0, 0, 0, 0, $w, $h);
            imagedestroy($im);
            $im = $tmp;
        }
    }
    imagealphablending($im, false);
    imagesavealpha($im, true);

    $w = imagesx($im); $h = imagesy($im);
    $bits = '';
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgb = imagecolorat($im, $x, $y);
            $b = $rgb & 0xFF;
            $a = ($rgb & 0x7F000000) >> 24; if ($a < 0) { $a = 0; }
            $bits .= ($b & 1) ? '1' : '0';
            $bits .= ($a & 1) ? '1' : '0';
        }
    }

    if (strlen($bits) < 16) {
        imagedestroy($im);
        throw new Exception('Corrupted stego data');
    }
    $len = bindec(substr($bits, 0, 16));
    $need = 16 + $len * 8;
    if (strlen($bits) < $need) {
        imagedestroy($im);
        throw new Exception('Incomplete stego payload');
    }
    $payloadBits = substr($bits, 16, $len * 8);
    imagedestroy($im);

    $out = '';
    for ($i = 0; $i < $len; $i++) {
        $byte = substr($payloadBits, $i * 8, 8);
        $out .= chr(bindec($byte));
    }
    return $out;
}

