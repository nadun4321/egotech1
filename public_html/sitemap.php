<?php
header("Content-Type: application/xml");
header("Content-Disposition: attachment; filename=\"sitemap.xml\"");

$base_url = "https://www.egotechworld.com/";
$allowed_extensions = ['html', 'htm', 'php'];

function getFiles($dir, $base_url, $allowed_extensions) {
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    $files = [];

    foreach ($rii as $file) {
        if ($file->isDir()) continue;

        $ext = strtolower(pathinfo($file->getPathname(), PATHINFO_EXTENSION));
        if (in_array($ext, $allowed_extensions)) {
            $path = str_replace($_SERVER['DOCUMENT_ROOT'], "", $file->getPathname());
            $url = $base_url . ltrim(str_replace("\\", "/", $path), "/");

            $lastmod = date("Y-m-d", filemtime($file->getPathname()));
            $files[] = ["loc" => $url, "lastmod" => $lastmod];
        }
    }
    return $files;
}

$urls = getFiles($_SERVER['DOCUMENT_ROOT'], $base_url, $allowed_extensions);

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

foreach ($urls as $url) {
    echo "  <url>" . PHP_EOL;
    echo "    <loc>{$url['loc']}</loc>" . PHP_EOL;
    echo "    <lastmod>{$url['lastmod']}</lastmod>" . PHP_EOL;
    echo "    <priority>0.8</priority>" . PHP_EOL;
    echo "  </url>" . PHP_EOL;
}

echo '</urlset>';
?>
