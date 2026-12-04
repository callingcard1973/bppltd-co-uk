<?php
/**
 * Schema.org JSON-LD for AI SEO optimization.
 * Generic version - uses WordPress settings for site name, description, URL.
 * Adds Organization, WebSite, and (if applicable) Person structured data.
 */

$site_name = get_bloginfo('name');
$site_desc = get_bloginfo('description');
$site_url  = home_url('/');

// Organization schema
add_action('wp_head', function() use ($site_name, $site_desc, $site_url) {
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $site_name,
        'url' => $site_url,
        'description' => $site_desc ?: $site_name,
    ];
    echo '<script type="application/ld+json" class="ai-schema-organization">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
});

// WebSite schema
add_action('wp_head', function() use ($site_name, $site_desc, $site_url) {
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $site_name,
        'url' => $site_url,
        'description' => $site_desc ?: $site_name,
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => $site_url . '?s={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
    echo '<script type="application/ld+json" class="ai-schema-website">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
});

// Canonical fix: force correct canonical on homepage
add_filter('wpseo_canonical', function($canonical) {
    $uri = isset($_SERVER['REQUEST_URI']) ? trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') : '';
    if ($uri === '' || $uri === 'en' || $uri === 'en/') {
        return home_url('/');
    }
    return $canonical;
}, 999);

// OG locale: use WordPress language or default to en_US
add_filter('wpseo_locale', function($locale) {
    $lang = get_locale();
    return $lang ? $lang : 'en_US';
});
