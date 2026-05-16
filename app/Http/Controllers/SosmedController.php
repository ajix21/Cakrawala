<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SosmedController extends Controller
{
    public function fetch(Request $request)
    {
        $url = $request->query('url');
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return response()->json(['status' => 'error', 'message' => 'URL tidak valid'], 400);
        }
        if (!function_exists('curl_init')) {
            return response()->json(['status' => 'error', 'message' => 'cURL tidak tersedia'], 500);
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; Googlebot/2.1)',
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $html = curl_exec($ch);
        curl_close($ch);

        if (!$html) {
            return response()->json(['status' => 'error', 'message' => 'Gagal mengambil konten']);
        }

        $gambar = $caption = $title = null;

        foreach (['og:image', 'twitter:image'] as $prop) {
            if (preg_match('/<meta[^>]+(?:property|name)=["\']'.$prop.'["\'][^>]+content=["\'](.*?)["\'][^>]*>/i', $html, $m)) { $gambar = $m[1]; break; }
            if (preg_match('/<meta[^>]+content=["\'](.*?)["\'][^>]+(?:property|name)=["\']'.$prop.'["\']/i', $html, $m)) { $gambar = $m[1]; break; }
        }
        foreach (['og:description', 'twitter:description'] as $prop) {
            if (preg_match('/<meta[^>]+(?:property|name)=["\']'.$prop.'["\'][^>]+content=["\'](.*?)["\'][^>]*>/i', $html, $m)) { $caption = html_entity_decode($m[1], ENT_QUOTES|ENT_HTML5, 'UTF-8'); break; }
            if (preg_match('/<meta[^>]+content=["\'](.*?)["\'][^>]+(?:property|name)=["\']'.$prop.'["\']/i', $html, $m)) { $caption = html_entity_decode($m[1], ENT_QUOTES|ENT_HTML5, 'UTF-8'); break; }
        }
        if (preg_match('/<meta[^>]+property=["\']og:title["\'][^>]+content=["\'](.*?)["\'][^>]*>/i', $html, $m)) {
            $title = html_entity_decode($m[1], ENT_QUOTES|ENT_HTML5, 'UTF-8');
        }

        return response()->json(['status' => 'ok', 'gambar' => $gambar, 'caption' => $caption, 'title' => $title]);
    }
}
