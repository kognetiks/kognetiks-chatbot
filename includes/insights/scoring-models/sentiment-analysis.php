<?php
/**
 * Kognetiks Insights - Sentiment Analysis - Ver 1.0.0
 *
 * This file contains the code for the Kognetiks Sentiment Analysis.
 * It handles the sentiment analysis of the conversation.
 * 
 * 
 * @package kognetiks-insights
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die();
}

// Add status tracking option
function kognetiks_insights_get_scoring_status() {
    
    return get_option('kognetiks_insights_scoring_status', 'stopped');

}

function kognetiks_insights_set_scoring_status($status) {

    update_option('kognetiks_insights_scoring_status', $status);

}

// Scoring lock helpers
function kognetiks_insights_is_scoring_locked() {

    return get_option('kognetiks_insights_scoring_lock', false) === '1';

}

function kognetiks_insights_set_scoring_lock($locked = true) {

    update_option('kognetiks_insights_scoring_lock', $locked ? '1' : '0');

}

// Stop the scoring process
function kognetiks_insights_stop_scoring() {

    kognetiks_insights_set_scoring_status('stopped');
    kognetiks_insights_set_scoring_lock(false); // Clear lock on stop

}

// Reset all sentiment scores
function kognetiks_insights_reset_scoring() {

    global $wpdb;
    $table_name = esc_sql( $wpdb->prefix . 'chatbot_chatgpt_conversation_log' );
    // Reset all sentiment scores to NULL
    $wpdb->query("UPDATE $table_name SET sentiment_score = NULL WHERE user_type IN ('Visitor', 'Chatbot')");
    kognetiks_insights_set_scoring_lock(false); // Clear lock on reset

}

// Restart the scoring process
function kognetiks_insights_restart_scoring() {

    kognetiks_insights_set_scoring_status('running');

}

// Score conversations without a sentiment score
function kognetiks_insights_score_conversations_without_sentiment_score() {
    
    global $wpdb;
    $table_name = esc_sql( $wpdb->prefix . 'chatbot_chatgpt_conversation_log' );
    $batch_size = 100; // Process 100 records at a time

    // Get the last scoring date
    $last_scoring_date = get_option('kognetiks_insights_last_scoring_date');
    $date_condition = '';
    if (!empty($last_scoring_date)) {
        $date_condition = $wpdb->prepare(" AND c.interaction_time >= %s", $last_scoring_date);
    }

    // Prevent concurrent runs
    if (kognetiks_insights_is_scoring_locked()) {
        return;
    }

    kognetiks_insights_set_scoring_lock(true);

    // Check if scoring is stopped
    if (kognetiks_insights_get_scoring_status() === 'stopped') {
        kognetiks_insights_set_scoring_lock(false);
        return;
    }

    // Create a temporary table to track processed IDs
    $temp_table = esc_sql( $wpdb->prefix . 'temp_processed_sentiment' );
    $wpdb->query("CREATE TEMPORARY TABLE IF NOT EXISTS $temp_table (id bigint(20) PRIMARY KEY)");

    $total_processed = 0;
    $batch_number = 1;

    do {
        // Check if scoring has been stopped
        if (kognetiks_insights_get_scoring_status() === 'stopped') {
            break;
        }

        // Query for the next batch of records that haven't been processed
        $conversations = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT c.* FROM $table_name c 
                LEFT JOIN $temp_table t ON c.id = t.id 
                WHERE t.id IS NULL 
                AND (c.sentiment_score IS NULL OR c.sentiment_score = '' OR c.sentiment_score = 0)
                AND (c.user_type = 'Visitor' OR c.user_type = 'Chatbot')
                $date_condition
                ORDER BY c.id ASC 
                LIMIT %d",
                $batch_size
            ),
            ARRAY_A
        );

        if (empty($conversations)) {
            break;
        }

        foreach ($conversations as $conversation) {
            // Check if scoring has been stopped
            if (kognetiks_insights_get_scoring_status() === 'stopped') {
                break;
            }

            $message_text = $conversation['message_text'];
            $sentiment_score = kognetiks_insights_compute_sentiment_score($message_text);

            // Update the conversation with the sentiment score
            $wpdb->update(
                $table_name,
                array('sentiment_score' => $sentiment_score),
                array('id' => $conversation['id'])
            );

            // Mark this ID as processed
            $wpdb->insert($temp_table, array('id' => $conversation['id']));
        }

        $total_processed += count($conversations);
        $batch_number++;

    } while (count($conversations) > 0);

    // Clean up temporary table
    $wpdb->query("DROP TEMPORARY TABLE IF EXISTS $temp_table");

    // Set status to stopped when complete
    kognetiks_insights_set_scoring_status('stopped');
    kognetiks_insights_set_scoring_lock(false); // Clear lock at end

    // Set the last scoring date/time in the options table
    update_option('kognetiks_insights_last_scoring_date', current_time('mysql'));

}

// Score conversations without a sentiment score
function kognetiks_insights_score_conversations_without_sentiment_score_ai_based() {

    global $wpdb;
    $table_name = esc_sql( $wpdb->prefix . 'chatbot_chatgpt_conversation_log' );
    $batch_size = 100; // Process 100 records at a time

    // Get the last scoring date
    $last_scoring_date = get_option('kognetiks_insights_last_scoring_date');
    $date_condition = '';
    if (!empty($last_scoring_date)) {
        $date_condition = $wpdb->prepare(" AND interaction_time >= %s", $last_scoring_date);
    }

    // Prevent concurrent runs
    if (kognetiks_insights_is_scoring_locked()) {
        return;
    }
    kognetiks_insights_set_scoring_lock(true);

    // Check if scoring is stopped
    if (kognetiks_insights_get_scoring_status() === 'stopped') {
        kognetiks_insights_set_scoring_lock(false);
        return;
    }

    // Check if any conversations have not been scored
    $conversations = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $table_name 
            WHERE (sentiment_score IS NULL OR sentiment_score = '' OR sentiment_score = 0)
            AND (user_type = 'Visitor' OR user_type = 'Chatbot')
            $date_condition
            ORDER BY id ASC
            LIMIT %d",
            $batch_size
        ),
        ARRAY_A
    );

    // If there are no conversations to score, set the status to stopped
    if (empty($conversations)) {
        kognetiks_insights_set_scoring_status('stopped');
        kognetiks_insights_set_scoring_lock(false);
        return;
    }

    // If there are conversations to score, set the status to running
    kognetiks_insights_set_scoring_status('running');

    $total_processed = 0;
    $batch_number = 1;

    do {
        // Check if scoring has been stopped
        if (kognetiks_insights_get_scoring_status() === 'stopped') {
            break;
        }
        // Query for the next batch of records with empty or NULL sentiment scores (no OFFSET!)
        $conversations = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table_name 
                WHERE (sentiment_score IS NULL OR sentiment_score = '' OR sentiment_score = 0) 
                AND (user_type = 'Visitor' OR user_type = 'Chatbot')
                $date_condition
                ORDER BY id ASC
                LIMIT %d",
                $batch_size
            ),
            ARRAY_A
        );

        if (empty($conversations)) {
            break;
        }
        foreach ($conversations as $conversation) {
            // Check if scoring has been stopped
            if (kognetiks_insights_get_scoring_status() === 'stopped') {
                break;
            }
            $message_text = $conversation['message_text'];
            $sentiment_score = $conversation['sentiment_score'];
            // Score the conversation using the sentiment analysis model
            $sentiment_score = kognetiks_insights_compute_sentiment_score_ai_based($message_text);
            // Update the conversation with the sentiment score
            $wpdb->update(
                $table_name,
                array('sentiment_score' => $sentiment_score),
                array('id' => $conversation['id'])
            );
        }
        $total_processed += count($conversations);
        $batch_number++;
    } while (count($conversations) > 0);

    // Set status to stopped when complete
    kognetiks_insights_set_scoring_status('stopped');
    kognetiks_insights_set_scoring_lock(false); // Clear lock at end

}

// Get the scoring control mode (Manual/Automated)
function kognetiks_insights_get_scoring_control_mode() {
    
    return get_option('kognetiks_insights_scoring_control', 'Manual');

}

// Schedule the automated scoring cron job
function kognetiks_insights_schedule_scoring_cron() {

    if (!wp_next_scheduled('kognetiks_insights_automated_scoring')) {
        wp_schedule_event(time(), 'hourly', 'kognetiks_insights_automated_scoring');
    }

}

// Unschedule the automated scoring cron job
function kognetiks_insights_unschedule_scoring_cron() {

    $timestamp = wp_next_scheduled('kognetiks_insights_automated_scoring');
    if ($timestamp) {
        wp_unschedule_event($timestamp, 'kognetiks_insights_automated_scoring');
    }

}

// Cron job callback function
function kognetiks_insights_automated_scoring_callback() {

    // Only run if scoring control is set to Automated
    if (kognetiks_insights_get_scoring_control_mode() === 'Automated') {
        kognetiks_insights_score_conversations_without_sentiment_score();
    } else {
        // If somehow the cron job is still running but mode is Manual, unschedule it
        kognetiks_insights_unschedule_scoring_cron();
    }

}
add_action('kognetiks_insights_automated_scoring', 'kognetiks_insights_automated_scoring_callback');

// Set the scoring control mode (Manual/Automated)
function kognetiks_insights_set_scoring_control_mode($mode) {

    if (!in_array($mode, ['Manual', 'Automated'])) {
        return false;
    }

    $current_mode = kognetiks_insights_get_scoring_control_mode();
    
    // Update the option in the database
    update_option('kognetiks_insights_scoring_control', $mode);

    // Handle cron job based on mode change
    if ($mode === 'Automated' && $current_mode !== 'Automated') {
        // Switching to Automated - schedule the cron job
        kognetiks_insights_schedule_scoring_cron();
    } elseif ($mode === 'Manual' && $current_mode !== 'Manual') {
        // Switching to Manual - unschedule the cron job
        kognetiks_insights_unschedule_scoring_cron();
    }

    return true;

}

// Cleanup function to unschedule cron job on plugin deactivation
function kognetiks_insights_deactivate() {

    kognetiks_insights_unschedule_scoring_cron();

}
register_deactivation_hook(__FILE__, 'kognetiks_insights_deactivate');

// Wrapper function to compute sentiment score using either simple or AI-based method
function kognetiks_insights_compute_sentiment_score($message_text) {

    // Get the scoring method from options
    $scoring_method = get_option('kognetiks_insights_scoring_method', 'simple');
    
    if ($scoring_method === 'ai_based') {
        // FIXME - AI-based scoring is future functionality
        // $score = kognetiks_insights_compute_sentiment_score_ai_based($message_text);
    } else {
        $score = kognetiks_insights_compute_sentiment_score_simple($message_text);
    }
    
    // Format score to one decimal place using standard rounding
    return round($score, 1);
    
}

// Compute the sentiment score for a message using a simple algorithm
function kognetiks_insights_compute_sentiment_score_simple($message_text) {

    global $sentiment_words, $negator_words, $intensifier_words;
    
    // Convert to lowercase and remove punctuation
    $message_text = strtolower($message_text);
    $message_text = preg_replace('/[^\w\s]/', ' ', $message_text);
    
    // Split into words
    $tokens = preg_split('/\s+/', $message_text, -1, PREG_SPLIT_NO_EMPTY);
    
    $score = 0;
    $count = 0;
    $negator = false;
    
    foreach ($tokens as $word) {

        // Check for negators
        if (in_array($word, $negator_words)) {
            $negator = true;
            continue;
        }
        
        // Check for intensifiers
        $intensity = 1;
        if (isset($intensifier_words[$word])) {
            $intensity = $intensifier_words[$word];
            continue;
        }
        
        // Check for sentiment words
        if (isset($sentiment_words[$word])) {
            $word_score = $sentiment_words[$word];
            // Apply negator if present
            if ($negator) {
                $word_score = -$word_score;
                $negator = false;
            }
            // Apply intensity
            $word_score *= $intensity;
            $score += $word_score;
            $count++;
        }
    }
    
    if ($count === 0) return 0.0;
    
    // Normalize score to -1.0 to 1.0
    $normalized_score = $score / ($count * 5); // assuming max abs score = 5
    return max(min($normalized_score, 1.0), -1.0);

}   

// Compute the sentiment score for a message using an AI model
/**
 * POST a JSON request for a sentiment call. Returns the decoded body, or an empty array on failure.
 * Keys and response bodies are never logged.
 *
 * @param string $url     Endpoint URL.
 * @param array  $headers Request headers.
 * @param array  $body    Request body (encoded as JSON).
 * @return array
 */
function kognetiks_insights_sentiment_post( $url, $headers, $body ) {

    $response = wp_remote_post(
        $url,
        array(
            'headers'     => $headers,
            'body'        => wp_json_encode( $body ),
            'method'      => 'POST',
            'timeout'     => 60,
            'data_format' => 'body',
        )
    );

    if ( is_wp_error( $response ) ) {
        prod_trace( 'ERROR', 'Sentiment request failed: ' . $response->get_error_message() );
        return array();
    }

    $code = wp_remote_retrieve_response_code( $response );
    if ( $code < 200 || $code >= 300 ) {
        prod_trace( 'ERROR', 'Sentiment request returned HTTP ' . $code );
        return array();
    }

    $data = json_decode( wp_remote_retrieve_body( $response ), true );
    return is_array( $data ) ? $data : array();

}

/**
 * Headers for a Bearer-authenticated JSON request. The key is omitted when blank.
 *
 * @param string $api_key Decrypted API key (may be blank).
 * @return array
 */
function kognetiks_insights_sentiment_bearer_headers( $api_key ) {

    $headers = array( 'Content-Type' => 'application/json' );
    if ( is_string( $api_key ) && '' !== trim( $api_key ) ) {
        $headers['Authorization'] = 'Bearer ' . trim( $api_key );
    }
    return $headers;

}

/**
 * Call an OpenAI-compatible chat completions endpoint and return the reply text.
 * Used by OpenAI, Azure OpenAI, DeepSeek, Mistral, NVIDIA, and the Local (JAN.AI) server.
 *
 * @param string $url     Full chat completions URL.
 * @param array  $headers Request headers.
 * @param string $model   Model name.
 * @param string $prompt  Prompt text.
 * @param string $token_param Token limit field name ('max_tokens' or 'max_completion_tokens').
 * @return string
 */
function kognetiks_insights_chat_completions_text( $url, $headers, $model, $prompt, $token_param = 'max_tokens' ) {

    $body = array(
        'model'      => (string) $model,
        'messages'   => array( array( 'role' => 'user', 'content' => $prompt ) ),
        $token_param => 256,
    );
    if ( 'max_tokens' === $token_param ) {
        $body['temperature'] = 0;
    }

    $data = kognetiks_insights_sentiment_post( $url, $headers, $body );
    return isset( $data['choices'][0]['message']['content'] ) && is_string( $data['choices'][0]['message']['content'] )
        ? $data['choices'][0]['message']['content']
        : '';

}

/**
 * Read a sentiment score (-1 to 1) from model text. Returns 0 when no number is found.
 *
 * @param string $text Model reply.
 * @return float
 */
function kognetiks_insights_sentiment_score_from_text( $text ) {

    if ( preg_match( '/-?\d+(?:\.\d+)?/', (string) $text, $matches ) ) {
        return (float) $matches[0];
    }
    return 0.0;

}

// OpenAI - Chat Completions API
function kognetiks_insights_openai_api_call( $api_key, $prompt, $model = '' ) {
    $base = rtrim( chatbot_chatgpt_get_provider_base_url( 'chatbot_chatgpt_base_url', 'https://api.openai.com/v1' ), '/' );
    if ( empty( $model ) ) {
        $model = chatbot_chatgpt_resolve_openai_chat_model();
    }
    $text = kognetiks_insights_chat_completions_text( $base . '/chat/completions', kognetiks_insights_sentiment_bearer_headers( $api_key ), $model, $prompt, 'max_completion_tokens' );
    return kognetiks_insights_sentiment_score_from_text( $text );
}

// Anthropic - Messages API
function kognetiks_insights_anthropic_api_call( $api_key, $prompt, $model = '' ) {
    $base    = rtrim( chatbot_chatgpt_get_provider_base_url( 'chatbot_anthropic_base_url', 'https://api.anthropic.com/v1' ), '/' );
    $headers = array(
        'x-api-key'         => $api_key,
        'anthropic-version' => '2023-06-01',
        'Content-Type'      => 'application/json',
    );
    if ( empty( $model ) ) {
        $model = chatbot_anthropic_default_model();
    }
    $body = array(
        'model'      => $model,
        'max_tokens' => 256,
        'messages'   => array( array( 'role' => 'user', 'content' => $prompt ) ),
    );
    $data = kognetiks_insights_sentiment_post( $base . '/messages', $headers, $body );
    $text = ( isset( $data['content'][0]['text'] ) && is_string( $data['content'][0]['text'] ) ) ? $data['content'][0]['text'] : '';
    return kognetiks_insights_sentiment_score_from_text( $text );
}

// Azure OpenAI - the endpoint includes the resource, deployment, and API version
function kognetiks_insights_azure_api_call( $api_key, $prompt, $model = '' ) {
    $headers = array(
        'api-key'      => trim( (string) $api_key ),
        'Content-Type' => 'application/json',
    );
    $text = kognetiks_insights_chat_completions_text( get_chat_completions_api_url(), $headers, $model, $prompt );
    return kognetiks_insights_sentiment_score_from_text( $text );
}

// Google Gemini - generateContent API (key sent in a header, not the URL)
function kognetiks_insights_google_api_call( $api_key, $prompt, $model = '' ) {
    $base  = rtrim( chatbot_chatgpt_get_provider_base_url( 'chatbot_google_base_url', 'https://generativelanguage.googleapis.com/v1beta' ), '/' );
    $base  = preg_replace( '#/models$#', '', $base );
    $model = ! empty( $model ) ? chatbot_google_resolve_model( $model ) : chatbot_google_resolve_model();
    $headers = array(
        'x-goog-api-key' => trim( (string) $api_key ),
        'Content-Type'   => 'application/json',
    );
    $body = array(
        'contents'         => array( array( 'role' => 'user', 'parts' => array( array( 'text' => $prompt ) ) ) ),
        'generationConfig' => array( 'maxOutputTokens' => 256, 'temperature' => 0 ),
    );
    $data  = kognetiks_insights_sentiment_post( $base . '/models/' . $model . ':generateContent', $headers, $body );
    $text  = '';
    if ( isset( $data['candidates'][0]['content']['parts'] ) && is_array( $data['candidates'][0]['content']['parts'] ) ) {
        foreach ( $data['candidates'][0]['content']['parts'] as $part ) {
            if ( isset( $part['text'] ) && is_string( $part['text'] ) ) {
                $text .= $part['text'];
            }
        }
    }
    return kognetiks_insights_sentiment_score_from_text( $text );
}

// DeepSeek - OpenAI-compatible
function kognetiks_insights_deepseek_api_call( $api_key, $prompt, $model = '' ) {
    $base  = rtrim( chatbot_chatgpt_get_provider_base_url( 'chatbot_deepseek_base_url', 'https://api.deepseek.com' ), '/' );
    $model = ! empty( $model ) ? $model : 'deepseek-chat';
    $text  = kognetiks_insights_chat_completions_text( $base . '/chat/completions', kognetiks_insights_sentiment_bearer_headers( $api_key ), $model, $prompt );
    return kognetiks_insights_sentiment_score_from_text( $text );
}

// Mistral - OpenAI-compatible
function kognetiks_insights_mistral_api_call( $api_key, $prompt, $model = '' ) {
    $base  = rtrim( chatbot_chatgpt_get_provider_base_url( 'chatbot_mistral_base_url', 'https://api.mistral.ai/v1' ), '/' );
    $model = ! empty( $model ) ? $model : 'mistral-small-latest';
    $text  = kognetiks_insights_chat_completions_text( $base . '/chat/completions', kognetiks_insights_sentiment_bearer_headers( $api_key ), $model, $prompt );
    return kognetiks_insights_sentiment_score_from_text( $text );
}

// NVIDIA - OpenAI-compatible
function kognetiks_insights_nvidia_api_call( $api_key, $prompt, $model = '' ) {
    $base = rtrim( chatbot_chatgpt_get_provider_base_url( 'chatbot_nvidia_base_url', 'https://integrate.api.nvidia.com/v1' ), '/' );
    $text = kognetiks_insights_chat_completions_text( $base . '/chat/completions', kognetiks_insights_sentiment_bearer_headers( $api_key ), $model, $prompt );
    return kognetiks_insights_sentiment_score_from_text( $text );
}

// Local Server (JAN.AI) - OpenAI-compatible; the key is optional
function kognetiks_insights_local_api_call( $api_key, $prompt, $model = '' ) {
    $base = rtrim( chatbot_chatgpt_get_provider_base_url( 'chatbot_local_base_url', 'http://127.0.0.1:1337/v1' ), '/' );
    $text = kognetiks_insights_chat_completions_text( $base . '/chat/completions', kognetiks_insights_sentiment_bearer_headers( $api_key ), $model, $prompt );
    return kognetiks_insights_sentiment_score_from_text( $text );
}

// Ollama - native chat endpoint (uses the Ollama module's URL and optional key)
function kognetiks_insights_ollama_api_call( $api_key, $prompt, $model = '' ) {
    $body = array(
        'model'    => (string) $model,
        'messages' => array( array( 'role' => 'user', 'content' => $prompt ) ),
        'stream'   => false,
        'think'    => false,
        'options'  => array( 'num_predict' => 256, 'temperature' => 0 ),
    );
    $data = kognetiks_insights_sentiment_post( chatbot_ollama_get_base_url() . '/api/chat', chatbot_ollama_get_headers(), $body );
    $text = ( isset( $data['message']['content'] ) && is_string( $data['message']['content'] ) ) ? $data['message']['content'] : '';
    return kognetiks_insights_sentiment_score_from_text( $text );
}

function kognetiks_insights_compute_sentiment_score_ai_based($message_text) {

    // Get the AI Platform Choice from the options table
    $ai_platform_choice = get_option('chatbot_ai_platform_choice');

    // Get the AI Model from the options table
    switch ($ai_platform_choice) {  
        case 'OpenAI':
            $ai_model_choice = chatbot_chatgpt_resolve_openai_chat_model();
            break;
        case 'Anthropic':
            $ai_model_choice = get_option('chatbot_anthropic_model_choice');
            break;
        case 'Azure OpenAI':
            $ai_model_choice = get_option('chatbot_azure_model_choice');
            break;
        case 'DeepSeek':
            $ai_model_choice = get_option('chatbot_deepseek_model_choice');
            break;
        case 'Google':
            $ai_model_choice = chatbot_google_resolve_model();
            break;
        case 'Mistral':
            $ai_model_choice = get_option('chatbot_mistral_model_choice');
            break;  
        case 'NVIDIA':
            $ai_model_choice = get_option('chatbot_nvidia_model_choice');
            break;
        case 'Local Server':
            $ai_model_choice = get_option('chatbot_local_model_choice');
            break;
        case 'Ollama':
            $ai_model_choice = get_option('chatbot_ollama_model_choice');
            break;
        default:
            $ai_model_choice = chatbot_chatgpt_resolve_openai_chat_model( '' );
    }

    $sentiment_prompt = 'You are a sentiment analysis model. Your task is to analyze the sentiment of the message and return only the (no other text)score between -1.0 and 1.0. -1.0 is negative, 0 is neutral, and 1.0 is positive. Rate this message from -1.0 to 1.0: ';
    
    // Initialize sentiment score
    $sentiment_score = 0;
    
    // Get the API Key from the options table
    switch ($ai_platform_choice) {
        case 'OpenAI':
            $api_key = get_option('chatbot_chatgpt_api_key');
            // Decrypt the API Key
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            // Call OpenAI API
            $sentiment_score = kognetiks_insights_openai_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        case 'Anthropic':
            $api_key = get_option('chatbot_anthropic_api_key');
            // Decrypt the API Key
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            // Call Anthropic API
            $sentiment_score = kognetiks_insights_anthropic_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        case 'Azure OpenAI':
            $api_key = get_option('chatbot_azure_api_key');
            // Decrypt the API Key
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            // Call Azure OpenAI API
            $sentiment_score = kognetiks_insights_azure_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        case 'Google':
            $api_key = get_option('chatbot_google_api_key');
            // Decrypt the API Key
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            // Call Google API
            $sentiment_score = kognetiks_insights_google_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        case 'DeepSeek':
            $api_key = get_option('chatbot_deepseek_api_key');
            // Decrypt the API Key
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            // Call DeepSeek API
            $sentiment_score = kognetiks_insights_deepseek_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        case 'Mistral':
            $api_key = get_option('chatbot_mistral_api_key');
            // Decrypt the API Key
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            // Call Mistral API
            $sentiment_score = kognetiks_insights_mistral_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        case 'NVIDIA':
            $api_key = get_option('chatbot_nvidia_api_key');
            // Decrypt the API Key
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            // Call NVIDIA API
            $sentiment_score = kognetiks_insights_nvidia_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        case 'Local Server':
            $api_key = get_option('chatbot_local_api_key');
            // Decrypt the API Key
            $api_key = chatbot_chatgpt_decrypt_api_key($api_key);
            // Call the Local Server API
            $sentiment_score = kognetiks_insights_local_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        case 'Ollama':
            // Call the Ollama API (key and URL come from the Ollama settings)
            $sentiment_score = kognetiks_insights_ollama_api_call($api_key, $sentiment_prompt . $message_text, $ai_model_choice);
            break;
        default:
            // If no platform is selected, return neutral sentiment
            $sentiment_score = 0;
            break;
    }

    // Ensure the sentiment score is a valid number between -1 and 1
    $sentiment_score = floatval($sentiment_score);
    if ($sentiment_score < -1) $sentiment_score = -1;
    if ($sentiment_score > 1) $sentiment_score = 1;

    // Return the sentiment score
    return $sentiment_score;

}
