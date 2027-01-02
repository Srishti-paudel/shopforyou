<?php
// Small helpers used by more than one page

// Full address of a page, for emails: site_url('products.php')
function site_url(string $path = ''): string
{
    $site = require __DIR__ . '/config/site.php';
    return rtrim($site['url'], '/') . '/' . ltrim($path, '/');
}

function site_name(): string
{
    return (require __DIR__ . '/config/site.php')['name'];
}