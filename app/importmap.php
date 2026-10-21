<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 */
return [
    'app' => [
        'path' => './assets/scripts/app.js',
        'entrypoint' => true,
    ],
    '@symfony/stimulus-bundle' => [
        'path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js',
    ],
    '@hotwired/stimulus' => [
        'version' => '3.2.2',
    ],
    '@hotwired/turbo' => [
        'version' => '8.0.23',
    ],
    '@popperjs/core' => [
        'version' => '2.11.8',
    ],
    'htmx.org' => [
        'version' => '2.0.11',
    ],
    'nouislider' => [
        'version' => '15.8.1',
    ],
    'nouislider/dist/nouislider.min.css' => [
        'version' => '15.8.1',
        'type' => 'css',
    ],
    'sweetalert2' => [
        'version' => '11.26.25',
    ],
];
