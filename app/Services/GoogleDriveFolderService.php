<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Throwable;

class GoogleDriveFolderService
{
    /**
     * Menentukan jalur bundel CA tepercaya untuk verifikasi TLS ke Google Drive.
     */
    public function resolveVerifyOption(): string|bool
    {
        $configured = trim((string) config('services.google_drive.ca_bundle', ''));
        if ($configured !== '' && is_file($configured) && is_readable($configured)) {
            return $configured;
        }

        $iniCurlCa = trim((string) ini_get('curl.cainfo'));
        $iniOpenSslCa = trim((string) ini_get('openssl.cafile'));
        if (
            ($iniCurlCa !== '' && is_file($iniCurlCa) && is_readable($iniCurlCa))
            || ($iniOpenSslCa !== '' && is_file($iniOpenSslCa) && is_readable($iniOpenSslCa))
        ) {
            return true;
        }

        $candidates = [
            storage_path('certs/cacert.pem'),
            base_path('vendor/composer/ca-bundle/res/cacert.pem'),
            'C:\\Program Files\\Git\\usr\\ssl\\certs\\ca-bundle.crt',
            'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
            'C:\\xampp\\php\\extras\\ssl\\cacert.pem',
            'C:\\laragon\\etc\\ssl\\cacert.pem',
            'C:\\php85\\extras\\ssl\\cacert.pem',
            '/etc/ssl/certs/ca-certificates.crt',
            '/etc/pki/tls/certs/ca-bundle.crt',
        ];

        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                return $path;
            }
        }

        return true;
    }

    public function extractFolderId(string $url): ?string
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        if (preg_match('~^[a-zA-Z0-9_-]{15,}$~', $trimmed) === 1) {
            return $trimmed;
        }

        if (preg_match('~/folders/([a-zA-Z0-9_-]+)~', $trimmed, $m) === 1) {
            return $m[1];
        }

        if (preg_match('~[?&]id=([a-zA-Z0-9_-]+)~', $trimmed, $m) === 1) {
            return $m[1];
        }

        return null;
    }

    /**
     * @return array{ok: bool, files: list<array{nama_file: string, drive_file_id: string, thumbnail_url: string}>, message: string}
     */
    public function fetchPhotosFromFolder(string $folderUrl): array
    {
        $folderId = $this->extractFolderId($folderUrl);
        if ($folderId === null) {
            return [
                'ok' => false,
                'files' => [],
                'message' => 'Tautan folder Google Drive tidak valid. Pastikan menyalin tautan folder yang benar.',
            ];
        }

        $apiKey = trim((string) config('services.google_drive.api_key', ''));
        if ($apiKey !== '') {
            $apiResult = $this->fetchViaDriveApi($folderId, $apiKey);
            if ($apiResult['ok']) {
                return $apiResult;
            }
        }

        return $this->fetchViaEmbeddedFolderView($folderId);
    }

    /**
     * @return array{ok: bool, files: list<array{nama_file: string, drive_file_id: string, thumbnail_url: string}>, message: string}
     */
    private function fetchViaDriveApi(string $folderId, string $apiKey): array
    {
        try {
            $files = [];
            $pageToken = null;

            do {
                $params = [
                    'q' => "'{$folderId}' in parents and trashed = false",
                    'fields' => 'nextPageToken, files(id, name, mimeType)',
                    'orderBy' => 'name',
                    'pageSize' => 1000,
                    'key' => $apiKey,
                ];
                if ($pageToken !== null) {
                    $params['pageToken'] = $pageToken;
                }

                $response = Http::timeout(20)
                    ->withOptions(['verify' => $this->resolveVerifyOption()])
                    ->get('https://www.googleapis.com/drive/v3/files', $params);
                if (! $response->successful()) {
                    return [
                        'ok' => false,
                        'files' => [],
                        'message' => 'Gagal mengakses Google Drive API (' . $response->status() . ').',
                    ];
                }

                $data = $response->json();
                foreach ($data['files'] ?? [] as $item) {
                    $id = trim((string) ($item['id'] ?? ''));
                    $name = trim((string) ($item['name'] ?? ''));
                    $mime = strtolower(trim((string) ($item['mimeType'] ?? '')));

                    if ($id === '' || $name === '' || $mime === 'application/vnd.google-apps.folder') {
                        continue;
                    }

                    if (str_starts_with($mime, 'image/') || $this->isImageFilename($name)) {
                        $files[] = [
                            'nama_file' => $name,
                            'drive_file_id' => $id,
                            'thumbnail_url' => 'https://drive.google.com/thumbnail?id=' . $id . '&sz=w1000',
                        ];
                    }
                }

                $pageToken = $data['nextPageToken'] ?? null;
            } while ($pageToken !== null);

            if ($files === []) {
                return [
                    'ok' => false,
                    'files' => [],
                    'message' => 'Tidak ditemukan berkas foto di dalam folder Google Drive tersebut.',
                ];
            }

            return [
                'ok' => true,
                'files' => $files,
                'message' => 'Berhasil menarik ' . count($files) . ' foto dari Google Drive API.',
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'files' => [],
                'message' => 'Terjadi gangguan koneksi Google Drive API: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * @return array{ok: bool, files: list<array{nama_file: string, drive_file_id: string, thumbnail_url: string}>, message: string}
     */
    private function fetchViaEmbeddedFolderView(string $folderId): array
    {
        try {
            $url = 'https://drive.google.com/embeddedfolderview?id=' . urlencode($folderId) . '#list';
            $response = Http::timeout(20)
                ->withOptions(['verify' => $this->resolveVerifyOption()])
                ->withHeaders([
                    'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
                ])
                ->get($url);

            if (! $response->successful()) {
                return [
                    'ok' => false,
                    'files' => [],
                    'message' => 'Folder Google Drive tidak dapat diakses (HTTP ' . $response->status() . '). Pastikan akses folder disetel ke "Siapa saja yang memiliki link (Pelihat)".',
                ];
            }

            $html = (string) $response->body();
            $files = $this->parseEmbeddedFolderHtml($html);

            if ($files === []) {
                $effectiveUri = (string) ($response->effectiveUri() ?? '');
                $effectiveHost = strtolower((string) parse_url($effectiveUri, PHP_URL_HOST));
                $isPrivate = $effectiveHost === 'accounts.google.com'
                    || str_contains($html, 'accounts.google.com/ServiceLogin')
                    || str_contains($html, 'accounts.google.com/v3/signin')
                    || str_contains($html, 'ServiceLogin');

                if ($isPrivate) {
                    return [
                        'ok' => false,
                        'files' => [],
                        'message' => 'Folder Google Drive masih bersifat Privat. Ubah akses berbagi menjadi "Siapa saja yang memiliki link (Pelihat)", atau gunakan fitur Tempel Daftar Nama File / Unggah Preview.',
                    ];
                }

                return [
                    'ok' => false,
                    'files' => [],
                    'message' => 'Tidak ada foto yang terbaca dari tautan Drive tersebut. Pastikan akses folder publik ("Siapa saja yang memiliki link") atau gunakan fitur Tempel Daftar Nama File / Unggah Preview.',
                ];
            }

            usort($files, static fn (array $a, array $b): int => strnatcasecmp($a['nama_file'], $b['nama_file']));

            return [
                'ok' => true,
                'files' => $files,
                'message' => 'Berhasil menarik ' . count($files) . ' foto dari folder Google Drive.',
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'files' => [],
                'message' => 'Gagal membaca folder Google Drive: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * @return list<array{nama_file: string, drive_file_id: string, thumbnail_url: string}>
     */
    private function parseEmbeddedFolderHtml(string $html): array
    {
        $files = [];
        $seenIds = [];

        $prev = libxml_use_internal_errors(true);
        try {
            $dom = new DOMDocument();
            if ($html !== '' && $dom->loadHTML('<?xml encoding="UTF-8">' . $html)) {
                $xpath = new DOMXPath($dom);
                $entries = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' flip-entry ')]");

                if ($entries !== false) {
                    foreach ($entries as $entry) {
                        if (! $entry instanceof DOMElement) {
                            continue;
                        }

                        $links = $xpath->query('.//a[@href]', $entry);
                        $isSubfolder = false;
                        $fileId = '';
                        $matchedPerLink = false;

                        if ($links !== false) {
                            foreach ($links as $link) {
                                if (! $link instanceof DOMElement) {
                                    continue;
                                }

                                $href = trim((string) $link->getAttribute('href'));
                                if (str_contains($href, '/folders/')) {
                                    $isSubfolder = true;
                                    break;
                                }

                                $linkFileId = '';
                                if (preg_match('~/file/d/([a-zA-Z0-9_-]+)~', $href, $m) === 1) {
                                    $linkFileId = trim((string) $m[1]);
                                } elseif (preg_match('~[?&]id=([a-zA-Z0-9_-]+)~', $href, $m) === 1) {
                                    $linkFileId = trim((string) $m[1]);
                                }

                                $linkTitles = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' flip-entry-title ')]", $link);
                                if ($linkFileId !== '' && $linkTitles !== false && $linkTitles->length > 0) {
                                    $matchedPerLink = true;
                                    $linkFileName = trim((string) $linkTitles->item(0)?->textContent);
                                    if ($linkFileName !== '' && ! isset($seenIds[$linkFileId]) && $this->isImageFilename($linkFileName)) {
                                        $seenIds[$linkFileId] = true;
                                        $files[] = [
                                            'nama_file' => $linkFileName,
                                            'drive_file_id' => $linkFileId,
                                            'thumbnail_url' => 'https://drive.google.com/thumbnail?id=' . $linkFileId . '&sz=w1000',
                                        ];
                                    }
                                } elseif ($fileId === '' && $linkFileId !== '') {
                                    $fileId = $linkFileId;
                                }
                            }
                        }

                        if ($isSubfolder || $matchedPerLink) {
                            continue;
                        }

                        if ($fileId === '') {
                            $entryId = trim((string) $entry->getAttribute('id'));
                            if (preg_match('~^entry-([a-zA-Z0-9_-]+)$~', $entryId, $m) === 1) {
                                $fileId = trim((string) $m[1]);
                            }
                        }

                        $titleNodes = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' flip-entry-title ')]", $entry);
                        $fileName = '';
                        if ($titleNodes !== false && $titleNodes->length > 0) {
                            $fileName = trim((string) $titleNodes->item(0)?->textContent);
                        }

                        if ($fileId !== '' && $fileName !== '' && ! isset($seenIds[$fileId]) && $this->isImageFilename($fileName)) {
                            $seenIds[$fileId] = true;
                            $files[] = [
                                'nama_file' => $fileName,
                                'drive_file_id' => $fileId,
                                'thumbnail_url' => 'https://drive.google.com/thumbnail?id=' . $fileId . '&sz=w1000',
                            ];
                        }
                    }
                }
            }
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($prev);
        }

        if ($files !== []) {
            return $files;
        }

        if (preg_match_all('~href="https://drive\.google\.com/file/d/([a-zA-Z0-9_-]+)/view[^"]*"[^>]*>.*?<div class="flip-entry-title"[^>]*>([^<]+)</div>~si', $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $fileId = trim((string) $m[1]);
                $fileName = html_entity_decode(trim((string) $m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');

                if ($fileId !== '' && $fileName !== '' && ! isset($seenIds[$fileId]) && $this->isImageFilename($fileName)) {
                    $seenIds[$fileId] = true;
                    $files[] = [
                        'nama_file' => $fileName,
                        'drive_file_id' => $fileId,
                        'thumbnail_url' => 'https://drive.google.com/thumbnail?id=' . $fileId . '&sz=w1000',
                    ];
                }
            }
        }

        if ($files === [] && preg_match_all('~id="entry-([a-zA-Z0-9_-]+)"[^>]*>.*?<div class="flip-entry-title"[^>]*>([^<]+)</div>~si', $html, $altMatches, PREG_SET_ORDER)) {
            foreach ($altMatches as $m) {
                $fileId = trim((string) $m[1]);
                $fileName = html_entity_decode(trim((string) $m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');

                if ($fileId !== '' && $fileName !== '' && ! isset($seenIds[$fileId]) && $this->isImageFilename($fileName)) {
                    $seenIds[$fileId] = true;
                    $files[] = [
                        'nama_file' => $fileName,
                        'drive_file_id' => $fileId,
                        'thumbnail_url' => 'https://drive.google.com/thumbnail?id=' . $fileId . '&sz=w1000',
                    ];
                }
            }
        }

        return $files;
    }

    private function isImageFilename(string $filename): bool
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'heic', 'heif', 'gif', 'bmp', 'tif', 'tiff', 'avif', 'cr2', 'cr3', 'arw', 'nef', 'dng', 'raf', 'orf', 'rw2', 'raw'], true);
    }
}
