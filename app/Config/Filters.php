<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;

use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,


        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        'admin'         => \App\Filters\AdminFilter::class,
        'auth'          => \App\Filters\AuthFilter::class,
        'role'          => \App\Filters\RoleFilter::class,
        'customerAuth' => \App\Filters\CustomerAuth::class,

    ];

    public array $required = [
        'before' => [
            // Don't enable these on localhost/dev server unless you really need them
            // 'forcehttps',
            // 'pagecache',
        ],
        'after' => [
            'toolbar',
            'performance',
            'pagecache',
        ],
    ];

    public array $globals = [
        'before' => [
            // Enable if you want CSRF globally. If enabled, keep csrf_field() in all POST forms.
            // 'csrf',
        ],
        'after' => [
            // 'secureheaders',
        ],
    ];

    public array $methods = [];

    public array $filters = [];
}