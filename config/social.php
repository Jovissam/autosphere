<?php

$instagram = trim((string) env('INSTAGRAM', ''));
$twitter = trim((string) env('TWITTER', ''));
$facebook = trim((string) env('FACEBOOK', ''));
$tiktok = trim((string) env('TIKTOK', ''));

if ($instagram !== '' && ! str_starts_with($instagram, 'http')) {
    $instagram = 'https://instagram.com/'.ltrim($instagram, '@');
}

if ($twitter !== '' && ! str_starts_with($twitter, 'http')) {
    $twitter = 'https://twitter.com/'.ltrim($twitter, '@');
}

if ($facebook !== '' && ! str_starts_with($facebook, 'http')) {
    $facebook = 'https://facebook.com/'.ltrim($facebook, '@');
}

if ($tiktok !== '' && ! str_starts_with($tiktok, 'http')) {
    $tiktok = 'https://www.tiktok.com/@'.ltrim($tiktok, '@');
}

return [
    'facebook' => $facebook,
    'instagram' => $instagram,
    'twitter' => $twitter,
    'tiktok' => $tiktok,
];
