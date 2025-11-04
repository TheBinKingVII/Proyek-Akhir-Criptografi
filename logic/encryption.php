<?php
declare(strict_types=1);

// Encryption key untuk 3DES (24 bytes = 192 bits untuk 3DES)
// Dalam produksi, simpan ini di environment variable atau config yang aman
define('ENCRYPTION_KEY_3DES', 'mysecretkey1234567890123456'); // 24 karakter

// Encryption key untuk ChaCha20 (32 bytes = 256 bits)
define('ENCRYPTION_KEY_CHACHA20', 'mysecretkey123456789012345678901234'); // 32 karakter

// IV/Nonce untuk 3DES (8 bytes)
define('IV_3DES', '12345678'); // 8 bytes

/**
 * Enkripsi data dengan 3DES
 * @param string $data Data yang akan dienkripsi
 * @return string Base64 encoded encrypted data
 */
function encrypt3DES(string $data): string {
    if (empty($data)) {
        return '';
    }
    
    // Pad data jika perlu (3DES menggunakan block cipher)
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

/**
 * Dekripsi data dengan 3DES
 * @param string $encryptedData Base64 encoded encrypted data
 * @return string Decrypted data
 */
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
    
    // Remove padding
    $pad = ord($decrypted[strlen($decrypted) - 1]);
    return substr($decrypted, 0, -$pad);
}

// ================= Super Encryption: Caesar + RC4 =================

/**
 * Simple RC4 stream cipher implementation (for legacy/academic purposes).
 * Returns raw binary.
 */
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

/**
 * Caesar byte-shift across full 0..255 range.
 */
function caesarShiftBytes(string $data, int $shift): string {
    $shift = $shift % 256; if ($shift < 0) { $shift += 256; }
    $out = '';
    $len = strlen($data);
    for ($i = 0; $i < $len; $i++) {
        $out .= chr((ord($data[$i]) + $shift) % 256);
    }
    return $out;
}

/**
 * Derive a small integer shift from a key (stable): crc32(key) mod 256
 */
function deriveCaesarShift(string $key): int {
    return (int)(crc32($key) % 256);
}

/**
 * Encrypt text via Caesar(byte) then RC4. Base64-encode result for storage.
 */
function encryptSuperCaesarRc4(string $plaintext, string $key): string {
    if ($plaintext === '') { return ''; }
    $shift = deriveCaesarShift($key);
    $afterCaesar = caesarShiftBytes($plaintext, $shift);
    $afterRc4 = rc4($key, $afterCaesar);
    return base64_encode($afterRc4);
}

/**
 * Decrypt Base64(super-encrypted) back to plaintext.
 */
function decryptSuperCaesarRc4(string $cipherB64, string $key): string {
    if ($cipherB64 === '') { return ''; }
    $raw = base64_decode($cipherB64, true);
    if ($raw === false) { throw new Exception('Invalid base64 for super cipher'); }
    $afterRc4 = rc4($key, $raw);
    $shift = deriveCaesarShift($key);
    // reverse Caesar: shift by (256 - shift)
    return caesarShiftBytes($afterRc4, 256 - $shift);
}

/**
 * Extract LSB-embedded UTF-8 string from a PNG produced by our encoder.
 * We use 1 bit per pixel in blue channel, first 16 bits = payload length (bytes),
 * followed by that many bytes.
 */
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
    // Pastikan gambar truecolor agar pembacaan LSB akurat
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
    // First 16 bits => length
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

/**
 * Enkripsi file dengan ChaCha20-Poly1305
 * @param string $filePath Path ke file yang akan dienkripsi
 * @param string $outputPath Path untuk menyimpan file terenkripsi
 * @return bool True jika berhasil
 */
function encryptFileChaCha20(string $filePath, string $outputPath): bool {
    if (!file_exists($filePath)) {
        throw new Exception('File tidak ditemukan: ' . $filePath);
    }
    
    $fileContent = file_get_contents($filePath);
    if ($fileContent === false) {
        throw new Exception('Gagal membaca file');
    }
    
    // Generate nonce (12 bytes untuk ChaCha20-Poly1305)
    $nonce = random_bytes(12);
    
    // Encrypt dengan ChaCha20-Poly1305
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
    
    // Simpan dengan format: nonce (12 bytes) + tag (16 bytes) + encrypted data
    $result = $nonce . $tag . $encrypted;
    
    return file_put_contents($outputPath, $result) !== false;
}

/**
 * Dekripsi file dengan ChaCha20-Poly1305
 * @param string $encryptedFilePath Path ke file terenkripsi
 * @param string $outputPath Path untuk menyimpan file terdekripsi
 * @return bool True jika berhasil
 */
function decryptFileChaCha20(string $encryptedFilePath, string $outputPath): bool {
    if (!file_exists($encryptedFilePath)) {
        throw new Exception('File tidak ditemukan: ' . $encryptedFilePath);
    }
    
    $encryptedData = file_get_contents($encryptedFilePath);
    if ($encryptedData === false) {
        throw new Exception('Gagal membaca file terenkripsi');
    }
    
    // Extract nonce (12 bytes) dan tag (16 bytes)
    $nonce = substr($encryptedData, 0, 12);
    $tag = substr($encryptedData, 12, 16);
    $encrypted = substr($encryptedData, 28);
    
    // Decrypt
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

