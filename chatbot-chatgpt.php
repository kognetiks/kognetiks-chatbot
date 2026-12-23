<?php
/*
 * Plugin Name: Kognetiks Chatbot
 * Plugin URI:  https://github.com/kognetiks/kognetiks-chatbot
 * Description: This simple plugin adds an AI powered chatbot to your WordPress website.
 * Version:     2.6.4
 * Author:      Kognetiks.com
 * Author URI:  https://www.kognetiks.com
 * Text Domain: chatbot-chatgpt
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * License:     GPLv3 or later
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 * 
 * @copyright Copyright (C) 2023-2026 Stephen Howell
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU General Public License, version 3 or higher
 *  
 * This program is free software; you can redistribute it and/or modify it under the terms of the GNU
 * General Public License version 3, as published by the Free Software Foundation. You may NOT assume
 * that you can use any other version of the GPL.
 * 
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without
 * even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * 
 * You should have received a copy of the GNU General Public License
 * along with Kognetiks Chatbot. If not, see https://www.gnu.org/licenses/gpl-3.0.html.
 * 
 * @package chatbot-chatgpt
 * @version 2.6.4
 * @author Kognetiks.com
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Load vendor management early so it can register for chatbot_chatgpt_freemius_loaded (before do_action runs)
// require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-vendor-management.php';

if ( function_exists( 'chatbot_chatgpt_freemius' ) ) {
    chatbot_chatgpt_freemius()->set_basename( true, __FILE__ );
} else {
    /**
     * DO NOT REMOVE THIS IF, IT IS ESSENTIAL FOR THE
     * `function_exists` CALL ABOVE TO PROPERLY WORK.
     */
    if ( ! function_exists( 'chatbot_chatgpt_freemius' ) ) {

        function chatbot_chatgpt_freemius() {

            global $chatbot_chatgpt_freemius;

            if ( ! isset( $chatbot_chatgpt_freemius ) ) {
                // Include Freemius SDK
                require_once dirname(__FILE__) . '/vendor/freemius/start.php';

                $chatbot_chatgpt_freemius = fs_dynamic_init( array(
                    'id'                  => '18850',
                    'slug'                => 'chatbot-chatgpt',
                    'type'                => 'plugin',
                    'public_key'          => 'pk_ea667ce516b3acd5d3756a0c2530b',
                    'is_premium'          => false,
                    'has_premium_version' => true,
                    'premium_suffix'      => 'Premium',
                    'has_paid_plans'      => true,
                    'trial'               => array(
                        'days'               => 7,
                        'is_require_payment' => false,
                    ),
                    'menu' => array(
                        'slug'       => 'chatbot-chatgpt',
                        'first-path' => 'admin.php?page=chatbot-chatgpt&tab=support',
                        'network'    => true,
                    ),
                ) );
            }

            return $chatbot_chatgpt_freemius;

        }

        // Initialize Freemius
        chatbot_chatgpt_freemius();
        do_action( 'chatbot_chatgpt_freemius_loaded' );

    }

// ADD THIS TO THE END OF THE FILE - NOT HERE
// }

// Start output buffering earlier to prevent "headers already sent" issues - Ver 2.1.8
ob_start();

// Plugin version
global $chatbot_chatgpt_plugin_version;
$chatbot_chatgpt_plugin_version = '2.6.4';

// Plugin directory path
global $chatbot_chatgpt_plugin_dir_path;
$chatbot_chatgpt_plugin_dir_path = plugin_dir_path( __FILE__ );

// Plugin directory URL
global $chatbot_chatgpt_plugin_dir_url;
$chatbot_chatgpt_plugin_dir_url = plugins_url( '/', __FILE__ );

// Main plugin file pointer (used by vendor-management hooks, etc.)
if ( ! defined( 'CHATBOT_CHATGPT_PLUGIN_FILE' ) ) {
    define( 'CHATBOT_CHATGPT_PLUGIN_FILE', __FILE__ );
}

// Plugin slug (text domain / directory name). Used by GFI HKDF domain separation.
if ( ! defined( 'CHATBOT_CHATGPT_SLUG' ) ) {
    define( 'CHATBOT_CHATGPT_SLUG', 'chatbot-chatgpt' );
}

/**
 * Load plugin translations from /languages.
 *
 * WordPress.org language packs still apply; this also loads bundled .mo files.
 *
 * @since 2.4.8
 */
function chatbot_chatgpt_load_textdomain() {
    load_plugin_textdomain(
        'chatbot-chatgpt',
        false,
        dirname( plugin_basename( CHATBOT_CHATGPT_PLUGIN_FILE ) ) . '/languages'
    );
}
add_action( 'init', 'chatbot_chatgpt_load_textdomain', 0 );

// Declare Globals
global $wpdb;

// Uniquely Identify the Visitor
global $session_id;
global $user_id;

// Row 0 and positive assistants-table IDs. Loaded before queue items are built.
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-assistant-row-id.php';

// Signed visitor cookies and isolated conversation keys. Loaded before the
// cookie helpers run at plugin load and on init.
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-conversation-keys.php';

add_action('init', 'kognetiks_assign_unique_id', 1);
add_action('init', 'chatbot_chatgpt_retire_shared_anonymous_conversation_keys', 20);
add_action('init', 'chatbot_chatgpt_retire_unscoped_context_buffers', 21);

// Fetch the User ID - Updated Ver 2.0.6 - 2024 07 11
$user_id = get_current_user_id();
// wp_salt() is not available while plugins are loading. The init hook publishes the verified id.
$session_id = function_exists( 'wp_salt' ) ? kognetiks_get_unique_id() : null;
if (empty($user_id) || $user_id == 0) {
    $user_id = $session_id;
}

ob_end_flush(); // End output buffering and send the buffer to the browser

// Include necessary files - Utilities (must be loaded before API files that use them)
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-utilities.php';                    // Ver 1.8.6
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-content-eligibility.php';           // Public-content eligibility
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-generated-storage.php';            // Uploads storage for generated files
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-generated-file-integrity.php';    // HMAC integrity for generated caches
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-beta-knowledge.php';               // Beta engine artifact guard

// Include necessary files - Main files
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-anthropic-api.php';         // ANT API - Ver 2.0.7
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-azure-openai-api.php';      // Azure OpenAI API - Ver 2.2.6
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-azure-api-assistant.php';   // Azure OpenAI Assistants API - Ver 2.2.6
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-deepseek-api.php';          // ChatGPT API - Ver 2.2.2
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-google-api.php';            // Google API - Ver 2.3.9
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-kognetiks-api-mc.php';      // Kognetiks - Markov Chain API - Ver 2.1.6
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-kognetiks-api-tm.php';      // Kognetiks - Transformer Model API - Ver 2.2.0
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-local-api.php';             // Local API - Ver 2.2.6
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-ollama-api.php';            // Ollama API - Ver 2.6.4
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-mistral-api.php';           // Mistral API - Ver 2.3.0
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-mistral-agent-api.php';     // Mistral Agent API - Ver 2.3.0
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-nvidia-api.php';            // NVIDIA API - Ver 2.1.8
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-openai-api-assistant.php';  // GPT Assistants - Ver 1.6.9
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-openai-api-chatgpt.php';    // ChatGPT API - Ver 1.6.9
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-openai-api-image.php';      // Image API - Ver 1.9.4
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-openai-api-kflow.php';      // Kognetiks - Flow API - Ver 1.9.5
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-openai-api-omni.php';       // ChatGPT API - Ver 2.0.2.1
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-openai-api-stt.php';        // STT API - Ver 2.0.1
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-openai-api-responses.php';  // OpenAI Responses - Ver 2.4.5
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-call-openai-api-tts.php';        // TTS API - Ver 1.9.4
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-globals.php';                    // Globals - Ver 1.6.5
require_once plugin_dir_path(__FILE__) . 'includes/chatbot-shortcode.php';                  // Shortcode - Ver 1.6.5
require_once plugin_dir_path(__FILE__) . 'includes/compatibility/chatbot-aioseo-shortcode-compat.php'; // AIOSEO shortcode compatibility

// Include necessary files - Appearance - Ver 1.8.1
require_once plugin_dir_path(__FILE__) . 'includes/appearance/chatbot-settings-appearance-body.php';
require_once plugin_dir_path(__FILE__) . 'includes/appearance/chatbot-settings-appearance-dimensions.php';
require_once plugin_dir_path(__FILE__) . 'includes/appearance/chatbot-settings-appearance-text.php';
require_once plugin_dir_path(__FILE__) . 'includes/appearance/chatbot-settings-appearance-user-css.php';

// Include necessary files - Knowledge Navigator
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-exports.php';             // Knowledge Navigator export protection
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-acquire-controller.php';  // Knowledge Navigator Acquisition - Ver 1.9.6
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-acquire-words.php';       // Knowledge Navigator Acquisition - Ver 1.9.6
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-analysis.php';            // Knowledge Navigator Analysis- Ver 1.6.2
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-db.php';                  // Knowledge Navigator - Database Management - Ver 1.6.3
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-enhance-context.php';     // Knowledge Navigator - Enhance Context - Ver 1.6.9
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-enhance-response.php';    // Knowledge Navigator - TD-IDF Response Enhancement - Ver 1.6.9
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-scheduler.php';           // Knowledge Navigator - Scheduler - Ver 1.6.3
require_once plugin_dir_path(__FILE__) . 'includes/knowledge-navigator/chatbot-kn-settings.php';            // Knowledge Navigator - Settings - Ver 1.6.1

// Include necessary files - Markov Chain - Ver 2.1.9
require_once plugin_dir_path(__FILE__) . 'includes/markov-chain/chatbot-markov-chain-decode.php';           // Functions - Ver 2.1.9
require_once plugin_dir_path(__FILE__) . 'includes/markov-chain/chatbot-markov-chain-decode-beaker.php';    // Functions - Ver 2.2.0
require_once plugin_dir_path(__FILE__) . 'includes/markov-chain/chatbot-markov-chain-encode.php';           // Functions - Ver 2.1.9
require_once plugin_dir_path(__FILE__) . 'includes/markov-chain/chatbot-markov-chain-scheduler.php';        // Functions - Ver 2.1.9

// Include necessary files - Transformer Model - Ver 2.2.0
require_once plugin_dir_path(__FILE__) . 'includes/transformers/lexical-context-model.php';                 // Functions - Ver 2.2.0
require_once plugin_dir_path(__FILE__) . 'includes/transformers/sentential-context-model.php';              // Functions - Ver 2.2.0
require_once plugin_dir_path(__FILE__) . 'includes/transformers/transformer-model-scheduler.php';           // Functions - Ver 2.2.0

// Include necessary files - Settings
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-anthropic.php';            // Anthropic
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-azure-assistants.php';     // Azure Assistants - Ver 2.2.6
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-azure.php';                // Azure - Ver 2.2.6
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-deepseek.php';             // DeepSeek
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-google.php';               // Google - Ver 2.3.9
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-nvidia.php';               // NVIDIA
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-local.php';                // Local Server - Ver 2.2.6
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-ollama.php';               // Ollama - Ver 2.6.4
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-mistral-agents.php';       // Mistral Agents - Ver 2.3.0
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-mistral.php';              // Mistral
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-openai-assistants.php';    // OpenAI ChatGPT
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-openai.php';               // OpenAI ChatGPT
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-api-test.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-appearance.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-avatar.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-buttons.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-diagnostics.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-general.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-links.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-localization.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-localize.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-markov-chain.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-menus.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-notices.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-registration-api.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-registration-kn.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-registration.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-reporting.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-support.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-tools.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings-transformers.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings/chatbot-settings.php';

// Include necessary files - Utilities - Ver 1.9.0
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-agents-mistral.php';               // Mistral Agents - Ver 2.3.0
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-api-endpoints.php';                // API Endpoints - Ver 2.2.2
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-assistants.php';                   // Assistants Management for OpenAI - Ver 2.0.4
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-assistants-azure.php';             // Assistants Management for Azure - Ver 2.2.6
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-assisted-search.php';              // Assisted Search - Ver 2.2.7 - 2025-03-26
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-conversation-context.php';         // Conversation Context - Ver 2.3.9
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-conversation-digest.php';          // Conversation Digest - Ver 2.3.9
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-conversation-history.php';         // Ver 1.9.2
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-privacy.php';                      // Personal data export and erase
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-content-search.php';               // Functions - Ver 2.2.4
require_once plugin_dir_path(__FILE__) . 'includes/dashboard/chatbot-chatgpt-dashboard-widget.php';     // Dashboard Widget - Ver 2.2.7
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-db-management.php';                // Database Management for Reporting - Ver 1.6.3
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-deactivate.php';                   // Deactivation - Ver 1.9.9
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-download-transcript.php';          // Functions - Ver 1.9.9
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-erase-conversation.php';           // Functions - Ver 1.8.6
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-file-download.php';                // Download a file via the API - Ver 2.0.3
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-file-helper.php';                  // Functions - Ver 2.0.3
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-file-upload.php';                  // Functions - Ver 1.7.6
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-filter-out-html-tags.php';         // Functions - Ver 1.9.6
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-helper-functions.php';             // Functions - Ver 1.0.0
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-keyguard.php';                     // Functions - Ver 2.2.6
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-message-limits.php';               // Length, burst, and period quotas
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-link-and-image-handling.php';      // Globals - Ver 1.9.1
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-models.php';                       // Functions - Ver 1.9.4
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-names.php';                        // Functions - Ver 1.9.4
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-pmpt-retirement-notice.php';       // Prompt Object retirement notice - Ver 2.5.6
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-options-helper.php';               // Functions - Ver 2.0.5
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-threads.php';                      // Ver 1.7.2.1
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-transients-file.php';              // Ver 1.9.2
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-transients.php';                   // Ver 1.7.2
require_once plugin_dir_path(__FILE__) . 'includes/utilities/chatbot-upgrade.php';                      // Ver 1.6.7
// chatbot-utilities.php moved above to be loaded before API files - Ver 2.3.9
// chatbot-vendor-management.php loaded at top of file (before Freemius init) - Ver 2.4.4

// Third-party libraries
require_once plugin_dir_path(__FILE__) . 'includes/utilities/parsedown.php';                            // Version 2.0.2.1

// Include necessary files - Tools - Ver 2.0.6
require_once plugin_dir_path(__FILE__) . 'tools/chatbot-capability-tester.php';
require_once plugin_dir_path(__FILE__) . 'tools/chatbot-manage-error-logs.php';
require_once plugin_dir_path(__FILE__) . 'tools/chatbot-options-exporter.php';
require_once plugin_dir_path(__FILE__) . 'tools/chatbot-shortcode-tester.php';
require_once plugin_dir_path(__FILE__) . 'tools/chatbot-shortcode-tester-tool.php';

// Include necessary files - Insights - Ver 2.3.6
// require_once plugin_dir_path(__FILE__) . 'includes/insights/insights-settings.php';
// require_once plugin_dir_path(__FILE__) . 'includes/insights/chatbot-insights.php';
// require_once plugin_dir_path(__FILE__) . 'includes/insights/languages/en_US.php';
// require_once plugin_dir_path(__FILE__) . 'includes/insights/scoring-models/sentiment-analysis.php';
// require_once plugin_dir_path(__FILE__) . 'includes/insights/utilities.php';
// require_once plugin_dir_path(__FILE__) . 'includes/insights/globals.php';

/**
 * Dynamically load Insights files when premium status is detected
 * This function can be called on-demand to load Insights files after plan upgrades
 * 
 * NOTE: Uses chatbot_chatgpt_is_premium() which follows Freemius best practices.
 * 
 * @return bool True if files were loaded, false otherwise
 * @since 2.4.2
 */
function chatbot_chatgpt_load_insights_files() {
    // Check if files are already loaded
    if ( function_exists( 'kognetiks_insights_settings_page' ) ) {
        return true;
    }
    
    // Check if user has premium access using the centralized helper function
    // This follows Freemius best practices
    if ( ! function_exists( 'chatbot_chatgpt_is_premium' ) ) {
        return false;
    }
    
    $has_premium_access = chatbot_chatgpt_is_premium();
    
    // Load files if user has premium access
    if ( $has_premium_access ) {
        $plugin_dir = plugin_dir_path(__FILE__);
        $insights_files = array(
            'includes/insights/scoring-models/sentiment-analysis.php',
            'includes/insights/automated-emails.php',
            'includes/insights/chatbot-insights.php',
            'includes/insights/globals.php',
            'includes/insights/insights-settings.php',
            'includes/insights/languages/en_US.php',
            'includes/insights/utilities.php'
        );
        
        foreach ( $insights_files as $file ) {
            $file_path = $plugin_dir . $file;
            if ( file_exists( $file_path ) ) {
                require_once $file_path;
            }
        }
        
        // Register admin_init action for period filter if not already registered
        if ( ! has_action( 'admin_init', 'chatbot_chatgpt_insights_period_filter_handler' ) ) {
            add_action('admin_init', 'chatbot_chatgpt_insights_period_filter_handler');
        }
        
        return true;
    }
    
    return false;
}

/**
 * Handle Insights period filter form submission
 * 
 * @since 2.4.2
 */
function chatbot_chatgpt_insights_period_filter_handler() {
    if (
        isset($_POST['chatbot_chatgpt_insights_action']) &&
        $_POST['chatbot_chatgpt_insights_action'] === 'period_filter' &&
        isset($_POST['chatbot_chatgpt_insights_period_filter_nonce']) &&
        wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['chatbot_chatgpt_insights_period_filter_nonce'])),
            'chatbot_chatgpt_insights_period_filter_action'
        )
    ) {
        // Handle the period filter logic here
        $selected_period = isset($_POST['chatbot_chatgpt_insights_period_filter'])
            ? sanitize_text_field(wp_unslash($_POST['chatbot_chatgpt_insights_period_filter']))
            : 'Today';
        // Store in a transient or option, or pass as needed
        set_transient('chatbot_chatgpt_selected_period', $selected_period, 60*5);
        wp_safe_redirect(admin_url('admin.php?page=chatbot-chatgpt&tab=insights'));
        exit;
    }
}

// Insights load in the premium build only. chatbot_chatgpt_is_premium() requires
// is__premium_only() then can_use_premium_code(). Paying users on the free ZIP
// must install the premium plugin — do not load Insights PHP as a fallback.
if ( function_exists( 'chatbot_chatgpt_is_premium' ) && chatbot_chatgpt_is_premium() ) {
    chatbot_chatgpt_load_insights_files();
}

// Proof of Value runs from WP-Cron in every build (the free tier is a weekly basic report).
// Its callback lives in automated-emails.php, which otherwise loads only in the premium build
// or from the Reporting tab, so a scheduled event had no listener. On cron requests, load that
// file when Proof of Value is enabled. (wp_next_scheduled() is not used here: events carry
// [period, email] arguments, so an argument-less lookup does not find them.) Premium-only
// content inside the file is still gated by kognetiks_insights_is_premium(). - Ver 2.6.4
if ( defined( 'DOING_CRON' ) && DOING_CRON
    && ! function_exists( 'kognetiks_insights_send_proof_of_value_email_callback' )
    && 'Yes' === get_option( 'chatbot_chatgpt_insights_email_enabled', 'No' ) ) {
    $chatbot_chatgpt_proof_of_value_file = plugin_dir_path( __FILE__ ) . 'includes/insights/automated-emails.php';
    if ( file_exists( $chatbot_chatgpt_proof_of_value_file ) ) {
        require_once $chatbot_chatgpt_proof_of_value_file;
    }
}

// Handle plan changes and premium activation - Ver 2.4.2
// This ensures Insights files are loaded after plan upgrades
add_action( 'fs_after_account_plan_sync_chatbot-chatgpt', function() {
    // When plan is synced, try to load Insights files if premium status is detected
    chatbot_chatgpt_load_insights_files();
}, 10 );

add_action( 'fs_after_license_change_chatbot-chatgpt', function() {
    // When license changes, try to load Insights files if premium status is detected
    chatbot_chatgpt_load_insights_files();
}, 10 );

// Also hook into Freemius after_premium_version_activation if available
if ( function_exists( 'chatbot_chatgpt_freemius' ) ) {
    chatbot_chatgpt_freemius()->add_action( 'after_premium_version_activation', function() {
        chatbot_chatgpt_load_insights_files();
    } );
    // Uninstall cleanup runs via Freemius after_uninstall so Freemius can report the event (and user feedback) first.
    chatbot_chatgpt_freemius()->add_action( 'after_uninstall', 'chatbot_chatgpt_uninstall' );
}

// Include necessary files - Widgets - Ver 2.1.3
require_once plugin_dir_path(__FILE__) . 'widgets/chatbot-widget-logging.php';
require_once plugin_dir_path(__FILE__) . 'widgets/chatbot-remote-widget.php'; // Signed remote widget - Ver 2.4.8
require_once plugin_dir_path(__FILE__) . 'widgets/chatbot-manage-widget-logs.php';

// Log the User ID and Session ID - Ver 2.0.6 - 2024 07 11

// Check for Upgrades - Ver 1.7.7
if (!esc_attr(get_option('chatbot_chatgpt_upgraded'))) {
    chatbot_chatgpt_upgrade();
    update_option('chatbot_chatgpt_upgraded', 'Yes');
}

// Diagnostics on/off setting can be found on the Settings tab - Ver 2.4.5
$chatbot_chatgpt_diagnostics = esc_attr(get_option('chatbot_chatgpt_diagnostics', 'Off'));

global $chatbot_ai_platform_choice;
global $model;
global $voice;

// FIXME - SEE AI Platform Selection setting - Ver 2.1.8
$chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));

// DIAG - Diagnostics - Ver 2.4.5
// back_trace( 'NOTICE', 'AI Platform: ' . $chatbot_ai_platform_choice);

$chatbot_platforms = array(
    'OpenAI'       => array(
        'option'        => 'chatbot_chatgpt_api_enabled',
        'model_option'  => 'chatbot_chatgpt_model_choice',
        'default_model' => 'gpt-5.6-terra',
    ),
    'Azure OpenAI' => array(
        'option'        => 'chatbot_azure_api_enabled',
        'model_option'  => 'chatbot_azure_model_choice',
        'default_model' => 'gpt-4-1106-preview',
    ),
    'NVIDIA'       => array(
        'option'        => 'chatbot_nvidia_api_enabled',
        'model_option'  => 'chatbot_nvidia_model_choice',
        'default_model' => chatbot_nvidia_default_model(),
    ),
    'Anthropic'    => array(
        'option'        => 'chatbot_anthropic_api_enabled',
        'model_option'  => 'chatbot_anthropic_model_choice',
        'default_model' => chatbot_anthropic_default_model(),
    ),
    'DeepSeek'     => array(
        'option'        => 'chatbot_deepseek_api_enabled',
        'model_option'  => 'chatbot_deepseek_model_choice',
        'default_model' => 'deepseek-chat',
    ),
    'Mistral'      => array(
        'option'        => 'chatbot_mistral_api_enabled',
        'model_option'  => 'chatbot_mistral_model_choice',
        'default_model' => 'mistral-small-latest',
    ),
    'Google'       => array(
        'option'        => 'chatbot_google_api_enabled',
        'model_option'  => 'chatbot_google_model_choice',
        'default_model' => chatbot_google_default_model(),
    ),
    'Markov Chain' => array(
        'option'        => 'chatbot_markov_chain_api_enabled',
        'model_option'  => 'chatbot_markov_chain_model_choice',
        'default_model' => 'markov-chain-flask',
    ),
    'Transformer'  => array(
        'option'        => 'chatbot_transformer_model_api_enabled',
        'model_option'  => 'chatbot_transformer_model_choice',
        'default_model' => 'sentential-context-model',
    ),
    'Local Server' => array(
        'option'        => 'chatbot_local_api_enabled',
        'model_option'  => 'chatbot_local_model_choice',
        'default_model' => 'llama3.2-3b-instruct',
    ),
    'Ollama'       => array(
        'option'        => 'chatbot_ollama_api_enabled',
        'model_option'  => 'chatbot_ollama_model_choice',
        'default_model' => '',
    ),
);

// Fall back to OpenAI for anything unrecognized (mirrors the old `default:` case).
if ( ! isset( $chatbot_platforms[ $chatbot_ai_platform_choice ] ) ) {
    $chatbot_ai_platform_choice = 'OpenAI';
}

update_option( 'chatbot_ai_platform_choice', $chatbot_ai_platform_choice );

// One loop replaces every "disable all the others" block.
foreach ( $chatbot_platforms as $platform_name => $config ) {
    update_option(
        $config['option'],
        ( $platform_name === $chatbot_ai_platform_choice ) ? 'Yes' : 'No'
    );
}

$active = $chatbot_platforms[ $chatbot_ai_platform_choice ];

// A missing option is false, not null. Only OpenAI is written here; Azure values are deployment names.
if ( 'OpenAI' === $chatbot_ai_platform_choice ) {
    $stored_openai_model = get_option( 'chatbot_chatgpt_model_choice' );
    if ( false === $stored_openai_model || '' === $stored_openai_model ) {
        update_option( 'chatbot_chatgpt_model_choice', chatbot_chatgpt_resolve_openai_chat_model( '' ) );
    }
} elseif ( 'Ollama' === $chatbot_ai_platform_choice ) {
    // Ollama ships no default model: seed the first installed one when none is saved.
    chatbot_ollama_seed_default_model();
} elseif ( get_option( $active['model_option'] ) === null ) {
    update_option( $active['model_option'], $active['default_model'] );
}

// Shared feature defaults: OpenAI keeps read-aloud/voice/uploads, everything else disables them.
if ( 'OpenAI' === $chatbot_ai_platform_choice ) {
    if ( get_option( 'chatbot_chatgpt_voice_option' ) === null ) {
        update_option( 'chatbot_chatgpt_voice_option', 'alloy' );
    }
} else {
    update_option( 'chatbot_chatgpt_read_aloud_option', 'no' );
    update_option( 'chatbot_chatgpt_allow_file_uploads', 'No' );
    update_option( 'chatbot_chatgpt_allow_mp3_uploads', 'No' );
}

// Custom buttons on/off setting can be found on the Settings tab - Ver 1.6.5
$chatbot_chatgpt_enable_custom_buttons = esc_attr(get_option('chatbot_chatgpt_enable_custom_buttons', 'Off'));

// Allow file uploads on/off setting can be found on the Settings tab - Ver 1.7.6
global $chatbot_chatgpt_allow_file_uploads;
$chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));
if ($chatbot_ai_platform_choice == 'OpenAI') {
    $chatbot_chatgpt_allow_file_uploads = esc_attr(get_option('chatbot_chatgpt_allow_file_uploads', 'No'));
} elseif ($chatbot_ai_platform_choice == 'Azure OpenAI') {
    $chatbot_chatgpt_allow_file_uploads = esc_attr(get_option('chatbot_azure_allow_file_uploads', 'No'));
} else {
    $chatbot_chatgpt_allow_file_uploads = esc_attr(get_option('chatbot_chatgpt_allow_file_uploads', 'No'));
}

// Suppress Notices on/off setting can be found on the Settings tab - Ver 1.6.5
global $chatbot_chatgpt_suppress_notices;
$chatbot_chatgpt_suppress_notices = esc_attr(get_option('chatbot_chatgpt_suppress_notices', 'Off'));

// Suppress Attribution on/off setting can be found on the Settings tab - Ver 1.6.5
global $chatbot_chatgpt_suppress_attribution;
$chatbot_chatgpt_suppress_attribution = esc_attr(get_option('chatbot_chatgpt_suppress_attribution', 'On'));

// Suppress Learnings Message - Ver 1.7.1
global $chatbot_chatgpt_suppress_learnings;
$chatbot_chatgpt_suppress_learnings = esc_attr(get_option('chatbot_chatgpt_suppress_learnings', 'Random'));

// Context History - Ver 1.6.1
$context_history = [];

function chatbot_chatgpt_enqueue_admin_scripts() {

    global $chatbot_chatgpt_plugin_version;

    wp_enqueue_script('jquery'); // Ensure jQuery is enqueued
    wp_enqueue_script('chatbot_chatgpt_admin', plugins_url('assets/js/chatbot-chatgpt-admin.js', __FILE__), array('jquery'), $chatbot_chatgpt_plugin_version, true);

}
add_action('admin_enqueue_scripts', 'chatbot_chatgpt_enqueue_admin_scripts');

// Activation, deactivation, and uninstall functions
register_activation_hook(__FILE__, 'chatbot_chatgpt_activate');
register_activation_hook(__FILE__, 'create_chatbot_chatgpt_assistants_table');
register_activation_hook(__FILE__, 'create_chatbot_azure_assistants_table');
register_deactivation_hook(__FILE__, 'chatbot_chatgpt_deactivate');
// Uninstall cleanup runs via Freemius after_uninstall (see Freemius block above).
// register_uninstall_hook(__FILE__, 'chatbot_chatgpt_uninstall');
add_action('upgrader_process_complete', 'chatbot_chatgpt_upgrade_completed', 10, 2);

// Enqueue plugin scripts and styles
function chatbot_chatgpt_enqueue_scripts() {

    global $chatbot_chatgpt_plugin_dir_url;
    global $chatbot_chatgpt_plugin_version;

    global $session_id;
    global $user_id;
    global $page_id;
    global $thread_id;
    global $assistant_id;
    global $kchat_settings;
    global $additional_instructions;
    global $model;
    global $voice;

    global $chatbot_chatgpt_display_style;

    // Enqueue the styles
    wp_enqueue_style('dashicons');
    wp_enqueue_style('chatbot-chatgpt-css', plugins_url('assets/css/chatbot-chatgpt.css', __FILE__), array(), $chatbot_chatgpt_plugin_version, 'all');

    // Now override the default styles with the custom styles - Ver 1.8.1
    chatbot_chatgpt_appearance_custom_css_settings();

    // Enqueue the scripts. DOMPurify is registered first so chatbot-chatgpt.js can depend on it.
    wp_enqueue_script('jquery');
    wp_enqueue_script( 'dompurify', plugin_dir_url(__FILE__) . 'assets/js/purify.min.js', array(), $chatbot_chatgpt_plugin_version, true );
    wp_enqueue_script('chatbot-chatgpt-transcript-download', plugins_url('assets/js/chatbot-transcript-download.js', __FILE__), array(), $chatbot_chatgpt_plugin_version, true);
    wp_enqueue_script('chatbot-chatgpt-conversation-browser', plugins_url('assets/js/chatbot-conversation-browser.js', __FILE__), array(), $chatbot_chatgpt_plugin_version, true);
    wp_enqueue_script('chatbot-chatgpt-js', plugins_url('assets/js/chatbot-chatgpt.js', __FILE__), array('jquery', 'dompurify', 'chatbot-chatgpt-transcript-download', 'chatbot-chatgpt-conversation-browser'), $chatbot_chatgpt_plugin_version, true );

    // Localize the data for user id and page id
    $user_id = get_current_user_id();
    $page_id = get_the_id();

    // Fetch the User ID - Updated Ver 2.0.6 - 2024 07 11
    $user_id = get_current_user_id();
    // Fetch the Kognetiks cookie
    if (empty($session_id) || $session_id == 0) {
        $session_id = kognetiks_get_unique_id();
    }
    // $session_id = kognetiks_get_unique_id();
    if (empty($user_id) || $user_id == 0) {
        $user_id = $session_id;
    }

    // Check if the $kchat_settings array is empty
    if (!$kchat_settings || !is_array($kchat_settings)) {
        $kchat_settings = [];
    }

    // Initial settings
    $kchat_settings = array_merge($kchat_settings, array(
        'user_id' => $user_id,
        'page_id' => $page_id,
        'session_id' => $session_id,
        'thread_id' => $thread_id,
        'assistant_id' => $assistant_id,
        'additional_instructions' => $additional_instructions,
        'model' => $model,
        'voice' => $voice,
        'nonce_timestamp' => time() * 1000, // JavaScript timestamp format
    ), chatbot_chatgpt_get_ajax_nonces());
    
    // Set visitor and logged in user limits - Ver 2.0.1
    $message_quota = chatbot_chatgpt_actor_message_quota( is_user_logged_in() );
    $kchat_settings['chatbot_chatgpt_message_limit_setting'] = esc_attr( $message_quota['limit'] );
    $kchat_settings['chatbot_chatgpt_message_limit_period_setting'] = esc_attr( $message_quota['period'] );
    $kchat_settings['chatbot_chatgpt_display_message_count'] = esc_attr(get_option('chatbot_chatgpt_display_message_count', 'No'));

    // Localize the data for the chatbot - Ver 2.1.1.1
    $kchat_settings = array_merge($kchat_settings, array(
        'chatbot_chatgpt_display_style' => $chatbot_chatgpt_display_style,
        'chatbot_chatgpt_version' => $chatbot_chatgpt_plugin_version,
        'plugins_url' => $chatbot_chatgpt_plugin_dir_url,
        'ajax_url' => admin_url('admin-ajax.php'),
        'user_id' => $user_id,
        'page_id' => $page_id,
        'session_id' => $session_id,
        'thread_id' => $thread_id,
        'assistant_id' => $assistant_id,
        'additional_instructions' => $additional_instructions,
        'model' => $model,
        'voice' => $voice,
        'chatbot_chatgpt_timeout_setting' => (string) chatbot_chatgpt_get_ajax_timeout_seconds(),
        'chatbot_chatgpt_avatar_icon_setting' => esc_attr(get_option('chatbot_chatgpt_avatar_icon_setting', '')),
        'chatbot_chatgpt_custom_avatar_icon_setting' => esc_attr(get_option('chatbot_chatgpt_custom_avatar_icon_setting', '')),
        'chatbot_chatgpt_avatar_greeting_setting' => esc_attr(get_option('chatbot_chatgpt_avatar_greeting_setting', 'Howdy!!! Great to see you today! How can I help you?')),
        'chatbot_chatgpt_force_page_reload' => esc_attr(get_option('chatbot_chatgpt_force_page_reload', 'No')),
        'chatbot_chatgpt_custom_error_message' => esc_attr(get_option('chatbot_chatgpt_custom_error_message', 'Your custom error message goes here.')),
    ));
    
    $kchat_settings_json = wp_json_encode($kchat_settings);

    // Enqueue the main chatbot script - CHANGED TO LOAD ORDER IN V2.1.2
    wp_enqueue_script('chatbot-chatgpt-js', plugins_url('assets/js/chatbot-chatgpt.js', __FILE__), array('jquery', 'dompurify', 'chatbot-chatgpt-transcript-download', 'chatbot-chatgpt-conversation-browser'), $chatbot_chatgpt_plugin_version, true);

    // Add the inline script to define kchat_settings before the main script runs - CHANGED THE LOAD ORDER IN VER 2.1.2
    wp_add_inline_script('chatbot-chatgpt-js', 'if (typeof kchat_settings === "undefined") { var kchat_settings = ' . $kchat_settings_json . '; } else { kchat_settings = ' . $kchat_settings_json . '; }', 'before');
    // FIXME - REMOVED IN V2.1.2
    // wp_add_inline_script('chatbot-chatgpt-local', 'if (typeof kchat_settings === "undefined") { var kchat_settings = ' . $kchat_settings_json . '; } else { kchat_settings = ' . $kchat_settings_json . '; }', 'before');

}
add_action('wp_enqueue_scripts', 'chatbot_chatgpt_enqueue_scripts');

// MathJax configuration for the bundled 3.2.0 build - 2026 11 17
// https://docs.mathjax.org/en/v3.2.2/options/safe.html
// ui/safe is vendored at assets/js/ui/safe.js and is loaded from the plugin, not a CDN.

// Read this plugin's header. Other Kognetiks plugins reuse $chatbot_chatgpt_plugin_version.
function chatbot_chatgpt_mathjax_asset_version() {

    static $chatbot_mathjax_asset_version = null;

    if ( null !== $chatbot_mathjax_asset_version ) {
        return $chatbot_mathjax_asset_version;
    }

    $chatbot_mathjax_asset_version = '2.6.0';
    $plugin_header = file_get_contents( __FILE__, false, null, 0, 8192 );
    if ( is_string( $plugin_header ) && preg_match( '/^[ \t]*\*[ \t]*Version:[ \t]*([^\r\n]+)/mi', $plugin_header, $version_match ) ) {
        $header_version = trim( $version_match[1] );
        if ( '' !== $header_version ) {
            $chatbot_mathjax_asset_version = $header_version;
        }
    }

    return $chatbot_mathjax_asset_version;

}

// Another plugin's MathJax already owns window.MathJax when its script is queued.
// A registered-but-not-queued handle does not print, so it does not take ownership.
function chatbot_chatgpt_foreign_mathjax_is_active() {

    global $wp_scripts;

    if ( ! ( $wp_scripts instanceof WP_Scripts ) ) {
        return false;
    }

    $our_handles = array(
        'chatbot-mathjax-security' => true,
        'chatbot-chatgpt-mathjax'  => true,
    );

    foreach ( $wp_scripts->registered as $handle => $script ) {
        $handle = (string) $handle;
        if ( isset( $our_handles[ $handle ] ) ) {
            continue;
        }

        $src = ( is_object( $script ) && isset( $script->src ) ) ? (string) $script->src : '';
        $handle_match = ( 'mathjax' === $handle || 0 === strpos( $handle, 'mathjax-' ) );
        $src_match = (
            false !== stripos( $src, 'mathjax' )
            || false !== stripos( $src, 'tex-mml-chtml' )
            || false !== stripos( $src, 'tex-chtml' )
            || false !== stripos( $src, 'tex-svg' )
        );
        if ( ! $handle_match && ! $src_match ) {
            continue;
        }

        if ( wp_script_is( $handle, 'enqueued' ) || wp_script_is( $handle, 'done' ) || wp_script_is( $handle, 'queue' ) ) {
            return true;
        }
    }

    return false;

}

function chatbot_chatgpt_mathjax_runtime_config( $script_base_url, $font_url ) {

    return array(
        'loader' => array(
            'load' => array( 'ui/safe' ),
            'paths' => array(
                'mathjax' => (string) $script_base_url,
            ),
        ),
        'startup' => array(
            'typeset' => false,
        ),
        'options' => array(
            'enableMenu' => false,
            'safeOptions' => array(
                'allow' => array(
                    'URLs' => 'safe',
                    'classes' => 'none',
                    'cssIDs' => 'none',
                    'styles' => 'safe',
                ),
                'safeProtocols' => array(
                    'http' => true,
                    'https' => true,
                    'file' => false,
                    'javascript' => false,
                    'data' => false,
                    'vbscript' => false,
                ),
            ),
        ),
        'tex' => array(
            'inlineMath' => array(
                array( '$', '$' ),
                array( '\\(', '\\)' ),
            ),
            'displayMath' => array(
                array( '$$', '$$' ),
                array( '\\[', '\\]' ),
            ),
        ),
        'chtml' => array(
            'fontURL' => (string) $font_url,
        ),
    );

}

// Enqueue MathJax only for a rendered chatbot when glyph rendering is enabled.
// wp_enqueue_scripts cannot see every shortcode, template, or widget render, so
// chatbot_chatgpt_shortcode() calls this while the chatbot markup is produced.
function enqueue_mathjax_with_custom_config() {

    if ( esc_attr( get_option( 'chatbot_chatgpt_enable_mathjax', 'Yes' ) ) !== 'Yes' ) {
        return;
    }

    if ( wp_script_is( 'chatbot-chatgpt-mathjax', 'enqueued' ) || wp_script_is( 'chatbot-chatgpt-mathjax', 'done' ) ) {
        return;
    }

    // A foreign MathJax was already accepted for this request. Do not load a second copy.
    if ( wp_script_is( 'chatbot-mathjax-security', 'enqueued' ) || wp_script_is( 'chatbot-mathjax-security', 'done' ) ) {
        return;
    }

    $mathjax_version = chatbot_chatgpt_mathjax_asset_version();
    $script_base_url = plugin_dir_url( __FILE__ ) . 'assets/js';
    $security_src = $script_base_url . '/chatbot-mathjax-security.js';

    if ( chatbot_chatgpt_foreign_mathjax_is_active() ) {
        // Keep the click guard. Do not configure, wrap, or typeset with the other library.
        wp_enqueue_script( 'chatbot-mathjax-security', $security_src, array(), $mathjax_version, true );
        wp_add_inline_script( 'chatbot-mathjax-security', 'window.chatbotMathJaxForeign = true;', 'before' );
        if ( did_action( 'wp_print_footer_scripts' ) ) {
            wp_print_scripts( 'chatbot-mathjax-security' );
        }
        return;
    }

    $font_url = plugin_dir_url( __FILE__ ) . 'assets/fonts/woff-v2';
    $mathjax_config = chatbot_chatgpt_mathjax_runtime_config( $script_base_url, $font_url );
    $mathjax_config['chatbotOwned'] = true;
    $version_literal = wp_json_encode( $mathjax_version );
    $mathjax_before = 'window.MathJax = ' . wp_json_encode( $mathjax_config ) . ';';
    $mathjax_before .= 'window.MathJax.loader.pathFilters = window.MathJax.loader.pathFilters || [];';
    $mathjax_before .= 'window.MathJax.loader.pathFilters.push([function (data) {';
    $mathjax_before .= 'if (data && typeof data.name === "string" && data.name.indexOf("/ui/safe.js") !== -1 && data.name.indexOf("ver=") === -1) {';
    $mathjax_before .= 'data.name += "?ver=" + encodeURIComponent(' . $version_literal . ');';
    $mathjax_before .= '} return true; }, 30]);';

    wp_enqueue_script( 'chatbot-mathjax-security', $security_src, array(), $mathjax_version, true );
    wp_enqueue_script( 'chatbot-chatgpt-mathjax', $script_base_url . '/tex-mml-chtml.js', array( 'chatbot-mathjax-security' ), $mathjax_version, true );
    wp_add_inline_script( 'chatbot-chatgpt-mathjax', $mathjax_before, 'before' );
    wp_add_inline_script( 'chatbot-chatgpt-mathjax', 'if (window.MathJax) { window.MathJax.chatbotOwned = true; } if (typeof chatbotInstallMathJaxGuard === "function") { chatbotInstallMathJaxGuard(); }', 'after' );

    // A chatbot printed after the footer script queue still receives the guarded library.
    if ( did_action( 'wp_print_footer_scripts' ) ) {
        wp_print_scripts( 'chatbot-chatgpt-mathjax' );
    }

}

// CORS - Cross Origin Resource Sharing - CAUTION: This allows all domains to access the end point - Ver 2.1.2
// function allow_cross_domain_requests() {
//     header("Access-Control-Allow-Origin: *");
//     header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
//     header("Access-Control-Allow-Headers: X-Requested-With");
// }
// add_action('init', 'allow_cross_domain_requests');

// Settings and Deactivation Links - Ver - 1.5.0
if (!function_exists('enqueue_jquery_ui')) {
    function enqueue_jquery_ui() {
        wp_enqueue_style('wp-jquery-ui-dialog');
        wp_enqueue_script('jquery-ui-dialog');
    }
    add_action( 'admin_enqueue_scripts', 'enqueue_jquery_ui' );
}

// Schedule Cleanup of Expired Transients
if (!wp_next_scheduled('chatbot_chatgpt_cleanup_event')) {
    wp_schedule_event(time(), 'daily', 'chatbot_chatgpt_cleanup_event');
}
add_action('chatbot_chatgpt_cleanup_event', 'clean_specific_expired_transients');
add_action('chatbot_chatgpt_cleanup_event', 'chatbot_chatgpt_clear_stuck_visitor_locks');

// Schedule Conversation Log Cleanup - Ver 1.6.7
if (!wp_next_scheduled('chatbot_chatgpt_conversation_log_cleanup_event')) {
    wp_schedule_event(time(), 'daily', 'chatbot_chatgpt_conversation_log_cleanup_event');
}
add_action('chatbot_chatgpt_conversation_log_cleanup_event', 'chatbot_chatgpt_conversation_log_cleanup');

// Transcript downloads are created in the browser. The hourly public-file cleanup is retired
// by chatbot_chatgpt_retire_public_transcript_files() on init.

// Deactivate old hooks - Ver 2.0.1
if(esc_attr(get_option('chatbot_chatgpt_cleanup_old_hooks') !== 'Completed')) {
    // Deactivate old hooks - Ver 2.0.1
    wp_clear_scheduled_hook('chatbot_chatgpt_cleanup_transcripts');
    // Then update the option
    update_option('chatbot_chatgpt_cleanup_old_hooks', 'Completed');
}

// Schedule the audio file cleanup event if it's not already scheduled - Ver 1.9.9
// Schedule the cleanup event if it's not already scheduled
if (!wp_next_scheduled('chatbot_chatgpt_cleanup_audio_files')) {
    wp_schedule_event(time(), 'hourly', 'chatbot_chatgpt_cleanup_audio_files');
}

// Schedule the upload file cleanup event if it's not already scheduled - Ver 1.9.9
// Schedule the cleanup event if it's not already scheduled
if (!wp_next_scheduled('chatbot_chatgpt_cleanup_upload_files')) {
    wp_schedule_event(time(), 'hourly', 'chatbot_chatgpt_cleanup_upload_files');
}

// Schedule the download file cleanup event if it's not already scheduled - Ver 2.0.3
// Schedule the cleanup event if it's not already scheduled
if (!wp_next_scheduled('chatbot_chatgpt_cleanup_download_files')) {
    wp_schedule_event(time(), 'hourly', 'chatbot_chatgpt_cleanup_download_files');
}

// Add the Opean AI Assistant table to the database - Ver 2.0.4
// REMOVED Ver 2.2.7 and MOVED to the activation hook
// create_chatbot_chatgpt_assistants_table();

// Add the Azure Assistants table to the database - Ver 2.2.6
// REMOVED Ver 2.2.7 and MOVED to the activation hook
// create_chatbot_azure_assistants_table();

// Message queue storage lives in chatbot-conversation-keys.php so every caller
// uses the same verified actor key.

function chatbot_chatgpt_process_queue($user_id, $page_id, $session_id, $assistant_id) {
   
    $queue_status = chatbot_chatgpt_get_queue_status($user_id, $page_id, $session_id, $assistant_id);
       
    if (!$queue_status['has_messages']) {
        return false;
    }
    
    $message_data = chatbot_chatgpt_dequeue_message($user_id, $page_id, $session_id, $assistant_id);
    if (!$message_data) {
        return false;
    }

    // Do not set conv_lock here — it caused a race where a second browser request
    // saw the lock, was queued, and never received a response.
    $response = chatbot_chatgpt_process_queued_message($message_data);

    // Recursively process the next message in queue (legacy backlog only)
    chatbot_chatgpt_process_queue($user_id, $page_id, $session_id, $assistant_id);
    
    return true;
    
}

// AJAX handler to get queue status
function chatbot_chatgpt_get_queue_status_ajax() {

    // Security: Verify nonce for CSRF protection
    if (!isset($_POST['chatbot_nonce']) || !wp_verify_nonce($_POST['chatbot_nonce'], 'chatbot_queue_nonce')) {
        wp_send_json_error('Security check failed. Please refresh the page and try again.', 403);
        return;
    }

    $page_id = isset($_POST['page_id']) ? sanitize_text_field(wp_unslash($_POST['page_id'])) : '';
    $session_id = chatbot_chatgpt_bound_request_session_id();
    $assistant_id = isset($_POST['assistant_id']) ? sanitize_text_field(wp_unslash($_POST['assistant_id'])) : '';
    $lock_user_id = chatbot_chatgpt_get_conversation_lock_user_id(get_current_user_id());

    if (!$page_id || !$assistant_id) {
        wp_send_json_error('Missing required parameters');
        return;
    }

    if ($session_id === '' || !verify_session_ownership($session_id)) {
        wp_send_json_error('Unauthorized access to conversation.', 403);
        return;
    }

    $queue_status = chatbot_chatgpt_get_queue_status($lock_user_id, $page_id, $session_id, $assistant_id);
    wp_send_json_success($queue_status);

}

/**
 * True when the id is an Assistants / Responses / Agents / Websearch identifier.
 *
 * @param string $id Candidate assistant / prompt / agent id.
 * @return bool
 */
function chatbot_chatgpt_is_specialized_assistant_id( $id ) {
    $id = (string) $id;
    if ( $id === '' ) {
        return false;
    }
    return str_starts_with( $id, 'asst_' )
        || str_starts_with( $id, 'pmpt_' )
        || str_starts_with( $id, 'ag:' )
        || str_starts_with( $id, 'websearch' );
}

/**
 * Resolve assistant_id / alias / use_assistant_id for API routing and conversation logging.
 * Prefers a specialized id (pmpt_/asst_/ag:/websearch) over a stale "original" alias.
 *
 * @param string $assistant_id Current assistant id (from transient, POST, or queue).
 * @param string $assistant_alias Current assistant alias.
 * @return array{assistant_id:string,assistant_alias:string,use_assistant_id:string}
 */
function chatbot_chatgpt_resolve_assistant_identity( $assistant_id, $assistant_alias ) {

    $assistant_id    = is_string( $assistant_id ) ? $assistant_id : '';
    $assistant_alias = is_string( $assistant_alias ) ? $assistant_alias : '';
    $use_assistant_id = 'No';

    if ( $assistant_alias === 'original' ) {

        // Stale alias with a real specialized id: prefer the specialized id - Ver 2.3.7
        if ( chatbot_chatgpt_is_specialized_assistant_id( $assistant_id ) ) {
            $assistant_alias  = $assistant_id;
            $use_assistant_id = 'Yes';
        } else {
            $use_assistant_id = 'No';
        }

    } elseif ( $assistant_alias === 'primary' ) {

        $assistant_id     = esc_attr( get_option( 'assistant_id' ) );
        $use_assistant_id = 'Yes';

        if ( empty( $assistant_id ) || $assistant_id === 'Please provide the Assistant Id.' ) {
            $assistant_alias  = 'original';
            $use_assistant_id = 'No';
        }

    } elseif ( $assistant_alias === 'alternate' ) {

        $assistant_id     = esc_attr( get_option( 'chatbot_chatgpt_assistant_id_alternate' ) );
        $use_assistant_id = 'Yes';

        if ( empty( $assistant_id ) || $assistant_id === 'Please provide the Assistant Id.' ) {
            $assistant_alias  = 'original';
            $use_assistant_id = 'No';
        }

    } elseif ( chatbot_chatgpt_is_specialized_assistant_id( $assistant_id ) ) {

        $assistant_alias  = $assistant_id;
        $use_assistant_id = 'Yes';

    } elseif ( chatbot_chatgpt_is_specialized_assistant_id( $assistant_alias ) ) {

        $assistant_id     = $assistant_alias;
        $use_assistant_id = 'Yes';

    } else {

        $use_assistant_id = 'No';

    }

    return array(
        'assistant_id'    => $assistant_id,
        'assistant_alias' => $assistant_alias,
        'use_assistant_id'=> $use_assistant_id,
    );

}

function chatbot_chatgpt_process_queued_message($message_data) {

    // This function processes a queued message using the same logic as the main handler
    // but without the AJAX response handling
    
    global $session_id;
    global $user_id;
    global $page_id;
    global $thread_id;
    global $assistant_id;
    global $chatbot_chatgpt_assistant_alias;
    global $kchat_settings;
    global $additional_instructions;
    global $model;
    global $voice;
    global $flow_data;

    $api_key = '';
    $message = $message_data['message'];
    $user_id = $message_data['user_id'];
    $page_id = $message_data['page_id'];
    $session_id = $message_data['session_id'];
    $assistant_id = $message_data['assistant_id'];
    $client_message_id = $message_data['client_message_id'];

    $chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));

    // Get API key and model based on platform choice
    switch ($chatbot_ai_platform_choice) {

        case 'OpenAI':

            $api_key = esc_attr(get_option('chatbot_chatgpt_api_key'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = chatbot_chatgpt_resolve_openai_chat_model();
            break;

        case 'Azure OpenAI':

            $api_key = esc_attr(get_option('chatbot_azure_api_key'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_azure_model_choice', 'gpt-4-1106-preview'));
            break;

        case 'NVIDIA':

            $api_key = esc_attr(get_option('chatbot_nvidia_api_key'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_nvidia_model_choice', chatbot_nvidia_default_model()));
            break;

        case 'Anthropic':

            $api_key = esc_attr(get_option('chatbot_anthropic_api_key'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_anthropic_model_choice', chatbot_anthropic_default_model()));
            break;

        case 'DeepSeek':

            $api_key = esc_attr(get_option('chatbot_deepseek_api_key'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_deepseek_model_choice', 'deepseek-chat'));
            break;

        case 'Google':

            $api_key = esc_attr(get_option('chatbot_google_api_key'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr( chatbot_google_resolve_model() );
            break;

        case 'Markov Chain':

            $api_key = esc_attr(get_option('chatbot_markov_chain_api_key', 'NOT REQUIRED'));
            $model = esc_attr(get_option('chatbot_markov_chain_model_choice', 'markov-chain-flask'));
            break;

        case 'Transformer':

            $api_key = esc_attr(get_option('chatbot_transformer_api_key', 'NOT REQUIRED'));
            $model = esc_attr(get_option('chatbot_transformer_model_choice', 'lexical-context-model'));
            break;

        case 'Local Server':

            $api_key = esc_attr(get_option('chatbot_local_api_key', 'NOT REQUIRED'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_local_model_choice', 'llama3.2-3b-instruct'));
            break;

        case 'Ollama':

            $api_key = chatbot_chatgpt_decrypt_api_key(get_option('chatbot_ollama_api_key', ''));
            $model = sanitize_text_field(get_option('chatbot_ollama_model_choice', ''));
            break;

        case 'Mistral':

            $api_key = esc_attr(get_option('chatbot_mistral_api_key'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_mistral_model_choice', 'mistral-small-latest'));
            break;

        default:

            $api_key = esc_attr(get_option('chatbot_chatgpt_api_key'));
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = chatbot_chatgpt_resolve_openai_chat_model();
            break;

    }

    // Retrieve settings from transients (same as main handler) - Ver 2.3.6
    $kchat_settings['chatbot_chatgpt_display_style'] = get_chatbot_chatgpt_transients( 'display_style', $user_id, $page_id, $session_id);
    $kchat_settings['chatbot_chatgpt_assistant_alias'] = get_chatbot_chatgpt_transients( 'assistant_alias', $user_id, $page_id, $session_id);
    $kchat_settings['assistant_id'] = get_chatbot_chatgpt_transients( 'assistant_id', $user_id, $page_id, $session_id);
    $kchat_settings['thread_id'] = get_chatbot_chatgpt_transients( 'thread_id', $user_id, $page_id, $session_id);
    $kchat_settings['chatbot_chatgpt_model'] = get_chatbot_chatgpt_transients( 'model', $user_id, $page_id, $session_id);
    $kchat_settings['model'] = $kchat_settings['chatbot_chatgpt_model'] ?: $model;
    $kchat_settings['chatbot_chatgpt_voice_option'] = get_chatbot_chatgpt_transients( 'voice', $user_id, $page_id, $session_id);
    $kchat_settings['additional_instructions'] = get_chatbot_chatgpt_transients( 'additional_instructions', $user_id, $page_id, $session_id);
    
    $voice = $kchat_settings['chatbot_chatgpt_voice_option'];
    $model = $kchat_settings['model'] ?: $model;
    $additional_instructions = $kchat_settings['additional_instructions'];
    $chatbot_chatgpt_assistant_alias = $kchat_settings['chatbot_chatgpt_assistant_alias'];
    $openai_instruction_alias = is_string( $chatbot_chatgpt_assistant_alias ) ? $chatbot_chatgpt_assistant_alias : '';

    // DIAG - Diagnostics - Ver 2.4.5
    // back_trace('NOTICE', '$kchat_settings[\'chatbot_chatgpt_assistant_alias\']: ' . $kchat_settings['chatbot_chatgpt_assistant_alias']);
    // back_trace('NOTICE', '$kchat_settings[\'assistant_id\']: ' . $kchat_settings['assistant_id']);
    
    // A queued item keeps the assistant and row it was given. A later page
    // render must not replace either one. An item with no row field is absent,
    // not the page's current row.
    $responses_row_id = null;
    $queue_identity_locked = false;
    $queue_v2_scope = null;
    if ( is_array( $message_data ) && array_key_exists( 'assistant_row_id', $message_data ) ) {
        $queue_row_decision = chatbot_chatgpt_validate_queued_assistant_row( $message_data, 'get_chatbot_chatgpt_assistant_by_key' );
        if ( 'rejected' === $queue_row_decision['result'] ) {
            return $queue_row_decision['error'];
        }
        if ( 'trusted' !== $queue_row_decision['result'] ) {
            return chatbot_chatgpt_assistant_row_unavailable_message();
        }
        $queue_v2_scope = chatbot_chatgpt_conversation_v2_row_scope( $queue_row_decision );
        if ( '' === $queue_v2_scope ) {
            return chatbot_chatgpt_assistant_row_unavailable_message();
        }
        $queue_identity_locked = true;
        if ( isset( $message_data['assistant_id'] ) && is_string( $message_data['assistant_id'] ) ) {
            $assistant_id = $message_data['assistant_id'];
            $chatbot_chatgpt_assistant_alias = $assistant_id;
        }
        $responses_row_id = chatbot_chatgpt_responses_row_id_from_decision( $queue_row_decision );
    } elseif ( is_array( $message_data ) ) {
        $queue_identity_locked = true;
        $queue_v2_scope = 'absent';
        if ( isset( $message_data['assistant_id'] ) && is_string( $message_data['assistant_id'] ) && '' !== $message_data['assistant_id'] ) {
            $assistant_id = $message_data['assistant_id'];
            $chatbot_chatgpt_assistant_alias = $assistant_id;
        }
    }

    // A locked queue item does not take the page transient's assistant.
    if ( ! $queue_identity_locked && !empty($kchat_settings['assistant_id'])) {
        $assistant_id = $kchat_settings['assistant_id'];
    }

    // Prefer a specialized id (pmpt_/asst_/ag:/websearch) when alias is stale "original" - Ver 2.3.7
    $assistant_resolution = chatbot_chatgpt_resolve_assistant_identity( $assistant_id, $chatbot_chatgpt_assistant_alias );
    $assistant_id = $assistant_resolution['assistant_id'];
    $chatbot_chatgpt_assistant_alias = $assistant_resolution['assistant_alias'];
    $use_assistant_id = $assistant_resolution['use_assistant_id'];

    // Assistants / prompts / agents are only implemented for OpenAI, Azure, and Mistral.
    // The assistants-table row ID is not part of this decision.
    // A trusted row supplies the assistant path for an unprefixed external ID - ver 2.6.3.
    $use_assistant_id = chatbot_chatgpt_row_backed_use_assistant_id( $use_assistant_id, $assistant_id, $responses_row_id );
    $use_assistant_id = chatbot_chatgpt_use_assistant_id_for_platform( $chatbot_ai_platform_choice, $use_assistant_id );

    if ( $queue_identity_locked ) {
        $openai_instruction_alias = is_string( $chatbot_chatgpt_assistant_alias ) ? $chatbot_chatgpt_assistant_alias : '';
    }

    // Persist resolved ids so conversation log and later requests stay in sync.
    // A legacy absent item must not replace a different assistant already stored
    // for this page.
    $stored_queue_assistant = ( isset( $kchat_settings['assistant_id'] ) && is_string( $kchat_settings['assistant_id'] ) ) ? $kchat_settings['assistant_id'] : '';
    $legacy_queue_keeps_page_assistant = ( 'absent' === $queue_v2_scope && '' !== $stored_queue_assistant && $stored_queue_assistant !== $assistant_id );
    if ( ! $legacy_queue_keeps_page_assistant && ! empty( $assistant_id ) && $assistant_id !== 'original' ) {
        set_chatbot_chatgpt_transients( 'assistant_id', $assistant_id, $user_id, $page_id, $session_id, null );
        set_chatbot_chatgpt_transients( 'assistant_alias', $chatbot_chatgpt_assistant_alias, $user_id, $page_id, $session_id, null );
    }

    $queue_use_responses_v2 = is_string( $queue_v2_scope )
        && '' !== $queue_v2_scope
        && chatbot_chatgpt_routes_openai_responses( $chatbot_ai_platform_choice, $use_assistant_id, $assistant_id, $responses_row_id );

    // Other providers still log the v1 thread before the call. OpenAI
    // Responses logs the id acquired for this queued request.
    $thread_id = '';
    if ( ! $queue_use_responses_v2 ) {
        $thread_id = get_chatbot_chatgpt_threads($user_id, $session_id, $page_id, $assistant_id);
        append_message_to_conversation_log($session_id, $user_id, $page_id, 'Visitor', $thread_id, $assistant_id, null, $message);
    }

    // Process the message based on platform and use_assistant_id - Ver 2.3.6   
    // Check if we should use assistant_id or regular API
    if ( chatbot_chatgpt_routes_openai_responses( $chatbot_ai_platform_choice, $use_assistant_id, $assistant_id, $responses_row_id ) ) {
        
        // DIAG - Diagnostics - Ver 2.4.5
        // back_trace('NOTICE', 'Using Responses API for Assistant/Prompt ID - Ver 2.4.8');
        // back_trace('NOTICE', 'Assistant ID: ' . $assistant_id);
        // back_trace('NOTICE', 'Use Assistant ID: ' . $use_assistant_id);
        // back_trace('NOTICE', 'Chatbot ChatGPT Assistant Alias: ' . $chatbot_chatgpt_assistant_alias);

        $queued_v2_request = null;
        $response = chatbot_chatgpt_custom_pmpt_call_api($api_key, $message, $assistant_id, '', $session_id, $user_id, $page_id, $client_message_id, $responses_row_id, $openai_instruction_alias, $queue_v2_scope, $queued_v2_request);
        $thread_id = '';
        if ( is_array( $queued_v2_request ) && isset( $queued_v2_request['id'] ) && is_string( $queued_v2_request['id'] ) ) {
            $thread_id = $queued_v2_request['id'];
        }
        append_message_to_conversation_log($session_id, $user_id, $page_id, 'Visitor', $thread_id, $assistant_id, null, $message);

    } elseif ($use_assistant_id == 'Yes' && $chatbot_ai_platform_choice == 'Azure OpenAI') {

        // DIAG - Diagnostics - Ver 2.4.5
        // back_trace('NOTICE', 'Using Azure OpenAI - Ver 2.4.5');
        // back_trace('NOTICE', 'Azure OpenAI ID: ' . $assistant_id);
        // back_trace('NOTICE', 'Use Assistant ID: ' . $use_assistant_id);
        // back_trace('NOTICE', 'Chatbot ChatGPT Assistant Alias: ' . $chatbot_chatgpt_assistant_alias);

        $response = chatbot_azure_custom_gpt_call_api($api_key, $message, $assistant_id, $thread_id, $session_id, $user_id, $page_id, $client_message_id);

    } elseif ($use_assistant_id == 'Yes' && $chatbot_ai_platform_choice == 'Mistral') {

        // DIAG - Diagnostics - Ver 2.4.5
        // back_trace('NOTICE', 'Using Mistral Agent ID - Ver 2.4.5');
        // back_trace('NOTICE', 'Mistral Agent ID: ' . $assistant_id);
        // back_trace('NOTICE', 'Use Assistant ID: ' . $use_assistant_id);
        // back_trace('NOTICE', 'Chatbot ChatGPT Assistant Alias: ' . $chatbot_chatgpt_assistant_alias);

        $response = chatbot_mistral_agent_call_api($api_key, $message, $assistant_id, $thread_id, $session_id, $user_id, $page_id, $client_message_id);

    } else {

        // Use regular API calls (not assistant_id)

        // DIAG - Diagnostics - Ver 2.4.5
        // back_trace('NOTICE', 'Using Regular API - Ver 2.4.5');
        // back_trace('NOTICE', 'Chatbot AI Platform Choice: ' . $chatbot_ai_platform_choice);
        // back_trace('NOTICE', 'Use Assistant ID: ' . $use_assistant_id);
        // back_trace('NOTICE', 'Chatbot ChatGPT Assistant Alias: ' . $chatbot_chatgpt_assistant_alias);

        switch ($chatbot_ai_platform_choice) {

            case 'OpenAI':

                // Determine which OpenAI API to call based on model
                if (chatbot_chatgpt_is_openai_image_model($model)) {
                    $response = chatbot_chatgpt_call_image_api($api_key, $message, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);
                } elseif (str_starts_with($model, 'gpt-4o')) {
                    $response = chatbot_chatgpt_call_omni($api_key, $message, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);
                } elseif (str_starts_with($model, 'gpt')) {
                    $response = chatbot_chatgpt_call_api($api_key, $message, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);
                } elseif (str_starts_with($model, 'tts')) {
                    $response = chatbot_chatgpt_call_tts_api($api_key, $message, $voice, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);
                } elseif (str_starts_with($model, 'whisper')) {
                    $response = chatbot_chatgpt_call_stt_api($api_key, $message);
                } else {
                    $response = chatbot_chatgpt_call_api($api_key, $message, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);
                }
                break;
                
            case 'Azure OpenAI':

                $response = chatbot_call_azure_openai_api($api_key, $message);
                break;
                
            case 'NVIDIA':

                $response = chatbot_nvidia_call_api($api_key, $message);
                break;
                
            case 'Anthropic':

                $response = chatbot_call_anthropic_api($api_key, $message);
                break;
                
            case 'DeepSeek':

                $response = chatbot_call_deepseek_api($api_key, $message);
                break;

            case 'Google':

                $response = chatbot_call_google_api($api_key, $message);
                break;
                
            case 'Markov Chain':

                $response = chatbot_chatgpt_call_markov_chain_api($message);
                break;
                
            case 'Transformer':

                $response = chatbot_chatgpt_call_transformer_model_api($message);
                break;
                
            case 'Local Server':

                $response = chatbot_chatgpt_call_local_model_api($message);
                break;

            case 'Ollama':

                $response = chatbot_chatgpt_call_ollama_model_api($message);
                break;
                
            case 'Mistral':

                // If use_assistant_id is No, use regular Mistral API
                $response = chatbot_chatgpt_call_mistral_api($api_key, $message);
                break;
                
            default:

                $response = chatbot_chatgpt_call_api($api_key, $message, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);
                break;

        }

    }

    // Log the response
    append_message_to_conversation_log($session_id, $user_id, $page_id, 'Chatbot', $thread_id, $assistant_id, null, $response);

    return $response;
}

function chatbot_chatgpt_process_single_message($message_data) {
    // This function contains the core message processing logic
    // It's extracted from the main send_message function
    
    global $session_id;
    global $user_id;
    global $page_id;
    global $thread_id;
    global $assistant_id;
    global $chatbot_chatgpt_assistant_alias;
    global $kchat_settings;
    global $additional_instructions;
    global $model;
    global $voice;
    global $flow_data;

    $api_key  = '';
    $message  = $message_data['message'];
    $user_id  = $message_data['user_id'];
    $page_id  = $message_data['page_id'];
    $session_id        = $message_data['session_id'];
    $assistant_id      = $message_data['assistant_id'];
    $client_message_id = $message_data['client_message_id'];

    $chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));

    // If your core pipeline expects a nonce in $_POST, we can safely provide one here:
    if (!isset($_POST['chatbot_nonce'])) {
        $_POST['chatbot_nonce'] = wp_create_nonce('chatbot_message_nonce');
    }

    // IMPORTANT: pass the full array, not just $message
    $response = chatbot_chatgpt_send_message($message_data);

    return $response;
}

// Handle Ajax requests
function chatbot_chatgpt_send_message() {

    // Security: Verify nonce for CSRF protection
    $nonce_present = isset($_POST['chatbot_nonce']);
    $nonce_valid = false;
    
    if ($nonce_present) {
        $nonce_valid = wp_verify_nonce($_POST['chatbot_nonce'], 'chatbot_message_nonce');
    }
    
    if (!$nonce_present || !$nonce_valid) {

        // Log the security failure for debugging with more detail
        $nonce_status = !$nonce_present ? 'missing' : 'invalid';
        $post_data_sanitized = array();
        foreach ($_POST as $key => $value) {
            // Sanitize POST data for logging (exclude sensitive data)
            if ($key !== 'chatbot_nonce') {
                $post_data_sanitized[$key] = is_string($value) ? substr($value, 0, 100) : $value;
            } else {
                $post_data_sanitized[$key] = $nonce_present ? (strlen($value) > 0 ? '[present]' : '[empty]') : '[missing]';
            }
        }
        
        // DIAG - Diagnostics - Ver 2.4.5
        prod_trace('ERROR', 'Chatbot Security Check Failed - Nonce ' . $nonce_status . '. POST data: ' . print_r($post_data_sanitized, true));
        
        // Enhanced error response with nonce refresh suggestion
        wp_send_json_error(array(
            'message' => 'Security check failed. Please refresh the page and try again.',
            'code' => 'nonce_failed',
            'suggestion' => 'refresh_nonce',
            'nonce_status' => $nonce_status
        ), 403);
        return;

    }

    // Lexical Context Model runs long on large corpora; extend PHP budget before session locks and routing.
    // Generic Apache 500 ~30s with full LCM logs usually means Apache TimeOut — PHP limits alone cannot fix that.
    $early_ai_platform = esc_attr( get_option( 'chatbot_ai_platform_choice', 'OpenAI' ) );
    $early_transformer   = esc_attr( get_option( 'chatbot_transformer_model_choice', 'sentential-context-model' ) );
    if ( $early_ai_platform === 'Transformer' && $early_transformer === 'lexical-context-model' && function_exists( 'transformer_model_lexical_context_lcm_request_extend_time_limit' ) ) {
        transformer_model_lexical_context_lcm_request_extend_time_limit();
    }

    // Security: Get current user and verify authorization
    $current_user = wp_get_current_user();
    $current_user_id = $current_user->ID;
    
    // Kept off the $session_id name until after `global $session_id`. In PHP that
    // keyword rebinds the name and would drop the value verified just above.
    // Logged-in and anonymous requests both have to present this browser's cookie.
    $verified_session_id = chatbot_chatgpt_bound_request_session_id();
    if ( $verified_session_id === '' ) {
        prod_trace( 'ERROR', 'Chatbot Session Validation Failed' );
        wp_send_json_error( 'Unauthorized access to conversation.', 403 );
        return;
    }
    chatbot_chatgpt_capture_context_scope_from_request();

    // Length, burst, and the saved period quota. A refusal does not call the provider.
    $message_spend = chatbot_chatgpt_accept_message_spend( $current_user_id, $verified_session_id );
    if ( is_wp_error( $message_spend ) ) {
        $spend_data   = $message_spend->get_error_data();
        $spend_status = ( is_array( $spend_data ) && isset( $spend_data['status'] ) ) ? (int) $spend_data['status'] : 429;
        wp_send_json_error( $message_spend->get_error_message(), $spend_status );
        return;
    }

    // Global variables
    // Fixed Ver 2.3.6: Set global variables AFTER determining the correct values
    // This ensures the global $user_id is set correctly for logged-in users
    global $session_id;
    global $user_id;
    global $page_id;
    $session_id = is_string( $verified_session_id ) ? $verified_session_id : '';
    
    // Set the global $user_id to the correct value (don't let global declaration overwrite it)
    if ($current_user_id === 0) {
        $user_id = 0; // Anonymous user
    } else {
        $user_id = $current_user_id; // Logged-in user - preserve their WordPress user ID
    }
    global $thread_id;
    global $assistant_id;
    global $chatbot_chatgpt_assistant_alias;
    global $kchat_settings;
    global $additional_instructions;
    global $model;
    global $voice;

    global $flow_data;

    $api_key = '';

    $chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));

    switch ($chatbot_ai_platform_choice) {

        case 'OpenAI':

            $api_key = esc_attr(get_option('chatbot_chatgpt_api_key'));
            // Decrypt the API key - Ver 2.2.6
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = chatbot_chatgpt_resolve_openai_chat_model();
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'Azure OpenAI':

            $api_key = esc_attr(get_option('chatbot_azure_api_key'));
            // Decrypt the API key - Ver 2.2.6
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_azure_model_choice', 'gpt-4-1106-preview'));
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'NVIDIA':

            $api_key = esc_attr(get_option('chatbot_nvidia_api_key'));
            $model = esc_attr(get_option('chatbot_nvidia_model_choice', chatbot_nvidia_default_model()));
            // Decrypt the API key - Ver 2.2.6
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'Anthropic':

            $api_key = esc_attr(get_option('chatbot_anthropic_api_key'));
            // Decrypt the API key - Ver 2.2.6
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_anthropic_model_choice', chatbot_anthropic_default_model()));
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'DeepSeek':

            $api_key = esc_attr(get_option('chatbot_deepseek_api_key'));
            // Decrypt the API key - Ver 2.2.6
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_deepseek_model_choice', 'deepseek-chat'));
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;
        
        case 'Google':

            $api_key = esc_attr(get_option('chatbot_google_api_key'));
            // Decrypt the API key - Ver 2.3.9
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr( chatbot_google_resolve_model() );
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'Markov Chain':

            $api_key = esc_attr(get_option('chatbot_markov_chain_api_key', 'NOT REQUIRED'));
            $model = esc_attr(get_option('chatbot_markov_chain_model_choice', 'markov-chain-flask'));
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'Transformer':

            $api_key = esc_attr(get_option('chatbot_transformer_api_key', 'NOT REQUIRED'));
            $model = esc_attr(get_option('chatbot_transformer_model_choice', 'lexical-context-model'));
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'Local Server':

            $api_key = esc_attr(get_option('chatbot_local_api_key', 'NOT REQUIRED'));
            // Decrypt the API key - Ver 2.2.6
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_local_model_choice', 'llama3.2-3b-instruct'));
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'Ollama':

            $api_key = '';
            $model = sanitize_text_field(get_option('chatbot_ollama_model_choice', ''));
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        case 'Mistral':

            $api_key = esc_attr(get_option('chatbot_mistral_api_key'));
            // Decrypt the API key - Ver 2.2.6
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = esc_attr(get_option('chatbot_mistral_model_choice', 'mistral-small-latest'));
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

        default:

            $api_key = esc_attr(get_option('chatbot_chatgpt_api_key'));
            // Decrypt the API key - Ver 2.2.6
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            $model = chatbot_chatgpt_resolve_openai_chat_model();
            $kchat_settings['chatbot_chatgpt_model'] = $model;
            $kchat_settings['model'] = $model;
            break;

    }

    // Send only clean text via the API - Ver 2.3.7
    // Validate message exists in POST before sanitizing
    if (!isset($_POST['message']) || empty($_POST['message'])) {
        prod_trace('ERROR', 'Chatbot: Message is missing from POST data. POST keys: ' . implode(', ', array_keys($_POST)));
        global $chatbot_chatgpt_fixed_literal_messages;
        $default_message = 'Error: Message is required. Please enter a message and try again.';
        $error_message = isset($chatbot_chatgpt_fixed_literal_messages[15]) 
            ? $chatbot_chatgpt_fixed_literal_messages[15] 
            : $default_message;
        wp_send_json_error($error_message);
        return;
    }
    
    $message = sanitize_text_field($_POST['message']);
    
    // Additional validation - ensure message is not empty after sanitization
    if (empty(trim($message))) {
        prod_trace('ERROR', 'Chatbot: Message is empty after sanitization. Original POST message length: ' . strlen($_POST['message']));
        global $chatbot_chatgpt_fixed_literal_messages;
        $default_message = 'Error: Message cannot be empty. Please enter a message and try again.';
        $error_message = isset($chatbot_chatgpt_fixed_literal_messages[15]) 
            ? $chatbot_chatgpt_fixed_literal_messages[15] 
            : $default_message;
        wp_send_json_error($error_message);
        return;
    }
    
    // DIAG - Diagnostics - Ver 2.4.5
    // prod_trace('NOTICE', 'Chatbot: Processing message - Length: ' . strlen($message) . ', First 50 chars: ' . substr($message, 0, 50));
    
    // Get client message ID if provided
    $client_message_id = isset($_POST['client_message_id']) ? sanitize_text_field($_POST['client_message_id']) : null;

    // Check for missing API key or message
    // if (!$api_key || !$message) {
    if ( !$message ) {
        global $chatbot_chatgpt_fixed_literal_messages;
        // Define a default fallback message
        $default_message = 'Error: Invalid API key or Message. Please check the plugin settings.';
        $error_message = isset($chatbot_chatgpt_fixed_literal_messages[15]) 
            ? $chatbot_chatgpt_fixed_literal_messages[15] 
            : $default_message;
        // Send error response
        wp_send_json_error($error_message);
        return;
    }
    
    // Removed in Ver 1.8.6 - 2024 02 15
    // $thread_id = '';
    // $assistant_id = '';
    // $user_id = '';
    // $page_id = '';
    
    // Check the transient for the Assistant ID - Ver 1.7.2
    // Security: Get page_id from POST (this is safe as it's just identifying the page)
    $page_id = isset($_POST['page_id']) ? sanitize_text_field($_POST['page_id']) : '';
    
    // The session id was bound to the signed cookie above. Do not read POST again.

    // Additional security: Verify the conversation belongs to this user
    if (!verify_conversation_ownership($user_id, $page_id, $session_id)) {
        // Log the conversation ownership validation failure for debugging
        // DIAG - Diagnostics - Ver 2.4.5
        prod_trace( 'ERROR', 'Chatbot Conversation Ownership Validation Failed - User ID: ' . $user_id . ', Page ID: ' . $page_id);
        wp_send_json_error('Unauthorized access to conversation.', 403);
        return;
    }

    $kchat_settings['chatbot_chatgpt_display_style'] = get_chatbot_chatgpt_transients( 'display_style', $user_id, $page_id, $session_id);
    $kchat_settings['chatbot_chatgpt_assistant_alias'] = get_chatbot_chatgpt_transients( 'assistant_alias', $user_id, $page_id, $session_id);
    $kchat_settings['assistant_id'] = get_chatbot_chatgpt_transients( 'assistant_id', $user_id, $page_id, $session_id);
    $kchat_settings['thread_id'] = get_chatbot_chatgpt_transients( 'thread_id', $user_id, $page_id, $session_id);
    $kchat_settings['chatbot_chatgpt_model'] = get_chatbot_chatgpt_transients( 'model', $user_id, $page_id, $session_id);
    $kchat_settings['model'] = $kchat_settings['chatbot_chatgpt_model'];
    $kchat_settings['chatbot_chatgpt_voice_option'] = get_chatbot_chatgpt_transients( 'voice', $user_id, $page_id, $session_id);
    $kchat_settings['additional_instructions'] = get_chatbot_chatgpt_transients( 'additional_instructions', $user_id, $page_id, $session_id);
    $voice = $kchat_settings['chatbot_chatgpt_voice_option'];
    $model = $kchat_settings['chatbot_chatgpt_model'];
    
    $additional_instructions = $kchat_settings['additional_instructions'];
    $chatbot_chatgpt_assistant_alias = $kchat_settings['chatbot_chatgpt_assistant_alias'];
    $openai_instruction_alias = is_string( $chatbot_chatgpt_assistant_alias ) ? $chatbot_chatgpt_assistant_alias : '';

    $assistant_id = isset($kchat_settings['assistant_id']) ? $kchat_settings['assistant_id'] : '';
    $thread_Id = isset($kchat_settings['thread_id']) ? $kchat_settings['thread_id'] : '';
    $model = isset($kchat_settings['chatbot_chatgpt_model']) ? $kchat_settings['chatbot_chatgpt_model'] : '';

    $voice = isset($kchat_settings['chatbot_chatgpt_voice_option']) ? $kchat_settings['chatbot_chatgpt_voice_option'] : '';

    // A stored assistant, including explicit "original", is not replaced by POST.
    // A missing assistant may be filled in memory. Nothing is stored until the
    // row selection is accepted.
    $posted_assistant_present = isset( $_POST['assistant_id'] );
    $posted_assistant_id = $posted_assistant_present ? sanitize_text_field( wp_unslash( $_POST['assistant_id'] ) ) : '';
    $merged_assistant = chatbot_chatgpt_merge_posted_assistant_selection(
        $assistant_id,
        $chatbot_chatgpt_assistant_alias,
        $posted_assistant_present,
        $posted_assistant_id
    );
    $assistant_id = $merged_assistant['assistant_id'];
    $chatbot_chatgpt_assistant_alias = $merged_assistant['assistant_alias'];
    $kchat_settings['assistant_id'] = $assistant_id;
    $kchat_settings['chatbot_chatgpt_assistant_alias'] = $chatbot_chatgpt_assistant_alias;

    // Resolve specialized ids before locking / logging so pmpt_ is not left as "original"
    $assistant_resolution = chatbot_chatgpt_resolve_assistant_identity( $assistant_id, $chatbot_chatgpt_assistant_alias );
    $assistant_id = $assistant_resolution['assistant_id'];
    $chatbot_chatgpt_assistant_alias = $assistant_resolution['assistant_alias'];
    $use_assistant_id = $assistant_resolution['use_assistant_id'];

    // Assistants / prompts / agents are only implemented for OpenAI, Azure, and Mistral.
    // Ignore asst_/pmpt_/ag: on Transformer and other chat-only platforms.
    // The assistants-table row ID is not part of this decision.
    $use_assistant_id = chatbot_chatgpt_use_assistant_id_for_platform( $chatbot_ai_platform_choice, $use_assistant_id );

    $posted_row_present = array_key_exists( 'assistant_row_id', $_POST );
    $posted_row_value = $posted_row_present ? wp_unslash( $_POST['assistant_row_id'] ) : null;
    $server_row_raw = get_chatbot_chatgpt_transients( 'assistant_row_id', $user_id, $page_id, $session_id );
    $server_row_present = ( '' !== $server_row_raw );
    $row_decision = chatbot_chatgpt_validate_assistant_row_selection(
        $posted_row_present,
        $posted_row_value,
        $server_row_present,
        $server_row_present ? $server_row_raw : null,
        $assistant_id,
        'get_chatbot_chatgpt_assistant_by_key'
    );
    if ( 'rejected' === $row_decision['result'] ) {
        wp_send_json_error( $row_decision['error'] );
        return;
    }
    $responses_row_id = chatbot_chatgpt_responses_row_id_from_decision( $row_decision );

    // A trusted assistants-table row makes this an assistant request, even when
    // its external ID has no asst_ or pmpt_ prefix. Platform guard applies again.
    $use_assistant_id = chatbot_chatgpt_row_backed_use_assistant_id( $use_assistant_id, $assistant_id, $responses_row_id );
    $use_assistant_id = chatbot_chatgpt_use_assistant_id_for_platform( $chatbot_ai_platform_choice, $use_assistant_id );

    // OpenAI Responses keeps a stored canonical row when the posted field is
    // omitted. The same positive id is passed into instruction, model, and
    // vector-store resolution. Other platforms do not use this scope.
    $responses_v2_scope = null;
    $responses_v2_generation = '';
    if ( 'OpenAI' === $chatbot_ai_platform_choice
        && 'Yes' === $use_assistant_id
        && function_exists( 'chatbot_chatgpt_routes_openai_responses' )
        && chatbot_chatgpt_routes_openai_responses( $chatbot_ai_platform_choice, $use_assistant_id, $assistant_id, $responses_row_id ) ) {
        $v2_scope_decision = chatbot_chatgpt_conversation_v2_request_scope( $row_decision, $server_row_raw, $server_row_present, $assistant_id, 'get_chatbot_chatgpt_assistant_by_key' );
        if ( 'ok' !== $v2_scope_decision['result'] ) {
            $scope_error = ( isset( $v2_scope_decision['error'] ) && is_string( $v2_scope_decision['error'] ) && '' !== $v2_scope_decision['error'] )
                ? $v2_scope_decision['error']
                : 'Error: The assistant selection could not be confirmed.';
            wp_send_json_error( $scope_error );
            return;
        }
        $responses_v2_scope = $v2_scope_decision['scope'];
        if ( null === $responses_row_id && is_string( $responses_v2_scope ) ) {
            $retained_row_id = (int) $responses_v2_scope;
            if ( $retained_row_id > 0 && (string) $retained_row_id === $responses_v2_scope ) {
                $responses_row_id = $retained_row_id;
            }
        }
    }

    if ( ! empty( $assistant_id ) && $assistant_id !== 'original' ) {
        set_chatbot_chatgpt_transients( 'assistant_id', $assistant_id, $user_id, $page_id, $session_id, null );
        set_chatbot_chatgpt_transients( 'assistant_alias', $chatbot_chatgpt_assistant_alias, $user_id, $page_id, $session_id, null );
    }

    // Get the thread information - Ver 2.0.7
    $thread_id = get_chatbot_chatgpt_threads($user_id, $session_id, $page_id, $assistant_id);
    $kchat_settings['thread_id'] = $thread_id;
    
    // Check if there's already a conversation lock (active processing)
    $conv_lock = chatbot_chatgpt_conversation_processing_lock_key($user_id, $session_id, $page_id, $assistant_id);
    if ($conv_lock === '') {
        wp_send_json_error('Unauthorized access to conversation.', 403);
        return;
    }
    $is_processing = get_transient($conv_lock);
    
    // DIAG - Diagnostics - Ver 2.4.5
    // back_trace('NOTICE', 'Conv Lock: ' . $conv_lock);
    // back_trace('NOTICE', 'Is Processing: ' . $is_processing);
    
    // Clear expired or stuck conversation locks (all users)
    if ($is_processing) {
        $lock_timeout_key = '_transient_timeout_' . $conv_lock;
        $lock_expires = (int) get_option($lock_timeout_key);

        if ($lock_expires > 0 && time() >= $lock_expires) {
            delete_transient($conv_lock);
            $is_processing = false;
            prod_trace('WARNING', 'Cleared expired conversation lock before processing message.');
        } elseif ($current_user_id === 0) {
            // Legacy fallback for visitor locks when timeout option is missing
            if ($lock_expires > 0 && (time() - ($lock_expires - 60)) > 120) {
                delete_transient($conv_lock);
                $is_processing = false;
                prod_trace('WARNING', 'Cleared stale visitor conversation lock before processing message.');
            }
        }
    }
    
    if ($is_processing) {
        global $chatbot_chatgpt_fixed_literal_messages;

        $default_busy = 'The system is busy processing requests. Please wait for the current reply, then try again.';
        $busy_message = isset($chatbot_chatgpt_fixed_literal_messages[19])
            ? $chatbot_chatgpt_fixed_literal_messages[19]
            : $default_busy;

        wp_send_json_success($busy_message);
        return;
    }

    // Clear any orphaned queue from a previous stuck request
    $queue_key = chatbot_chatgpt_message_queue_key($user_id, $session_id, $page_id, $assistant_id);
    if ($queue_key !== '') {
        delete_transient($queue_key);
    }

    // Lock TTL must cover the full API + enhancement time (not 30–60s while AJAX waits up to 240s+)
    $lock_timeout = min(chatbot_chatgpt_get_ajax_timeout_seconds() + 30, 600);
    set_transient($conv_lock, true, $lock_timeout);
    
    foreach ($kchat_settings as $key => $value) {
    }

    // Assistants
    // $chatbot_chatgpt_assistant_alias == 'original'; // Default
    // $chatbot_chatgpt_assistant_alias == 'primary';
    // $chatbot_chatgpt_assistant_alias == 'alternate';
    // $chatbot_chatgpt_assistant_alias == 'asst_xxxxxxxxxxxxxxxxxxxxxxxx'; // GPT Assistant Id
    // $chatbot_chatgpt_assistant_alias == 'pmpt_xxxxxxxxxxxxxxxxxxxxxxxx'; // GPT Prompt Id
    // $chatbot_chatgpt_assistant_alias == 'ag:xxxxxxxxxxxxxxxxxxxxxxxx'; // MistralAgent Id
    // $chatbot_chatgpt_assistant_alias == 'websearch'; // Mistral Websearch Id
    // Resolution via chatbot_chatgpt_resolve_assistant_identity() above - Ver 2.3.7

    // Get any additional instructions - Ver 2.0.9
    $additional_instructions = get_chatbot_chatgpt_transients( 'additional_instructions', $user_id, $page_id, $session_id);

    // Decide whether to use Flow, Assistant or Original ChatGPT
    
    if ($model == 'flow'){

        // Reload the model - BELT & SUSPENDERS
        $kchat_settings['model'] = $model;

        // Get the step from the transient
        $kflow_step = get_chatbot_chatgpt_transients( 'kflow_step', null, null, $session_id);
        if (empty($kflow_step)) {
            $kflow_step = 0; // FIXME - Set to 1 or to zero?
        }

        // $thread_id
        $thread_id = '[answer=' . $kflow_step + 1 . ']';
        
        // Add +1 to $kchat_settings['next_step']
        $kflow_step = $kflow_step + 1;

        // Set the next step
        set_chatbot_chatgpt_transients( 'kflow_step', $kflow_step, null, null, $session_id);

        $thread_id = get_chatbot_chatgpt_threads($user_id, $session_id, $page_id, $assistant_id);
        append_message_to_conversation_log($session_id, $user_id, $page_id, 'Visitor', $thread_id, $assistant_id, null, $message);

        // BELT & SUSPENDERS
        $thread_id = '';

        // Send message to ChatGPT API - Ver 1.6.7
        $response = chatbot_chatgpt_call_flow_api($api_key, $message, null, null, null, null, null, $responses_row_id);

        delete_transient($conv_lock);
        chatbot_chatgpt_process_queue($user_id, $page_id, $session_id, $assistant_id);
        chatbot_chatgpt_remember_last_assistant_message( $session_id, $response );
        wp_send_json_success($response);

    } elseif ($use_assistant_id == 'Yes') {

        $log_responses_v2 = is_string( $responses_v2_scope );
        if ( ! $log_responses_v2 ) {
            $thread_id = get_chatbot_chatgpt_threads($user_id, $session_id, $page_id, $assistant_id);
            append_message_to_conversation_log($session_id, $user_id, $page_id, 'Visitor', $thread_id, $assistant_id, null, $message);
        }

        // Send message to Custom GPT API - Ver 1.6.7
        $chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));

        // Route based on chatbot_ai_platform_choice setting - Ver 2.3.6
        if ($chatbot_ai_platform_choice == 'OpenAI') {

            // Former Assistants (asst_) and hosted Prompts (pmpt_) both use Responses.
            if ( chatbot_chatgpt_routes_openai_responses( $chatbot_ai_platform_choice, $use_assistant_id, $assistant_id, $responses_row_id ) ) {

                $responses_v2_request = null;
                $response = chatbot_chatgpt_custom_pmpt_call_api($api_key, $message, $assistant_id, '', $session_id, $user_id, $page_id, $client_message_id, $responses_row_id, $openai_instruction_alias, $responses_v2_scope, $responses_v2_request);
                $thread_id = '';
                if ( is_array( $responses_v2_request ) && isset( $responses_v2_request['id'] ) && is_string( $responses_v2_request['id'] ) ) {
                    $thread_id = $responses_v2_request['id'];
                }
                if ( is_array( $responses_v2_request ) && isset( $responses_v2_request['generation'] ) && is_string( $responses_v2_request['generation'] ) ) {
                    $responses_v2_generation = $responses_v2_request['generation'];
                }
                append_message_to_conversation_log($session_id, $user_id, $page_id, 'Visitor', $thread_id, $assistant_id, null, $message);

            } else {

                delete_transient($conv_lock);
                wp_send_json_error('ERROR: Invalid Assistant ID');
                return;

            }

        } elseif ($chatbot_ai_platform_choice == 'Azure OpenAI') {

            // Send message to Azure Assistant API - Ver 2.2.6
            $response = chatbot_azure_custom_gpt_call_api($api_key, $message, $assistant_id, $thread_id, $session_id, $user_id, $page_id, $client_message_id);

        } elseif ($chatbot_ai_platform_choice == 'Mistral') {

            // Send message to Mistral Assistant API - Ver 2.2.6
            $response = chatbot_mistral_agent_call_api($api_key, $message, $assistant_id, $thread_id, $session_id, $user_id, $page_id, $client_message_id);
        } else {

            delete_transient($conv_lock);
            wp_send_json_error('ERROR: Invalid AI Platform');
            return;

        }

        // Replace " ." at the end of $response with "."
        $response = str_replace(" .", ".", $response);

        // Use TF-IDF to enhance response
        $chatbot_chatgpt_suppress_learnings = esc_attr(get_option('chatbot_chatgpt_suppress_learnings', 'Random'));
        if ( $chatbot_chatgpt_suppress_learnings != 'None') {
            $response = $response . '<br><br>' . chatbot_chatgpt_enhance_with_tfidf($message);
        }

        if ( ! is_string( $responses_v2_scope ) ) {
            $thread_id = get_chatbot_chatgpt_threads($user_id, $session_id, $page_id, $assistant_id);
        }
        append_message_to_conversation_log($session_id, $user_id, $page_id, 'Chatbot', $thread_id, $assistant_id, null, $response);

        // Clean (erase) the output buffer - Ver 1.6.8
        // Check if output buffering is active before attempting to clean it
        if (ob_get_level() > 0) {
            ob_clean();
            // DIAG - Diagnostics - Ver 2.4.5
            // back_trace('NOTICE', 'Output buffer cleaned');
        } else {
            // Optionally start output buffering if needed for your application
            // ob_start();
            // DIAG - Diagnostics - Ver 2.4.5
            // back_trace('NOTICE', 'Output buffer not cleaned');
        }

        if (str_starts_with($response, 'Error:') || str_starts_with($response, 'Failed:')) {

            global $chatbot_chatgpt_fixed_literal_messages;
            // Define a default fallback message
            $default_message = 'Oops! Something went wrong on our end. Please try again later!';
            $error_message = isset($chatbot_chatgpt_fixed_literal_messages[0]) 
                ? $chatbot_chatgpt_fixed_literal_messages[0] 
                : $default_message;
        
            delete_transient($conv_lock);
            wp_send_json_error($error_message);

        } else {

            // Process response for links and images
            $response = chatbot_chatgpt_check_for_links_and_images($response);
        
            // Append any extra message if configured
            $extra_message = esc_attr(get_option('chatbot_chatgpt_extra_message', ''));
            $response = chatbot_chatgpt_append_extra_message($response, $extra_message);
        
            // Clear conversation lock and process queue BEFORE sending response
            delete_transient($conv_lock);
            chatbot_chatgpt_process_queue($user_id, $page_id, $session_id, $assistant_id);

            chatbot_chatgpt_remember_last_assistant_message( $session_id, $response );
            
            // Send success response. OpenAI Responses keeps the message string and
            // adds the conversation id and generation this request sent.
            if ( is_string( $responses_v2_scope ) && chatbot_chatgpt_routes_openai_responses( $chatbot_ai_platform_choice, $use_assistant_id, $assistant_id, $responses_row_id ) ) {
                wp_send_json_success(
                    array(
                        'message'                  => $response,
                        'conversation_generation'  => $responses_v2_generation,
                        'assistant_id'             => (string) $assistant_id,
                        'row_scope'                => $responses_v2_scope,
                    )
                );
                return;
            }
            wp_send_json_success($response);

        }

    } else {

        // Belt & Suspenders - Ver 2.1.5.1
        if (!isset($kchat_settings['model'])) {
            $kchat_settings['model'] = $model;
        };

        $thread_id = get_chatbot_chatgpt_threads($user_id, $session_id, $page_id, $assistant_id);
        append_message_to_conversation_log($session_id, $user_id, $page_id, 'Visitor', $thread_id, $assistant_id, null, $message);
        
        // If $model starts with 'gpt' then the chatbot_chatgpt_call_api or 'dall' then chatbot_chatgpt_call_image_api
        // TRY NOT TO FETCH MODEL AGAIN
        // $model = esc_attr(get_option('chatbot_chatgpt_model_choice', 'gpt-3.5-turbo'));
        $model = isset($kchat_settings['model']) ? $kchat_settings['model'] : null;
        $voice = isset($kchat_settings['voice']) ? $kchat_settings['voice'] : null;

        $chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));

        switch ($chatbot_ai_platform_choice) {

            case 'OpenAI':

                switch ($model) {

                    case str_starts_with($model, 'gpt-image'):
                    case str_starts_with($model, 'dall'):

                        // Reload the model - BELT & SUSPENDERS
                        $kchat_settings['model'] = $model;
                        // Send message to Image API - Ver 1.9.4
                        $response = chatbot_chatgpt_call_image_api($api_key, $message, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);

                        break;

                    case str_starts_with($model, 'gpt-4o'):

                        // The string 'gpt-4o' is found in $model
                        // Reload the model - BELT & SUSPENDERS
                        $kchat_settings['model'] = $model;
                        // Send message to ChatGPT API - Ver 1.6.7
                        $response = chatbot_chatgpt_call_omni($api_key, $message, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);

                        break;

                    case str_starts_with($model, 'gpt'):
                        
                        // Reload the model - BELT & SUSPENDERS
                        $kchat_settings['model'] = $model;
                        // Send message to ChatGPT API - Ver 1.6.7
                        $response = chatbot_chatgpt_call_api($api_key, $message, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);

                        break;

                    case str_starts_with($model, 'tts'):

                        // Reload the model - BELT & SUSPENDERS
                        $kchat_settings['model'] = $model;
                        $kchat_settings['voice'] = $voice;
                        // Send message to TTS API - Text-to-speech - Ver 1.9.5
                        $response = chatbot_chatgpt_call_tts_api($api_key, $message, $voice, $user_id, $page_id, $session_id, $assistant_id, $client_message_id);

                        break;

                    case str_starts_with($model, 'whisper'):
                        
                        // Reload the model - BELT & SUSPENDERS
                        $kchat_settings['model'] = $model;
                        // Send message to STT API - Speech-to-text - Ver 1.9.6
                        $response = chatbot_chatgpt_call_stt_api($api_key, $message);

                        break;

                }

                break;

            case 'Azure OpenAI':

                $kchat_settings['model'] = $model;
                // Send message to Azure OpenAI API - Ver 2.2.6
                $response = chatbot_call_azure_openai_api($api_key, $message);

                break;

            case 'NVIDIA':

                $kchat_settings['model'] = $model;
                // Send message to NVIDIA API - Ver 2.1.8
                $response = chatbot_nvidia_call_api($api_key, $message);

                break;

            case 'Anthropic':
            
                $kchat_settings['model'] = $model;
                // Send message to Claude API - Ver 2.1.8
                $response = chatbot_call_anthropic_api($api_key, $message);

                break;

            case 'DeepSeek':

                $kchat_settings['model'] = $model;
                // Send message to DeepSeek API - Ver 2.2.2
                $response = chatbot_call_deepseek_api($api_key, $message);

                break;

            case 'Google':

                $kchat_settings['model'] = $model;  
                // Send message to Google API - Ver 2.3.9
                $response = chatbot_call_google_api($api_key, $message);

                break;

            case 'Mistral':

                $kchat_settings['model'] = $model;
                // Send message to Mistral API - Ver 2.3.0
                $response = chatbot_chatgpt_call_mistral_api($api_key, $message);

                break;

            case 'Markov Chain':

                $kchat_settings['model'] = $model;
                // Send message to Markov API - Ver 1.9.7
                $response = chatbot_chatgpt_call_markov_chain_api($message);

                break;

            case 'Transformer':

                $kchat_settings['model'] = $model;
                // Send message to Transformer Model API - Ver 2.2.0
                $response = chatbot_chatgpt_call_transformer_model_api($message);

                break;

            case 'Local Server':

                $kchat_settings['model'] = $model;
                // Send message to Local Model API - Ver 2.2.6
                $response = chatbot_chatgpt_call_local_model_api($message);

                break;

            case 'Ollama':

                $kchat_settings['model'] = $model;
                // Send message to Ollama API - Ver 2.6.4
                $response = chatbot_chatgpt_call_ollama_model_api($message);

                break;

            default:

                $kchat_settings['model'] = $model;
                // Send message to ChatGPT API - Ver 1.6.7
                $response = chatbot_chatgpt_call_api($api_key, $message);

        }
        
        // Defensive programming - Ver 2.2.9
        if (is_array($response)) {
            if (isset($response['response'])) {
                // Likely nested from a mistake — pull the actual content out
                $response = $response['response'];
            } else {
                // Fallback: flatten it all into a string just to be safe
                $response = print_r($response, true);
            }
        }
        
        // Local API errors as JSON success so the UI always clears the typing indicator
        if (in_array($chatbot_ai_platform_choice, array('Local Server', 'Ollama'), true) && is_string($response) && str_starts_with($response, 'Error:')) {
            delete_transient($conv_lock);
            wp_send_json_success($response);
            return;
        }

        $chatbot_chatgpt_suppress_learnings = esc_attr(get_option('chatbot_chatgpt_suppress_learnings', 'Random'));
        if ($chatbot_chatgpt_suppress_learnings != 'None') {
            $response = $response . '<br><br>' . chatbot_chatgpt_enhance_with_tfidf($message);
        }

        $thread_id = get_chatbot_chatgpt_threads($user_id, $session_id, $page_id, $assistant_id);
        append_message_to_conversation_log($session_id, $user_id, $page_id, 'Chatbot', $thread_id, $assistant_id, null, $response);

        $response = chatbot_chatgpt_check_for_links_and_images($response);

        // FIXME - Append extra message - Ver 2.1.1.1.1
        // Danger Will Robinson! Danger!
        $extra_message = esc_attr(get_option('chatbot_chatgpt_extra_message', ''));
        $response = chatbot_chatgpt_append_extra_message($response, $extra_message);

        // Clear conversation lock and process queue BEFORE sending response
        delete_transient($conv_lock);
        chatbot_chatgpt_process_queue($user_id, $page_id, $session_id, $assistant_id);

        chatbot_chatgpt_remember_last_assistant_message( $session_id, $response );
        
        // Return response
        wp_send_json_success($response);

    }

    global $chatbot_chatgpt_fixed_literal_messages;       
    // Define a default fallback message
    $default_message = 'Oops! I fell through the cracks!';
    $error_message = isset($chatbot_chatgpt_fixed_literal_messages[1]) 
        ? $chatbot_chatgpt_fixed_literal_messages[1] 
        : $default_message;

    // Send error response
    wp_send_json_error($error_message);
    
    // Clear conversation lock on error
    delete_transient($conv_lock);

}

// AJAX nonces for the chatbot UI. Unlock/reset only for manage_options. - Ver 2.4.8
function chatbot_chatgpt_get_ajax_nonces() {

    $nonces = array(
        'chatbot_message_nonce' => wp_create_nonce('chatbot_message_nonce'),
        'chatbot_erase_nonce' => wp_create_nonce('chatbot_erase_nonce'),
        'chatbot_queue_nonce' => wp_create_nonce('chatbot_queue_nonce'),
        'chatbot_tts_nonce' => wp_create_nonce('chatbot_tts_nonce'),
        'chatbot_log_error_nonce' => wp_create_nonce('chatbot_log_error_nonce'),
    );

    if ( function_exists( 'chatbot_chatgpt_user_may_upload_files' ) && chatbot_chatgpt_user_may_upload_files() ) {
        $nonces['chatbot_upload_nonce'] = wp_create_nonce( 'chatbot_upload_nonce' );
    }

    if (is_user_logged_in() && current_user_can('manage_options')) {
        $nonces['chatbot_unlock_nonce'] = wp_create_nonce('chatbot_unlock_nonce');
        $nonces['chatbot_reset_nonce'] = wp_create_nonce('chatbot_reset_nonce');
    }

    return $nonces;

}

// Handle nonce refresh requests - Ver 2.3.6
function chatbot_chatgpt_refresh_nonce() {

    $incoming = isset($_POST['chatbot_nonce']) ? sanitize_text_field(wp_unslash($_POST['chatbot_nonce'])) : '';

    if ($incoming === '' || !wp_verify_nonce($incoming, 'chatbot_message_nonce')) {
        wp_send_json_error(array(
            'message' => 'Security check failed. Please refresh the page and try again.',
            'code' => 'nonce_failed',
        ), 403);
        return;
    }

    if (!is_user_logged_in()) {
        $client_ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
        $rate_limit_key = 'chatbot_refresh_nonce_rl_' . (function_exists('wp_fast_hash') ? wp_fast_hash($client_ip) : hash('sha256', $client_ip));
        $current_count = (int) get_transient($rate_limit_key);
        if ($current_count >= 10) {
            wp_send_json_error(array(
                'message' => 'Too many requests. Please try again later.',
                'code' => 'rate_limited',
            ), 429);
            return;
        }
        set_transient($rate_limit_key, $current_count + 1, MINUTE_IN_SECONDS);
    }

    wp_send_json_success(chatbot_chatgpt_get_ajax_nonces());

}

// Clear expired conversation locks from wp_options. Run from daily cleanup cron
// and the admin tool — never on front-end init (table scan/write on every
// anonymous request). Active requests still expire a lock on contention in
// chatbot_chatgpt_send_message(). - Ver 2.3.6
function chatbot_chatgpt_clear_stuck_visitor_locks() {

    global $wpdb;

    // Timeout rows hold a unix expiry. Lock value rows hold 1/true — never
    // compare those to a timestamp (that would delete in-flight locks).
    $expired_time = time() - 120;

    $timeout_names = $wpdb->get_col($wpdb->prepare(
        "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s AND option_value < %d",
        $wpdb->esc_like('_transient_timeout_chatgpt_conv_lock_') . '%',
        $expired_time
    ));

    if (empty($timeout_names) || !is_array($timeout_names)) {
        return;
    }

    foreach ($timeout_names as $timeout_name) {
        $transient_name = str_replace('_transient_timeout_', '', $timeout_name);
        delete_transient($transient_name);
    }

}

// Add admin menu for visitor lock clearing tool - Ver 2.3.6
function chatbot_chatgpt_add_visitor_lock_tool_menu() {

    add_submenu_page(
        'chatbot-chatgpt',
        'Clear Visitor Locks',
        'Clear Visitor Locks',
        'manage_options',
        'chatbot-clear-visitor-locks',
        'chatbot_chatgpt_visitor_lock_tool_page'
    );

}
add_action('admin_menu', 'chatbot_chatgpt_add_visitor_lock_tool_menu');

// Admin page for visitor lock clearing tool
function chatbot_chatgpt_visitor_lock_tool_page() {

    if (isset($_POST['clear_locks']) && wp_verify_nonce($_POST['_wpnonce'], 'clear_visitor_locks')) {
        chatbot_chatgpt_clear_stuck_visitor_locks();
        echo '<div class="notice notice-success"><p>Visitor locks cleared successfully!</p></div>';
    }
    
    echo '<div class="wrap">';
    echo '<h1>Clear Visitor Locks</h1>';
    echo '<p>This tool clears stuck conversation locks that may be preventing visitors from using the chatbot.</p>';
    echo '<p><strong>Use this if visitors are getting "system is busy processing requests" messages.</strong></p>';
    echo '<form method="post">';
    wp_nonce_field('clear_visitor_locks');
    echo '<p><input type="submit" name="clear_locks" class="button-primary" value="Clear All Visitor Locks" onclick="return confirm(\'Are you sure you want to clear all visitor locks?\')"></p>';
    echo '</form>';
    echo '</div>';
}

// Add action to send messages - Ver 1.0.0
add_action('wp_ajax_chatbot_chatgpt_send_message', 'chatbot_chatgpt_send_message');
add_action('wp_ajax_nopriv_chatbot_chatgpt_send_message', 'chatbot_chatgpt_send_message');

// Add action to refresh nonce - Ver 2.3.6
add_action('wp_ajax_chatbot_chatgpt_refresh_nonce', 'chatbot_chatgpt_refresh_nonce');
add_action('wp_ajax_nopriv_chatbot_chatgpt_refresh_nonce', 'chatbot_chatgpt_refresh_nonce');

// Add action to get queue status
add_action('wp_ajax_chatbot_chatgpt_get_queue_status', 'chatbot_chatgpt_get_queue_status_ajax');
add_action('wp_ajax_nopriv_chatbot_chatgpt_get_queue_status', 'chatbot_chatgpt_get_queue_status_ajax');

// Add action to upload files - Ver 1.7.6 (Security: Authentication required)
add_action('wp_ajax_chatbot_chatgpt_upload_files', 'chatbot_chatgpt_upload_files');

// Add action to upload mp3 files - Ver 1.7.6 (Security: Authentication required)
add_action('wp_ajax_chatbot_chatgpt_upload_mp3', 'chatbot_chatgpt_upload_mp3');

// Add action to erase conversation - Ver 1.8.6 (Security: Authentication required)
add_action('wp_ajax_chatbot_chatgpt_erase_conversation', 'chatbot_chatgpt_erase_conversation_handler');
add_action('wp_ajax_nopriv_chatbot_chatgpt_erase_conversation', 'chatbot_chatgpt_erase_conversation_handler');

// Add action to unlock conversation - Ver 2.3.0 (Security: Authentication required)
add_action('wp_ajax_chatbot_chatgpt_unlock_conversation', 'chatbot_chatgpt_unlock_conversation_handler');

// Add action to reset all locks (Security: Authentication required)
add_action('wp_ajax_chatbot_chatgpt_reset_all_locks', 'chatbot_chatgpt_reset_all_locks_handler');

// Add action to reset cache and locks (Security: Authentication required) - Ver 2.3.6
add_action('wp_ajax_chatbot_chatgpt_reset_cache_locks', 'chatbot_chatgpt_reset_cache_locks_handler');

// Read-aloud AJAX (guests and logged-in users) is registered in includes/chatbot-call-openai-api-tts.php.

// Settings and Deactivation - Ver 1.5.0
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'chatbot_chatgpt_plugin_action_links');

// Unlock conversation handler - Ver 2.3.0
function chatbot_chatgpt_unlock_conversation_handler() {
    
    // Security: Check if user has permission to manage options (admin capability)
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Insufficient permissions to unlock conversation.', 403);
        return;
    }

    // Security: Verify nonce for CSRF protection
    if (!isset($_POST['chatbot_nonce']) || !wp_verify_nonce($_POST['chatbot_nonce'], 'chatbot_unlock_nonce')) {
        wp_send_json_error('Security check failed. Please refresh the page and try again.', 403);
        return;
    }
    
    // Get parameters from POST
    $user_id = isset($_POST['user_id']) ? sanitize_text_field($_POST['user_id']) : '';
    $page_id = isset($_POST['page_id']) ? sanitize_text_field($_POST['page_id']) : '';
    $session_id = isset($_POST['session_id']) ? sanitize_text_field($_POST['session_id']) : '';
    $assistant_id = isset($_POST['assistant_id']) ? sanitize_text_field($_POST['assistant_id']) : '';
    
    if ($page_id !== '' && $session_id !== '' && $assistant_id !== '' && $user_id !== '') {
        chatbot_chatgpt_clear_conversation_locks_and_queue( $assistant_id, $user_id, $page_id, $session_id, true );
        // Clear the conversation lock
        $conv_lock = 'chatgpt_conv_lock_' . wp_hash($assistant_id . '|' . $user_id . '|' . $page_id . '|' . $session_id);
        $lock_exists = get_transient($conv_lock);
        $deleted_lock = delete_transient($conv_lock);
        
        // Clear the message queue
        $queue_key = 'chatbot_message_queue_' . wp_hash($assistant_id . '|' . $user_id . '|' . $page_id . '|' . $session_id);
        $queue_exists = get_transient($queue_key);
        $deleted_queue = delete_transient($queue_key);
        
        // Try to clear all possible lock variations
        $possible_locks = [
            'chatgpt_conv_lock_' . wp_hash($assistant_id . '|' . $user_id . '|' . $page_id . '|' . $session_id),
            'chatgpt_conv_lock_' . wp_hash($user_id . '|' . $page_id . '|' . $session_id),
            'chatgpt_conv_lock_' . wp_hash($session_id),
            'chatgpt_conv_lock_' . $session_id,
            'chatgpt_conv_lock_' . $user_id . '_' . $page_id . '_' . $session_id,
            // Additional variations for visitor locks
            'chatgpt_conv_lock_' . wp_hash($assistant_id . '|' . $session_id . '|' . $page_id),
            'chatgpt_conv_lock_' . wp_hash($session_id . '|' . $page_id),
        ];
        
        foreach ($possible_locks as $lock_key) {
            if (get_transient($lock_key)) {
                delete_transient($lock_key);
            }
        }
        
        wp_send_json_success('Conversation unlocked');
    } else {
        wp_send_json_error('Missing parameters');
    }

}

// Global lock reset handler - Ver 2.3.0
function chatbot_chatgpt_reset_all_locks_handler() {
    
    // Security: Check if user has permission to manage options (admin capability)
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Insufficient permissions to reset locks.', 403);
        return;
    }

    // Security: Verify nonce for CSRF protection
    if (!isset($_POST['chatbot_nonce']) || !wp_verify_nonce($_POST['chatbot_nonce'], 'chatbot_reset_nonce')) {
        wp_send_json_error('Security check failed. Please refresh the page and try again.', 403);
        return;
    }
    
    // Get parameters from POST
    $user_id = isset($_POST['user_id']) ? sanitize_text_field($_POST['user_id']) : '';
    $page_id = isset($_POST['page_id']) ? sanitize_text_field($_POST['page_id']) : '';
    $session_id = isset($_POST['session_id']) ? sanitize_text_field($_POST['session_id']) : '';
    $assistant_id = isset($_POST['assistant_id']) ? sanitize_text_field($_POST['assistant_id']) : '';
    
    $cleared_count = 0;
    
    if ($page_id !== '' && $session_id !== '' && $assistant_id !== '' && $user_id !== '') {
        chatbot_chatgpt_clear_conversation_locks_and_queue( $assistant_id, $user_id, $page_id, $session_id, true );
        // Clear all possible lock variations for this conversation
        $possible_locks = [
            'chatgpt_conv_lock_' . wp_hash($assistant_id . '|' . $user_id . '|' . $page_id . '|' . $session_id),
            'chatgpt_conv_lock_' . wp_hash($user_id . '|' . $page_id . '|' . $session_id),
            'chatgpt_conv_lock_' . wp_hash($session_id),
            'chatgpt_conv_lock_' . $session_id,
            'chatgpt_conv_lock_' . $user_id . '_' . $page_id . '_' . $session_id,
            'chatgpt_run_lock_' . wp_hash($assistant_id . '|' . $user_id . '|' . $page_id . '|' . $session_id),
            'chatgpt_run_lock_' . wp_hash($user_id . '|' . $page_id . '|' . $session_id),
            'chatgpt_run_lock_' . wp_hash($session_id),
            'chatgpt_run_lock_' . $session_id,
            'chatgpt_run_lock_' . $user_id . '_' . $page_id . '_' . $session_id,
        ];
        
        foreach ($possible_locks as $lock_key) {
            if (get_transient($lock_key)) {
                delete_transient($lock_key);
                $cleared_count++;
            }
        }
        
        // Clear all possible queue variations
        $possible_queues = [
            'chatbot_message_queue_' . wp_hash($assistant_id . '|' . $user_id . '|' . $page_id . '|' . $session_id),
            'chatbot_message_queue_' . wp_hash($user_id . '|' . $page_id . '|' . $session_id),
            'chatbot_message_queue_' . wp_hash($session_id),
            'chatbot_message_queue_' . $session_id,
            'chatbot_message_queue_' . $user_id . '_' . $page_id . '_' . $session_id,
        ];
        
        foreach ($possible_queues as $queue_key) {
            if (get_transient($queue_key)) {
                delete_transient($queue_key);
                $cleared_count++;
            }
        }
        
        wp_send_json_success('Reset completed - Cleared ' . $cleared_count . ' locks/queues');

    } else {

        wp_send_json_error('Missing parameters');
    
    }

}

// Reset Cache and Locks Handler - Ver 2.3.6
function chatbot_chatgpt_reset_cache_locks_handler() {
    
    // Security: Check if user has permission to manage options (admin capability)
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Insufficient permissions to reset cache and locks.', 403);
        return;
    }

    // Security: Verify nonce for CSRF protection
    if (!isset($_POST['chatbot_nonce']) || !wp_verify_nonce($_POST['chatbot_nonce'], 'chatbot_reset_cache_locks')) {
        wp_send_json_error('Security check failed. Please refresh the page and try again.', 403);
        return;
    }
    
    global $wpdb;
    $cleared_count = 0;
    
    try {
        // Clear all conversation locks
        $lock_patterns = [
            '_transient_chatgpt_conv_lock_%',
            '_transient_timeout_chatgpt_conv_lock_%',
            '_transient_chatgpt_run_lock_%',
            '_transient_timeout_chatgpt_run_lock_%',
            '_transient_chatbot_message_queue_%',
            '_transient_timeout_chatbot_message_queue_%',
            '_transient_chatbot_chatgpt_%',
            '_transient_timeout_chatbot_chatgpt_%'
        ];
        
        foreach ($lock_patterns as $pattern) {
            $result = $wpdb->query($wpdb->prepare(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
                $pattern
            ));
            $cleared_count += $result;
        }
        
        // Clear WordPress object cache if available
        if (function_exists('wp_cache_flush')) {
            wp_cache_flush();
        }
        
        // Clear any file-based caches
        $cache_dirs = [
            WP_CONTENT_DIR . '/cache/',
            WP_CONTENT_DIR . '/uploads/chatbot-chatgpt/',
            plugin_dir_path(__FILE__) . 'cache/',
            plugin_dir_path(__FILE__) . 'audio/',
            plugin_dir_path(__FILE__) . 'downloads/',
            plugin_dir_path(__FILE__) . 'transcripts/'
        ];
        
        foreach ($cache_dirs as $cache_dir) {
            if (is_dir($cache_dir)) {
                if ( basename( rtrim( $cache_dir, '/\\' ) ) === 'transcripts' ) {
                    $removed_transcripts = chatbot_chatgpt_purge_generated_transcript_files( $cache_dir );
                    if ( is_int( $removed_transcripts ) ) {
                        $cleared_count += $removed_transcripts;
                    }
                    continue;
                }
                $files = glob($cache_dir . '*');
                foreach ($files as $file) {
                    if (is_file($file) && filemtime($file) < (time() - 3600)) { // Older than 1 hour
                        wp_delete_file($file);
                        $cleared_count++;
                    }
                }
            }
        }
        
        // Log the action
        $log_message = '[' . gmdate('Y-m-d H:i:s') . '] [Chatbot] [Advanced Reset] Cache and locks reset by admin user ID: ' . get_current_user_id() . ' - Cleared ' . $cleared_count . ' entries';
        chatbot_error_log($log_message);
        
        wp_send_json_success('Cache and locks reset successfully. Cleared ' . $cleared_count . ' entries.');
        
    } catch (Exception $e) {
        $log_message = '[' . gmdate('Y-m-d H:i:s') . '] [Chatbot] [Advanced Reset] Error: ' . $e->getMessage();
        chatbot_error_log($log_message);
        wp_send_json_error('Error resetting cache and locks: ' . $e->getMessage());
    }
}

// Append an extra message to the response - Ver 2.0.9
function chatbot_chatgpt_append_extra_message($response, $extra_message) {

    // Append the extra message to the response
    $response = $response . ' ' . $extra_message;
    return $response;

}

// Crawler aka Knowledge Navigator - Ver 1.6.1
function chatbot_chatgpt_kn_status_activation() {

    add_option('chatbot_chatgpt_kn_status', 'Never Run');
    // clear any old scheduled runs

    if (wp_next_scheduled('crawl_scheduled_event_hook')) {
        wp_clear_scheduled_hook('crawl_scheduled_event_hook');
    }

    // clear the 'knowledge_navigator_scan_hook' hook on plugin activation - Ver 1.6.3
    if (wp_next_scheduled('knowledge_navigator_scan_hook')) {
        // BREAK/FIX - Do not unset the hook - Ver 1.8.5
        // wp_clear_scheduled_hook('knowledge_navigator_scan_hook'); // Clear scheduled runs
    }

}
register_activation_hook(__FILE__, 'chatbot_chatgpt_kn_status_activation');

// Clean Up in Aisle 4
function chatbot_chatgpt_kn_status_deactivation() {

    delete_option('chatbot_chatgpt_kn_status');
    wp_clear_scheduled_hook('knowledge_navigator_scan_hook'); 

}
register_deactivation_hook(__FILE__, 'chatbot_chatgpt_kn_status_deactivation');

// Markov Chain builder - Activation Hook - Ver 2.1.6
function chatbot_markov_chain_status_activation() {

    // Add the option for build status with a default value of 'Never Run'
    add_option('chatbot_markov_chain_build_status', 'Never Run');

    // Clear any old scheduled runs, if present
    if (wp_next_scheduled('chatbot_markov_chain_scan_hook')) {
        // BREAK/FIX - Do not unset the hook - Ver 2.1.6
        // wp_clear_scheduled_hook('chatbot_markov_chain_scan_hook'); // Clear scheduled runs
    }

}
register_activation_hook(__FILE__, 'chatbot_markov_chain_status_activation');

// Clean up scheduled events and options - Deactivation Hook
function chatbot_markov_chain_status_deactivation() {

    // Delete the build status option on deactivation
    delete_option('chatbot_markov_chain_build_status');

    // Clear any scheduled events related to the Markov Chain scan
    wp_clear_scheduled_hook('chatbot_markov_chain_scan_hook');

}
register_deactivation_hook(__FILE__, 'chatbot_markov_chain_status_deactivation');

// Transformer Model builder - Activation Hook - Ver 2.2.0
function chatbot_transformer_model_status_activation() {

    // Add the option for build status with a default value of 'Never Run'
    add_option('chatbot_transformer_model_build_status', 'Never Run');

    // Clear any old scheduled runs, if present
    if (wp_next_scheduled('chatbot_transformer_model_scan_hook')) {
        // BREAK/FIX - Do not unset the hook - Ver 2.2.0
        // wp_clear_scheduled_hook('chatbot_transformer_model_scan_hook'); // Clear scheduled runs
    }

}
register_activation_hook(__FILE__, 'chatbot_transformer_model_status_activation');

// Clean up scheduled events and options - Deactivation Hook
function chatbot_transformer_model_status_deactivation() {

    // Delete the build status option on deactivation
    delete_option('chatbot_transformer_model_build_status');

    // Clear any scheduled events related to the Transformer Model scan
    wp_clear_scheduled_hook('chatbot_transformer_model_scan_hook');

}
register_deactivation_hook(__FILE__, 'chatbot_transformer_model_status_deactivation');

// Function to add a new message and response, keeping only the last five - Ver 1.6.1
function addEntry($transient_name, $newEntry) {

    if ( function_exists( 'chatbot_chatgpt_is_shared_context_history_name' ) && chatbot_chatgpt_is_shared_context_history_name( $transient_name ) ) {
        chatbot_chatgpt_append_context_history_entry( $transient_name, $newEntry );
        return;
    }

    $context_history = get_transient($transient_name);
    if (!$context_history) {
        $context_history = [];
    }

    // Determine the total length of all existing entries
    $totalLength = 0;
    foreach ($context_history as $entry) {
        if (is_string($entry)) {
            $totalLength += strlen($entry);
        } elseif (is_array($entry)) {
            $totalLength += strlen(json_encode($entry)); // Convert to string if an array
        }
    }

    // IDEA - How will the new threading option from OpenAI change how this works?
    // Define thresholds for the number of entries to keep
    $maxEntries = 30; // Default maximum number of entries
    if ($totalLength > 5000) { // Higher threshold
        $maxEntries = 20;
    }
    if ($totalLength > 10000) { // Lower threshold
        $maxEntries = 10;
    }

    while (count($context_history) >= $maxEntries) {
        array_shift($context_history); // Remove the oldest element
    }

    if (is_array($newEntry)) {
        $newEntry = json_encode($newEntry); // Convert the array to a string
    }

    array_push($context_history, $newEntry); // Append the new element
    set_transient($transient_name, $context_history); // Update the transient

}

// Function to return message and response - Ver 1.6.1
function concatenateHistory($transient_name) {
    if ( function_exists( 'chatbot_chatgpt_is_shared_context_history_name' ) && chatbot_chatgpt_is_shared_context_history_name( $transient_name ) ) {
        return implode( ' ', chatbot_chatgpt_read_context_history_entries( $transient_name ) );
    }
    $context_history = get_transient($transient_name);
    if (!$context_history) {
        return ''; // Return an empty string if the transient does not exist
    }
    return implode(' ', $context_history); // Concatenate the array values into a single string
}

// FIXME - MOVE CORE FUNCTIONS TO A SEPARATE FILE, LEAVING ONLY THE HOOKS HERE
// Initialize the Greetings - Ver 1.6.1
function enqueue_greetings_script( $initial_greeting = null, $subsequent_greeting = null) {

    // If user is logged in, then modify greeting if greeting contains "[...]" or remove if not logged in - Ver 1.9.4
    if (is_user_logged_in()) {

        $current_user_id = get_current_user_id();
        $current_user = get_userdata($current_user_id);

        //Do this for Initial Greeting
        if ( empty($initial_greeting) ) {
            $initial_greeting = esc_attr(get_option('chatbot_chatgpt_initial_greeting', 'Hello! How can I help you today?'));
        }

        // Determine what the field name is between the brackets
        $user_field_name = '';
        $user_field_name = substr($initial_greeting, strpos($initial_greeting, '[') + 1, strpos($initial_greeting, ']') - strpos($initial_greeting, '[') - 1);
        // If $initial_greeting contains "[$user_field_name]" then replace with field from DB
        if (strpos($initial_greeting, '[' . $user_field_name . ']') !== false) {
            $initial_greeting = str_replace('[' . $user_field_name . ']', $current_user->$user_field_name, $initial_greeting);
        } else {
            $initial_greeting = str_replace('[' . $user_field_name . ']', '', $initial_greeting);
            // Remove the extra space when two spaces are present
            $initial_greeting = str_replace('  ', ' ', $initial_greeting);
            // Remove the extra space before punctuation including period, comma, exclamation mark, and question mark
            $initial_greeting = preg_replace('/\s*([.,!?])/', '$1', $initial_greeting);
        }

        // Do this for Subsequent Greeting
        if ( empty($subsequent_greeting) ) {
            $subsequent_greeting = esc_attr(get_option('chatbot_chatgpt_subsequent_greeting', 'Hello again! How can I help you?'));
        }

        // Determine what the field name is between the brackets
        $user_field_name = '';
        $user_field_name = substr($subsequent_greeting, strpos($subsequent_greeting, '[') + 1, strpos($subsequent_greeting, ']') - strpos($subsequent_greeting, '[') - 1);
        // If $subsequent_greeting contains "[$user_field_name]" then replace with field from DB
        if (strpos($subsequent_greeting, '[' . $user_field_name . ']') !== false) {
            $subsequent_greeting = str_replace('[' . $user_field_name . ']', $current_user->$user_field_name, $subsequent_greeting);
        } else {
            $subsequent_greeting = str_replace('[' . $user_field_name . ']', '', $subsequent_greeting);
            // Remove the extra space when two spaces are present
            $subsequent_greeting = str_replace('  ', ' ', $subsequent_greeting);
            // Remove the extra space before punctuation including period, comma, exclamation mark, and question mark
            $subsequent_greeting = preg_replace('/\s*([.,!?])/', '$1', $subsequent_greeting);
        }

    } else {

        //Do this for Initial Greeting
        if ( empty($initial_greeting) ) {
            $initial_greeting = esc_attr(get_option('chatbot_chatgpt_initial_greeting', 'Hello! How can I help you today?'));
        }

        $user_field_name = '';
        $user_field_name = substr($initial_greeting, strpos($initial_greeting, '[') + 1, strpos($initial_greeting, ']') - strpos($initial_greeting, '[') - 1 );

        // $initial_greeting = preg_replace('/\s*\[' . preg_quote($user_field_name, '/') . '\]\s*/', '', $initial_greeting);
        $initial_greeting = str_replace('[' . $user_field_name . ']', '', $initial_greeting);
        // Remove the extra space when two spaces are present
        $initial_greeting = str_replace('  ', ' ', $initial_greeting);
        // Remove the extra space before punctuation including period, comma, exclamation mark, and question mark
        $initial_greeting = preg_replace('/\s*([.,!?])/', '$1', $initial_greeting);

        //Do this for Subsequent Greeting
        if ( empty($subsequent_greeting) ) {
            $subsequent_greeting = esc_attr(get_option('chatbot_chatgpt_subsequent_greeting', 'Hello again! How can I help you?'));
        }

        $user_field_name = '';
        $user_field_name = substr($subsequent_greeting, strpos($subsequent_greeting, '[') + 1, strpos($subsequent_greeting, ']') - strpos($subsequent_greeting, '[') - 1);

        // $subsequent_greeting = preg_replace('/\s*\[' . preg_quote($user_field_name, '/') . '\]\s*/', '', $subsequent_greeting);
        $subsequent_greeting = str_replace('[' . $user_field_name . ']', '', $subsequent_greeting);
        // Remove the extra space when two spaces are present
        $subsequent_greeting = str_replace('  ', ' ', $subsequent_greeting);
        // Remove the extra space before punctuation including period, comma, exclamation mark, and question mark
        $subsequent_greeting = preg_replace('/\s*([.,!?])/', '$1', $subsequent_greeting);
        
    }

    $greetings = array(
        'initial_greeting' => $initial_greeting,
        'subsequent_greeting' => $subsequent_greeting,
    );

    return $greetings;

}
add_action('wp_enqueue_scripts', 'enqueue_greetings_script');

// Add the color picker to the adaptive appearance settings section - Ver 1.8.1
function enqueue_color_picker($hook_suffix) {

    global $chatbot_chatgpt_plugin_version;

    // first check that $hook_suffix is appropriate for your admin page
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('my-script-handle', plugin_dir_url(__FILE__) . 'assets/js/chatbot-chatgpt-color-picker.js', array('wp-color-picker'), $chatbot_chatgpt_plugin_version, true);

}
add_action('admin_enqueue_scripts', 'enqueue_color_picker');

// Determine if the plugin is installed
// NOTE: This function is deprecated. Version tracking is now handled via chatbot_chatgpt_version_installed option.
// Kept for backward compatibility but no longer updates the legacy chatbot_chatgpt_plugin_version option.
function kchat_get_plugin_version() {

    global $chatbot_chatgpt_plugin_version;

    if (!function_exists('get_plugin_data')) {
        require_once(ABSPATH . 'wp-admin/includes/plugin.php');
    }

    $plugin_data = get_plugin_data(plugin_dir_path(__FILE__) . 'chatbot-chatgpt.php');
    $plugin_version = $plugin_data['Version'];
    
    // Return version without updating legacy option (chatbot_chatgpt_plugin_version is deprecated)
    return $plugin_version;

}

// DO NOT REMOVE THIS IF, IT IS ESSENTIAL FOR THE AUTOMATIC DEACTIVATION OF THE PLUGIN
}

