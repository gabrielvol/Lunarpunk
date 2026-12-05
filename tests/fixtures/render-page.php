<?php
error_reporting(E_ALL);
set_error_handler(static function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

[$script, $documentRoot, $page, $encoded] = $argv;
$request = json_decode(base64_decode($encoded), true, 512, JSON_THROW_ON_ERROR);
$_GET = $request['query'] ?? [];
$_POST = $request['post'] ?? [];
if (isset($request['invalidUtf8'])) {
    $_POST['data_mensaje__mainForm'] = base64_decode($request['invalidUtf8']);
}
// Deterministic ICU behavior without requiring an optional extension in CI.
if (isset($request['icu'])) {
    class ResourceBundle {
        public static function create($locale, $bundle) {
            global $request;
            return $request['icu'] === 'missing-data' ? null : new self();
        }
        public function get($name) {
            return ['AR' => 'Argentina', 'UY' => 'Uruguay & <test>', 'US' => 'United States', '001' => 'World'];
        }
    }
}
$_SERVER = [
    'DOCUMENT_ROOT' => $documentRoot,
    'HTTP_HOST' => 'example.test',
    'HTTPS' => 'on',
    'REQUEST_METHOD' => $_POST ? 'POST' : 'GET',
    'REMOTE_ADDR' => '127.0.0.1',
    'REQUEST_URI' => $request['uri'] ?? (str_replace('\\', '/', substr($page, strlen($documentRoot))) . ($_GET ? '?' . http_build_query($_GET) : '')),
];
if (isset($request['locale'])) $l = $request['locale'];
set_include_path(dirname($page) . PATH_SEPARATOR . $documentRoot . ($request['environment'] ?? '') . '/common');
chdir(dirname($page));
ob_start();
try {
    include $page;
    // Some optional sender templates start their own output buffer.
    while (ob_get_level() > 1) ob_end_flush();
    $html = ob_get_clean();
    if (preg_match('//u', $html) !== 1) throw new RuntimeException('Rendered HTML is not valid UTF-8');
    echo json_encode([
        'html' => $html,
        'locale' => $l,
        'contentLocale' => $site_lang_locale,
        'bootstrapLocale' => $fixture_bootstrap_locale,
        'heading' => $page_heading_id ?? null,
        'includes' => array_map(static function ($file) { return str_replace('\\', '/', $file); }, get_included_files()),
        'post' => $_POST,
        'subdomainMetadata' => [$site_name_SUBDOMAIN_full, $site_name_SUBDOMAIN_title, $site_name_SUBDOMAIN_form, $site_name_SUBDOMAIN_tag],
    ], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $error) {
    while (ob_get_level()) ob_end_clean();
    fwrite(STDERR, (string) $error . "\n");
    exit(1);
}
