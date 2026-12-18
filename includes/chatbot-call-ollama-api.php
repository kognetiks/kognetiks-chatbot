<?php
/**
 * Kognetiks Chatbot - Ollama API
 *
 * This file contains the code for calling a local or remote Ollama server
 * using its native chat endpoint (POST /api/chat) and model list (GET /api/tags).
 *
 * Ollama does not require an API key for local use. An optional Bearer key is
 * sent only when one is saved, for reverse proxies that require one.
 *
 * Reference: https://github.com/ollama/ollama/blob/main/docs/api.md
 *
 * @package chatbot-chatgpt
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die();
}

/**
 * Return the Ollama base URL (no trailing slash).
 *
 * @return string
 */
function chatbot_ollama_get_base_url() {

	$base = chatbot_chatgpt_get_provider_base_url( 'chatbot_ollama_base_url', 'http://127.0.0.1:11434' );
	return untrailingslashit( $base );

}

/**
 * Build the request headers for Ollama. The Authorization header is added only when a key is saved.
 *
 * @return array
 */
function chatbot_ollama_get_headers() {

	$headers = array(
		'Content-Type' => 'application/json',
	);

	$api_key = chatbot_chatgpt_decrypt_api_key( get_option( 'chatbot_ollama_api_key', '' ) );
	if ( is_string( $api_key ) && '' !== trim( $api_key ) ) {
		$headers['Authorization'] = 'Bearer ' . trim( $api_key );
	}

	return $headers;

}

/**
 * Call the Ollama chat endpoint.
 *
 * Returns the assistant text, or a string beginning with "Error:" on failure,
 * which the main send function already handles.
 *
 * @param string      $message           The user message.
 * @param int|null    $user_id           User ID.
 * @param int|null    $page_id           Page ID.
 * @param string|null $session_id        Session ID.
 * @param string|null $assistant_id      Assistant ID (unused by Ollama).
 * @param string|null $client_message_id Client-supplied message UUID for duplicate detection.
 * @return string
 */
function chatbot_chatgpt_call_ollama_model_api( $message, $user_id = null, $page_id = null, $session_id = null, $assistant_id = null, $client_message_id = null ) {

	global $errorResponses;

	// Duplicate detection, as in the other local-style modules.
	$message_uuid = $client_message_id ? $client_message_id : wp_generate_uuid4();
	$duplicate_key = 'chatgpt_message_uuid_' . $message_uuid;
	if ( get_transient( $duplicate_key ) ) {
		return 'Error: Duplicate request detected. Please try again.';
	}
	set_transient( $duplicate_key, true, 120 );

	// Settings.
	$model = sanitize_text_field( get_option( 'chatbot_ollama_model_choice', '' ) );
	if ( '' === $model ) {
		return 'Error: No Ollama model is selected. Choose a model in Settings, then save.';
	}

	$max_tokens  = max( 16, intval( get_option( 'chatbot_ollama_max_tokens_setting', 1000 ) ) );
	$temperature = min( 2.0, max( 0.0, floatval( get_option( 'chatbot_ollama_temperature', 0.8 ) ) ) );
	$top_p       = min( 1.0, max( 0.0, floatval( get_option( 'chatbot_ollama_top_p', 0.95 ) ) ) );
	$num_ctx     = min( 131072, max( 512, intval( get_option( 'chatbot_ollama_num_ctx', 4096 ) ) ) );
	$timeout     = max( 30, intval( get_option( 'chatbot_ollama_timeout_setting', 360 ) ) );
	$context     = sanitize_textarea_field( get_option( 'chatbot_ollama_conversation_context', 'You are a versatile, friendly, and helpful assistant that responds using Markdown syntax.' ) );
	$show_reasoning = ( 'Yes' === get_option( 'chatbot_ollama_show_reasoning', 'No' ) );

	// Budget characters (about 3 per token) so system + history + user + reply fit in num_ctx.
	$template_overhead = 64;
	$budget_chars      = max( 1024, ( $num_ctx - $max_tokens - $template_overhead ) * 3 );

	// Keep the user message within half the budget.
	$max_user_chars = intval( $budget_chars / 2 );
	if ( strlen( $message ) > $max_user_chars ) {
		$message = chatbot_ollama_truncate_chars( $message, $max_user_chars );
	}

	// Keep the system prompt within a quarter of the budget.
	$max_system_chars = intval( $budget_chars / 4 );
	if ( strlen( $context ) > $max_system_chars ) {
		$context = chatbot_ollama_truncate_chars( $context, $max_system_chars );
	}

	// Recent history, newest first, until the budget is used.
	$history      = array();
	$remaining    = $budget_chars - strlen( $context ) - strlen( $message );
	$conversation = chatbot_chatgpt_build_conversation_context( 'standard', 5, $session_id );
	$past         = ( ! empty( $conversation['messages'] ) && is_array( $conversation['messages'] ) ) ? $conversation['messages'] : array();
	for ( $i = count( $past ) - 1; $i >= 0; $i-- ) {
		$entry = $past[ $i ];
		if ( ! isset( $entry['role'], $entry['content'] ) || ! is_string( $entry['content'] ) ) {
			continue;
		}
		$length = strlen( $entry['content'] );
		if ( $length > $remaining ) {
			break;
		}
		array_unshift( $history, array( 'role' => $entry['role'], 'content' => $entry['content'] ) );
		$remaining -= $length;
	}

	$messages = array_merge(
		array( array( 'role' => 'system', 'content' => $context ) ),
		$history,
		array( array( 'role' => 'user', 'content' => $message ) )
	);

	$body = array(
		'model'    => $model,
		'messages' => $messages,
		'stream'   => false,
		'options'  => array(
			'num_ctx'     => $num_ctx,
			'num_predict' => $max_tokens,
			'temperature' => $temperature,
			'top_p'       => $top_p,
		),
	);

	// Native API: reasoning comes back in message.thinking, separate from content.
	// Turn it on only when the user chose to show it; otherwise ask the model not to reason.
	$body['think'] = $show_reasoning;

	$response = wp_remote_post(
		chatbot_ollama_get_base_url() . '/api/chat',
		array(
			'headers'     => chatbot_ollama_get_headers(),
			'body'        => wp_json_encode( $body ),
			'method'      => 'POST',
			'timeout'     => $timeout,
			'data_format' => 'body',
		)
	);

	if ( is_wp_error( $response ) ) {
		prod_trace( 'ERROR', 'Ollama request failed: ' . $response->get_error_message() );
		return 'Error: Could not reach the Ollama server. Check that Ollama is running and the Base URL in Settings is correct.';
	}

	$response_code = wp_remote_retrieve_response_code( $response );
	$raw_body      = wp_remote_retrieve_body( $response );
	$data          = json_decode( $raw_body, true );

	if ( $response_code < 200 || $response_code >= 300 ) {
		$detail = ( is_array( $data ) && isset( $data['error'] ) && is_string( $data['error'] ) ) ? $data['error'] : 'HTTP ' . $response_code;
		prod_trace( 'ERROR', 'Ollama returned HTTP ' . $response_code . ': ' . substr( $detail, 0, 300 ) );
		return 'Error: Ollama returned an error: ' . sanitize_text_field( substr( $detail, 0, 300 ) );
	}

	if ( ! is_array( $data ) ) {
		prod_trace( 'WARNING', 'Ollama response was not valid JSON.' );
		return 'Error: Ollama returned an invalid response.';
	}

	// Identify the user and page, as in the other modules.
	if ( empty( $user_id ) ) {
		$user_id = get_current_user_id();
	}
	if ( empty( $page_id ) ) {
		$page_id = get_the_id();
		if ( empty( $page_id ) ) {
			$page_id = get_the_ID();
		}
	}

	// Token counts: prompt_eval_count = input, eval_count = output.
	$input_tokens  = isset( $data['prompt_eval_count'] ) ? intval( $data['prompt_eval_count'] ) : 0;
	$output_tokens = isset( $data['eval_count'] ) ? intval( $data['eval_count'] ) : 0;
	$total_tokens  = $input_tokens + $output_tokens;

	if ( $input_tokens > 0 ) {
		append_message_to_conversation_log( $session_id, $user_id, $page_id, 'Prompt Tokens', null, null, null, $input_tokens );
	}
	if ( $output_tokens > 0 ) {
		append_message_to_conversation_log( $session_id, $user_id, $page_id, 'Completion Tokens', null, null, null, $output_tokens );
	}
	if ( $total_tokens > 0 ) {
		append_message_to_conversation_log( $session_id, $user_id, $page_id, 'Total Tokens', null, null, null, $total_tokens );
	}

	$response_text = isset( $data['message']['content'] ) && is_string( $data['message']['content'] ) ? $data['message']['content'] : '';

	if ( '' === trim( $response_text ) ) {
		prod_trace( 'WARNING', 'No valid response text found in Ollama response.' );
		$localized_errorResponses = ( get_locale() !== 'en_US' )
			? get_localized_errorResponses( get_locale(), $errorResponses )
			: $errorResponses;
		return $localized_errorResponses[ array_rand( $localized_errorResponses ) ];
	}

	// Clean inline <think> tags (for models that put them in content).
	// The cleaned text, without reasoning, is what goes into the conversation history.
	$response_text = chatbot_ollama_clean_response_text( $response_text, $show_reasoning );
	addEntry( 'chatbot_chatgpt_context_history', $response_text );

	// When the user chose to show reasoning, place the native thinking text above the reply.
	$thinking = ( isset( $data['message']['thinking'] ) && is_string( $data['message']['thinking'] ) ) ? trim( $data['message']['thinking'] ) : '';
	if ( $show_reasoning && '' !== $thinking ) {
		$response_text = chatbot_ollama_format_reasoning( $thinking ) . "\n\n" . $response_text;
	}

	// Note truncation for the reader, as the Local module does.
	if ( isset( $data['done_reason'] ) && 'length' === $data['done_reason'] ) {
		$response_text .= "\n\n[Note: Response may have been truncated. Response truncated by Ollama (done_reason: length).]";
	}

	return $response_text;

}

/**
 * Handle reasoning blocks in a model reply.
 *
 * When reasoning is shown, the text is returned unchanged. When hidden, complete
 * <think>...</think> blocks are removed, and an unclosed <think> block is removed to the end.
 *
 * @param string $text           Raw reply text.
 * @param bool   $show_reasoning Whether the user chose to show reasoning.
 * @return string
 */
function chatbot_ollama_clean_response_text( $text, $show_reasoning ) {

	if ( $show_reasoning ) {
		return trim( $text );
	}

	$text = preg_replace( '/<think>.*?<\/think>/is', '', $text );
	$text = preg_replace( '/<think>.*$/is', '', $text );

	return trim( (string) $text );

}

/**
 * Format reasoning text as Markdown for the chat window.
 *
 * Raw <think> tags are removed by the front end's HTML sanitizer, so the reasoning is
 * shown as a label followed by a blockquote, which the front end renders.
 *
 * @param string $thinking Reasoning text from the model.
 * @return string
 */
function chatbot_ollama_format_reasoning( $thinking ) {

	$lines = preg_split( '/\R/', trim( $thinking ) );
	$quoted = array();
	foreach ( $lines as $line ) {
		$line     = rtrim( $line );
		$quoted[] = ( '' === $line ) ? '>' : '> ' . $line;
	}

	return "**Reasoning**\n\n" . implode( "\n", $quoted );

}

/**
 * Fetch the model names from the Ollama server (GET /api/tags).
 *
 * @return array|WP_Error List of model names, or WP_Error on failure.
 */
function chatbot_ollama_get_models() {

	$response = wp_remote_get(
		chatbot_ollama_get_base_url() . '/api/tags',
		array(
			'headers' => chatbot_ollama_get_headers(),
			'timeout' => 10,
		)
	);

	if ( is_wp_error( $response ) ) {
		prod_trace( 'ERROR', 'Get Ollama models failed: ' . $response->get_error_message() );
		return $response;
	}

	$code = wp_remote_retrieve_response_code( $response );
	if ( $code < 200 || $code >= 300 ) {
		prod_trace( 'ERROR', 'Get Ollama models returned HTTP ' . $code );
		return new WP_Error( 'chatbot_ollama_http_' . $code, 'Ollama returned HTTP ' . $code );
	}

	$data   = json_decode( wp_remote_retrieve_body( $response ), true );
	$models = array();

	if ( is_array( $data ) && isset( $data['models'] ) && is_array( $data['models'] ) ) {
		foreach ( $data['models'] as $m ) {
			if ( ! is_array( $m ) ) {
				continue;
			}
			// Skip embedding-only models, which cannot chat. Older servers may omit capabilities; keep those.
			if ( isset( $m['capabilities'] ) && is_array( $m['capabilities'] ) && ! in_array( 'completion', $m['capabilities'], true ) ) {
				continue;
			}
			$name = isset( $m['name'] ) ? $m['name'] : ( $m['model'] ?? '' );
			if ( is_string( $name ) && '' !== $name ) {
				$models[] = $name;
			}
		}
	}

	return array_values( array_unique( $models ) );

}

/**
 * First chat-capable model installed on the Ollama server.
 *
 * Ollama does not ship a default model. Each server only lists what has been pulled,
 * so the first installed model is used. Successful lookups are cached for 5 minutes.
 * Failed lookups are cached for 60 seconds, so page loads do not wait on an
 * unreachable server on every request.
 *
 * @return string Model name, or '' if none is available.
 */
function chatbot_ollama_first_available_model() {

	$cache_key = 'chatbot_chatgpt_ollama_first_model';
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return (string) $cached;
	}

	$models = chatbot_ollama_get_models();
	if ( is_wp_error( $models ) || empty( $models ) ) {
		set_transient( $cache_key, '', 60 );
		return '';
	}

	set_transient( $cache_key, $models[0], 5 * MINUTE_IN_SECONDS );
	return $models[0];

}

/**
 * Save the first installed model as the Ollama chat model when none is saved.
 * A model the admin has chosen is never overwritten.
 *
 * @return void
 */
function chatbot_ollama_seed_default_model() {

	if ( '' !== (string) get_option( 'chatbot_ollama_model_choice', '' ) ) {
		return;
	}

	$model = chatbot_ollama_first_available_model();
	if ( '' !== $model ) {
		update_option( 'chatbot_ollama_model_choice', $model );
	}

}

/**
 * Truncate text to a character budget without splitting a UTF-8 character.
 *
 * @param string $text      Text to truncate.
 * @param int    $max_chars Maximum length in bytes.
 * @return string
 */
function chatbot_ollama_truncate_chars( $text, $max_chars ) {

	if ( strlen( $text ) <= $max_chars ) {
		return $text;
	}

	$truncated = substr( $text, 0, $max_chars );
	// Drop a partial multibyte character at the end (preg with /u fails on invalid UTF-8).
	while ( '' !== $truncated && ! preg_match( '//u', $truncated ) ) {
		$truncated = substr( $truncated, 0, -1 );
	}

	return $truncated . ' [Context truncated due to length limits]';

}
