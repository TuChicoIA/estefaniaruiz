<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
 * Endurecimiento: no exponer el usuario administrador públicamente.
 */
remove_action('wp_head', 'wp_generator');

add_filter('rest_endpoints', function ($endpoints) {
    if (!is_user_logged_in()) {
        unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

add_action('template_redirect', function () {
    if (is_author()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
});

add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return $name === 'users' ? false : $provider;
}, 10, 2);

add_filter('robots_txt', function ($output) {
    if (!get_option('blog_public')) {
        $output = "User-agent: *\nDisallow: /\n\n" . $output;
    }
    return $output;
});

add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
    if ($post_type !== 'page' || !function_exists('wc_get_page_id')) return $args;
    $excluir = array_filter([wc_get_page_id('cart'), wc_get_page_id('checkout'), wc_get_page_id('myaccount')]);
    if ($excluir) {
        $args['post__not_in'] = array_merge($args['post__not_in'] ?? [], $excluir);
    }
    return $args;
}, 10, 2);
