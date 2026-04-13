<?php
/**
 * Plugin Name: KO Divi Media Library Captions
 * Description: Forces Divi Image modules to show captions ONLY when a real WordPress Media Library caption exists (and removes Divi's title-based captions otherwise).
 * Version: 1.0.2
 * Author: KO
 * License: GPL-2.0-or-later
 * Text Domain: ko-divi-media-library-captions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

final class KO_Divi_Media_Library_Captions {

    const VERSION = '1.0.2';

    public function __construct() {
        add_action( 'rest_api_init', [ $this, 'register_rest_routes' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
    }

    public function register_rest_routes() {
        register_rest_route( 'ko/v1', '/attachment-caption/(?P<id>\d+)', [
            'methods'  => 'GET',
            'callback' => [ $this, 'rest_get_attachment_caption' ],
            'permission_callback' => '__return_true',
            'args' => [
                'id' => [
                    'validate_callback' => function( $param ) {
                        return is_numeric( $param ) && (int) $param > 0;
                    },
                ],
            ],
        ] );
    }

    public function rest_get_attachment_caption( WP_REST_Request $request ) {
        $id = (int) $request['id'];

        $post = $id ? get_post( $id ) : null;
        if ( ! $post || $post->post_type !== 'attachment' ) {
            return new WP_REST_Response( [ 'caption' => '' ], 200 );
        }

        // Canonical Media Library caption getter.
        $caption = wp_get_attachment_caption( $id );
        $caption = is_string( $caption ) ? trim( $caption ) : '';

        return new WP_REST_Response( [ 'caption' => $caption ], 200 );
    }

    public function enqueue_frontend_assets() {
        if ( is_admin() ) return;

        $handle = 'ko-divi-media-library-captions';
        $src    = plugin_dir_url( __FILE__ ) . 'assets/ko-divi-media-library-captions.js';

        $path = plugin_dir_path( __FILE__ ) . 'assets/ko-divi-media-library-captions.js';
        $ver  = file_exists( $path ) ? (string) filemtime( $path ) : self::VERSION;

        wp_enqueue_script( $handle, $src, [], $ver, true );

        wp_add_inline_script(
            $handle,
            'window.KO_DMLC = window.KO_DMLC || {}; window.KO_DMLC.restBase = ' . wp_json_encode( esc_url_raw( rest_url( 'ko/v1/attachment-caption/' ) ) ) . ';',
            'before'
        );
    }
}

new KO_Divi_Media_Library_Captions();
