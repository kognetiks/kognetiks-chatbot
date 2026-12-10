<?php
/**
 * Kognetiks Chatbot - Options Exporter - Ver 2.0.6
 *
 * This file contains the code for exporting the chatbot options.
 * 
 *
 * @package chatbot-chatgpt
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die();
}

/**
 * True when an options row holds a provider credential.
 *
 * Any chatbot option whose name ends in _api_key is omitted, including keys
 * added after this list was written. The key-encryption secret is omitted too.
 *
 * @param string $option_name Option name from wp_options.
 * @return bool
 */
function chatbot_chatgpt_options_export_is_secret( $option_name ) {
    if ( ! is_string( $option_name ) || '' === $option_name ) {
        return false;
    }
    if ( 'kognetiks_keyguard' === $option_name ) {
        return true;
    }
    return 1 === preg_match( '/_api_key$/', $option_name );
}

/**
 * Drop credential rows from an options export.
 *
 * @param array $options Rows from wp_options, ARRAY_A or objects.
 * @return array
 */
function chatbot_chatgpt_options_export_without_secrets( $options ) {
    if ( ! is_array( $options ) ) {
        return array();
    }

    $safe = array();
    foreach ( $options as $option ) {
        $name = '';
        if ( is_array( $option ) && isset( $option['option_name'] ) ) {
            $name = (string) $option['option_name'];
        } elseif ( is_object( $option ) && isset( $option->option_name ) ) {
            $name = (string) $option->option_name;
        }
        if ( chatbot_chatgpt_options_export_is_secret( $name ) ) {
            continue;
        }
        $safe[] = $option;
    }

    return $safe;
}

function chatbot_chatgpt_download_options_data() {

    global $wpdb;

    // Security: Check capability
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'chatbot-chatgpt' ), 403 );
    }

    // Security: Verify nonce for CSRF protection
    if ( ! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( wp_unslash( $_REQUEST['_wpnonce'] ), 'chatbot_chatgpt_download_options_data' ) ) {
        wp_die( esc_html__( 'Security check failed. Please refresh the page and try again.', 'chatbot-chatgpt' ), 403 );
    }

    // Ensure no output is sent before headers
    if ( headers_sent() ) {
        wp_die( esc_html__( 'Headers already sent. Cannot proceed with the download.', 'chatbot-chatgpt' ) );
    }

    // Only json and csv are offered by the settings screen.
    $output_choice = sanitize_key( get_option( 'chatbot_chatgpt_options_exporter_extension', 'csv' ) );
    if ( 'json' !== $output_choice && 'csv' !== $output_choice ) {
        wp_die( esc_html__( 'Invalid output choice.', 'chatbot-chatgpt' ) );
    }

    // Fetch options from the database. Credential rows are removed in PHP so
    // every provider key is omitted, not only the OpenAI key.
    $like    = $wpdb->esc_like( 'chatbot' ) . '%';
    $options = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT option_id, option_name, option_value, autoload FROM {$wpdb->options} WHERE option_name LIKE %s",
            $like
        ),
        ARRAY_A
    );
    if ( ! is_array( $options ) ) {
        $options = array();
    }
    $options = chatbot_chatgpt_options_export_without_secrets( $options );

    // Build the file in a temporary stream. Nothing is written to the plugin folder, so no
    // copy is left where the web server can reach it. The browser's Save dialog
    // chooses where the download goes.
    // php://temp keeps the data in memory and only spills to the system temp folder, never the plugin folder.
    $stream = fopen( 'php://temp', 'r+' );
    if ( false === $stream ) {
        wp_die( esc_html__( 'Failed to open file for writing', 'chatbot-chatgpt' ) );
    }

    if ( 'json' === $output_choice ) {
        $json_data = wp_json_encode( $options, JSON_PRETTY_PRINT );
        if ( false === $json_data ) {
            fclose( $stream );
            wp_die( esc_html__( 'Failed to write options to file.', 'chatbot-chatgpt' ) );
        }
        fwrite( $stream, $json_data );
        $mime_type = 'application/json';
        $filename  = 'chatbot-chatgpt-options.json';
    } else {
        // Explicit empty $escape silences PHP 8.4+ deprecation and matches RFC 4180 / future PHP default.
        fputcsv( $stream, array( 'option_id', 'option_name', 'option_value', 'autoload' ), ',', '"', '' );
        foreach ( $options as $option ) {
            fputcsv( $stream, $option, ',', '"', '' );
        }
        $mime_type = 'text/csv';
        $filename  = 'chatbot-chatgpt-options.csv';
    }

    // Find the size, then rewind so the stream can be sent from the start.
    fseek( $stream, 0, SEEK_END );
    $file_size = ftell( $stream );
    rewind( $stream );

    // Deliver the file as an attachment. The browser asks the admin where to save it.
    nocache_headers();
    header( 'Content-Type: ' . $mime_type . '; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
    header( 'Content-Length: ' . $file_size );
    header( 'X-Content-Type-Options: nosniff' );

    // Send the raw stream to the browser. This is JSON or CSV data, not HTML.
    fpassthru( $stream );
    fclose( $stream );
    exit;
}

// Hook the exporter function to admin_menu action
add_action('admin_post_chatbot_chatgpt_download_options_data', 'chatbot_chatgpt_download_options_data');
