<?php
// Daftar server diambil dari GitHub. Ganti URL ini jika lokasi filenya berbeda.
$githubUrl = 'https://pacman879.github.io/mod/servers.json';

// Dipakai kalau GitHub tidak bisa diakses
$data = ["192.168.1.17:9933" => 0];

function ambilDariGithub($url)
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 3,
        ]);
        $isi = curl_exec($ch);
        return curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200 ? $isi : false;
    }
    $opsi = stream_context_create(['http' => ['timeout' => 3]]);
    return @file_get_contents($url, false, $opsi);
}

$isi = ambilDariGithub($githubUrl);
if ($isi !== false) {
    $json = json_decode($isi, true);
    if (is_array($json) && !empty($json)) {
        $data = $json;
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($data, JSON_UNESCAPED_SLASHES);
