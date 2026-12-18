<?php
/**
 * Kognetiks Chatbot - Settings - API/Ollama Page
 *
 * This file contains the code for the Ollama settings page. Ollama is a separate
 * platform from JAN.AI ("Local Server"), and uses its own chatbot_ollama_* options.
 *
 * @package chatbot-chatgpt
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die();
}

// Default Ollama base URL (local install).
function chatbot_ollama_default_base_url() {
	return 'http://127.0.0.1:11434';
}

/**
 * Connection status for the Ollama platform (used by the API test on platform change).
 *
 * Calls GET /api/tags, which does not load a model, so it is quick.
 *
 * @return string Status text beginning with "Success:" or "Error:".
 */
function chatbot_ollama_connection_status() {

	$base  = chatbot_ollama_get_base_url();
	$model = sanitize_text_field( get_option( 'chatbot_ollama_model_choice', '' ) );

	$models = chatbot_ollama_get_models();
	if ( is_wp_error( $models ) ) {
		return 'Error: Unable to reach the Ollama server at ' . $base . '. Check that Ollama is running and the Base URL is correct. (' . $models->get_error_message() . ')';
	}

	if ( empty( $models ) ) {
		return 'Error: The Ollama server has no models installed. Install one with "ollama pull <model>".';
	}

	if ( '' === $model ) {
		return 'Error: No Ollama model is selected. Choose a model in Settings > API/Ollama.';
	}

	if ( ! in_array( $model, $models, true ) ) {
		return 'Error: The model "' . $model . '" is not installed on the Ollama server. Choose an installed model in Settings > API/Ollama.';
	}

	return 'Success: Connection to the Ollama server was successful!';

}

// API/Ollama settings section callback
function chatbot_ollama_model_settings_section_callback( $args ) {
	?>
	<p><?php esc_html_e( 'Configure the chatbot to use an Ollama server for chat generation. Ollama runs models on your own computer or a server you control. Choose a model after the Base URL is set and saved.', 'chatbot-chatgpt' ); ?></p>
	<p><strong><?php esc_html_e( 'NOTE', 'chatbot-chatgpt' ); ?></strong>: <?php esc_html_e( 'Ollama does not need an API key for models that run on your own machine. Leave the key blank unless a reverse proxy or remote Ollama host requires one, or you use Ollama cloud models through an Ollama API key.', 'chatbot-chatgpt' ); ?></p>
	<p><b><i><?php esc_html_e( "Don't forget to click", 'chatbot-chatgpt' ); ?></i> <code><?php esc_html_e( 'Save Settings', 'chatbot-chatgpt' ); ?></code> <i><?php esc_html_e( 'to save any changes you make.', 'chatbot-chatgpt' ); ?></i></b></p>
	<p style="background-color: #e0f7fa; padding: 10px;"><b><?php esc_html_e( 'For an explanation of the API/Ollama settings and additional documentation please click', 'chatbot-chatgpt' ); ?> <a href="?page=chatbot-chatgpt&amp;tab=support&amp;dir=api-ollama-settings&amp;file=api-ollama-settings.md"><?php esc_html_e( 'here', 'chatbot-chatgpt' ); ?></a>.</b></p>
	<?php
}

// Connection section callback (API key and Base URL)
function chatbot_ollama_api_model_general_section_callback( $args ) {
	?>
	<p><?php esc_html_e( 'Leave the API key blank for a local Ollama server. Enter one only if your Ollama host requires it, such as a remote host or Ollama cloud models.', 'chatbot-chatgpt' ); ?></p>
	<?php
}

// Optional API key field
function chatbot_ollama_api_key_callback( $args ) {
	chatbot_chatgpt_render_api_key_input( 'chatbot_ollama_api_key' );
}

// Base URL field
function chatbot_ollama_base_url_callback( $args ) {
	$base_url = esc_attr( get_option( 'chatbot_ollama_base_url', chatbot_ollama_default_base_url() ) );
	?>
	<input type="text" id="chatbot_ollama_base_url" name="chatbot_ollama_base_url" value="<?php echo esc_attr( $base_url ); ?>" class="regular-text">
	<p class="description"><?php echo esc_html( sprintf( /* translators: %s: default Ollama base URL */ __( 'Default: %s', 'chatbot-chatgpt' ), chatbot_ollama_default_base_url() ) ); ?></p>
	<?php
}

// Chat settings section callback
function chatbot_ollama_api_model_chat_settings_section_callback( $args ) {
	?>
	<p><?php esc_html_e( 'Configure the settings used for chat requests. Model choices come from your Ollama server. The first message after loading a model can take a while, so increase the Ollama timeout under Advanced if needed.', 'chatbot-chatgpt' ); ?></p>
	<ul style="list-style-type: disc; list-style-position: inside; padding-left: 1em;">
		<li><code>&#91;chatbot&#93;</code> - <?php esc_html_e( 'Default chat model, style is floating', 'chatbot-chatgpt' ); ?></li>
		<li><code>&#91;chatbot style="floating" model="qwen4:35b-a3b"&#93;</code> - <?php esc_html_e( 'Style is floating, specific model', 'chatbot-chatgpt' ); ?></li>
	</ul>
	<?php
}

// Model dropdown, filled from the Ollama server (GET /api/tags)
function chatbot_ollama_chat_model_choice_callback( $args ) {

	$model_choice = sanitize_text_field( get_option( 'chatbot_ollama_model_choice', '' ) );
	$models       = chatbot_ollama_get_models();

	if ( is_wp_error( $models ) ) {
		// Server unreachable: let the admin type a model name so settings can still be saved.
		?>
		<input type="text" id="chatbot_ollama_model_choice" name="chatbot_ollama_model_choice" value="<?php echo esc_attr( $model_choice ); ?>" class="regular-text">
		<p class="description" style="color: #d63638;">
			<strong><?php esc_html_e( 'Connection Error:', 'chatbot-chatgpt' ); ?></strong>
			<?php echo esc_html( sprintf( /* translators: %s: error message */ __( 'Could not load models from Ollama (%s). Check that Ollama is running and the Base URL is correct, or type a model name.', 'chatbot-chatgpt' ), $models->get_error_message() ) ); ?>
		</p>
		<?php
		return;
	}

	if ( '' !== $model_choice && ! in_array( $model_choice, $models, true ) ) {
		// Keep the saved choice visible even if it is no longer installed.
		array_unshift( $models, $model_choice );
	}

	?>
	<select id="chatbot_ollama_model_choice" name="chatbot_ollama_model_choice">
		<?php if ( empty( $models ) ) : ?>
			<option value=""><?php esc_html_e( 'No models installed', 'chatbot-chatgpt' ); ?></option>
		<?php endif; ?>
		<?php foreach ( $models as $model ) : ?>
			<option value="<?php echo esc_attr( $model ); ?>" <?php selected( $model_choice, $model ); ?>><?php echo esc_html( $model ); ?></option>
		<?php endforeach; ?>
	</select>
	<p class="description">
		<?php esc_html_e( 'Choose the model Ollama should use for chat requests. The list comes from your Ollama server. Install more models with "ollama pull <model>". Save changes to apply your selection.', 'chatbot-chatgpt' ); ?>
	</p>
	<?php
}

// Max tokens (replies), 100 to 10000 in steps of 100
function chatbot_ollama_max_tokens_setting_callback( $args ) {
	$max_tokens = esc_attr( get_option( 'chatbot_ollama_max_tokens_setting', '1000' ) );
	?>
	<select id="chatbot_ollama_max_tokens_setting" name="chatbot_ollama_max_tokens_setting">
		<?php for ( $i = 100; $i <= 10000; $i += 100 ) : ?>
			<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $max_tokens, (string) $i ); ?>><?php echo esc_html( $i ); ?></option>
		<?php endfor; ?>
	</select>
	<p class="description"><?php esc_html_e( 'Maximum length of each reply, in tokens.', 'chatbot-chatgpt' ); ?></p>
	<?php
}

// Conversation context (system prompt)
function chatbot_ollama_conversation_context_callback( $args ) {
	$context = get_option( 'chatbot_ollama_conversation_context' );
	if ( empty( $context ) ) {
		$context = 'You are a versatile, friendly, and helpful assistant that responds using Markdown syntax.';
		update_option( 'chatbot_ollama_conversation_context', $context );
	}
	?>
	<textarea id="chatbot_ollama_conversation_context" name="chatbot_ollama_conversation_context" rows="5" cols="50" maxlength="12500"><?php echo esc_textarea( $context ); ?></textarea>
	<p class="description"><?php esc_html_e( 'Instructions that tell the model how to respond.', 'chatbot-chatgpt' ); ?></p>
	<?php
}

// Temperature, 0.01 to 2.00
function chatbot_ollama_temperature_callback( $args ) {
	$temperature = number_format( (float) get_option( 'chatbot_ollama_temperature', 0.8 ), 2, '.', '' );
	?>
	<select id="chatbot_ollama_temperature" name="chatbot_ollama_temperature">
		<?php for ( $i = 1; $i <= 200; $i++ ) : $value = number_format( $i / 100, 2, '.', '' ); ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $temperature, $value ); ?>><?php echo esc_html( $value ); ?></option>
		<?php endfor; ?>
	</select>
	<?php
}

// Top P, 0.01 to 1.00
function chatbot_ollama_top_p_callback( $args ) {
	$top_p = number_format( (float) get_option( 'chatbot_ollama_top_p', 0.95 ), 2, '.', '' );
	?>
	<select id="chatbot_ollama_top_p" name="chatbot_ollama_top_p">
		<?php for ( $i = 1; $i <= 100; $i++ ) : $value = number_format( $i / 100, 2, '.', '' ); ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $top_p, $value ); ?>><?php echo esc_html( $value ); ?></option>
		<?php endfor; ?>
	</select>
	<?php
}

// Context window sent to Ollama (num_ctx)
function chatbot_ollama_num_ctx_callback( $args ) {
	$num_ctx = (int) get_option( 'chatbot_ollama_num_ctx', 4096 );
	$sizes   = array( 2048, 4096, 8192, 16384, 32768, 65536 );
	if ( ! in_array( $num_ctx, $sizes, true ) ) {
		$sizes[] = $num_ctx;
		sort( $sizes );
	}
	?>
	<select id="chatbot_ollama_num_ctx" name="chatbot_ollama_num_ctx">
		<?php foreach ( $sizes as $size ) : ?>
			<option value="<?php echo esc_attr( $size ); ?>" <?php selected( $num_ctx, $size ); ?>><?php echo esc_html( number_format_i18n( $size ) ); ?></option>
		<?php endforeach; ?>
	</select>
	<p class="description"><?php esc_html_e( 'Context window requested from Ollama, in tokens. Larger values use more memory. The plugin trims history to fit this size.', 'chatbot-chatgpt' ); ?></p>
	<?php
}

// Advanced section callback
function chatbot_ollama_api_model_advanced_section_callback( $args ) {
	?>
	<p><strong><?php esc_html_e( 'CAUTION', 'chatbot-chatgpt' ); ?></strong>: <?php esc_html_e( 'Configure the advanced settings for the Ollama platform. Enter the Base URL of your Ollama server. Use the default for Ollama on this computer. For a remote server, the address must use https (for example, a reverse proxy in front of Ollama). Plain http is allowed only for localhost.', 'chatbot-chatgpt' ); ?></p>
	<?php
}

// Timeout, 30 to 600 seconds in steps of 30
function chatbot_ollama_timeout_setting_callback( $args ) {
	$timeout = esc_attr( get_option( 'chatbot_ollama_timeout_setting', 360 ) );
	?>
	<select id="chatbot_ollama_timeout_setting" name="chatbot_ollama_timeout_setting">
		<?php for ( $i = 30; $i <= 600; $i += 30 ) : ?>
			<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $timeout, (string) $i ); ?>><?php echo esc_html( $i ); ?></option>
		<?php endfor; ?>
	</select>
	<p class="description"><?php esc_html_e( 'Seconds to wait for Ollama. Loading a large model the first time can take minutes.', 'chatbot-chatgpt' ); ?></p>
	<?php
}

// Show or hide reasoning
function chatbot_ollama_show_reasoning_callback( $args ) {
	$show = get_option( 'chatbot_ollama_show_reasoning', 'No' );
	?>
	<select id="chatbot_ollama_show_reasoning" name="chatbot_ollama_show_reasoning">
		<option value="No" <?php selected( $show, 'No' ); ?>><?php esc_html_e( 'No - hide reasoning', 'chatbot-chatgpt' ); ?></option>
		<option value="Yes" <?php selected( $show, 'Yes' ); ?>><?php esc_html_e( 'Yes - show reasoning above the reply', 'chatbot-chatgpt' ); ?></option>
	</select>
	<p class="description"><?php esc_html_e( 'Some models (for example, thinking models) reason before they answer. Choose Yes to show that reasoning above each reply. Reasoning uses extra time and tokens.', 'chatbot-chatgpt' ); ?></p>
	<?php
}

// Sanitizers

// Base URL: https for remote hosts, http only for localhost (existing plugin rule).
function chatbot_ollama_sanitize_base_url( $value ) {
	return chatbot_chatgpt_sanitize_provider_base_url( $value, 'chatbot_ollama_base_url', chatbot_ollama_default_base_url() );
}

// Optional API key (encrypted, blank keeps the stored key).
function chatbot_ollama_sanitize_api_key( $value ) {
	return chatbot_chatgpt_sanitize_api_key_option( $value, 'chatbot_ollama_api_key' );
}

// Model name: plain text, empty allowed.
function chatbot_ollama_sanitize_model_choice( $value ) {
	return sanitize_text_field( (string) $value );
}

// Show reasoning: Yes or No only.
function chatbot_ollama_sanitize_show_reasoning( $value ) {
	return ( 'Yes' === $value ) ? 'Yes' : 'No';
}

// Context window: a whole number between 512 and 131072.
function chatbot_ollama_sanitize_num_ctx( $value ) {
	return min( 131072, max( 512, intval( $value ) ) );
}

// Register API settings
function chatbot_ollama_api_settings_init() {

	// Sections
	add_settings_section(
		'chatbot_ollama_settings_section',
		'API/Ollama Settings',
		'chatbot_ollama_model_settings_section_callback',
		'chatbot_ollama_model_settings_general'
	);

	add_settings_section(
		'chatbot_ollama_api_model_general_section',
		'Ollama API Settings',
		'chatbot_ollama_api_model_general_section_callback',
		'chatbot_ollama_api_model_general'
	);

	add_settings_section(
		'chatbot_ollama_api_model_chat_settings_section',
		'Chat Settings',
		'chatbot_ollama_api_model_chat_settings_section_callback',
		'chatbot_ollama_api_model_chat_settings'
	);

	add_settings_section(
		'chatbot_ollama_api_model_advanced_section',
		'Advanced API Settings',
		'chatbot_ollama_api_model_advanced_section_callback',
		'chatbot_ollama_api_model_advanced'
	);

	// Options (sanitize callbacks)
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_base_url', array( 'sanitize_callback' => 'chatbot_ollama_sanitize_base_url' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_api_key', array( 'sanitize_callback' => 'chatbot_ollama_sanitize_api_key' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_model_choice', array( 'sanitize_callback' => 'chatbot_ollama_sanitize_model_choice' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_max_tokens_setting', array( 'sanitize_callback' => 'absint' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_conversation_context', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_temperature', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_top_p', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_num_ctx', array( 'sanitize_callback' => 'chatbot_ollama_sanitize_num_ctx' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_timeout_setting', array( 'sanitize_callback' => 'absint' ) );
	register_setting( 'chatbot_ollama_api_model', 'chatbot_ollama_show_reasoning', array( 'sanitize_callback' => 'chatbot_ollama_sanitize_show_reasoning' ) );

	// Fields: connection (API key only, as on the Local page)
	add_settings_field( 'chatbot_ollama_api_key', __( 'API Key (optional)', 'chatbot-chatgpt' ), 'chatbot_ollama_api_key_callback', 'chatbot_ollama_api_model_general', 'chatbot_ollama_api_model_general_section' );

	// Fields: chat
	add_settings_field( 'chatbot_ollama_model_choice', __( 'Model', 'chatbot-chatgpt' ), 'chatbot_ollama_chat_model_choice_callback', 'chatbot_ollama_api_model_chat_settings', 'chatbot_ollama_api_model_chat_settings_section' );
	add_settings_field( 'chatbot_ollama_max_tokens_setting', __( 'Max Tokens', 'chatbot-chatgpt' ), 'chatbot_ollama_max_tokens_setting_callback', 'chatbot_ollama_api_model_chat_settings', 'chatbot_ollama_api_model_chat_settings_section' );
	add_settings_field( 'chatbot_ollama_conversation_context', __( 'Conversation Context', 'chatbot-chatgpt' ), 'chatbot_ollama_conversation_context_callback', 'chatbot_ollama_api_model_chat_settings', 'chatbot_ollama_api_model_chat_settings_section' );
	add_settings_field( 'chatbot_ollama_temperature', __( 'Temperature', 'chatbot-chatgpt' ), 'chatbot_ollama_temperature_callback', 'chatbot_ollama_api_model_chat_settings', 'chatbot_ollama_api_model_chat_settings_section' );
	add_settings_field( 'chatbot_ollama_top_p', __( 'Top P', 'chatbot-chatgpt' ), 'chatbot_ollama_top_p_callback', 'chatbot_ollama_api_model_chat_settings', 'chatbot_ollama_api_model_chat_settings_section' );
	add_settings_field( 'chatbot_ollama_num_ctx', __( 'Context Window', 'chatbot-chatgpt' ), 'chatbot_ollama_num_ctx_callback', 'chatbot_ollama_api_model_chat_settings', 'chatbot_ollama_api_model_chat_settings_section' );

	// Fields: advanced (Base URL first, as on the Local page)
	add_settings_field( 'chatbot_ollama_base_url', __( 'Base URL', 'chatbot-chatgpt' ), 'chatbot_ollama_base_url_callback', 'chatbot_ollama_api_model_advanced', 'chatbot_ollama_api_model_advanced_section' );
	add_settings_field( 'chatbot_ollama_timeout_setting', __( 'Ollama Timeout', 'chatbot-chatgpt' ), 'chatbot_ollama_timeout_setting_callback', 'chatbot_ollama_api_model_advanced', 'chatbot_ollama_api_model_advanced_section' );
	add_settings_field( 'chatbot_ollama_show_reasoning', __( 'Reasoning', 'chatbot-chatgpt' ), 'chatbot_ollama_show_reasoning_callback', 'chatbot_ollama_api_model_advanced', 'chatbot_ollama_api_model_advanced_section' );

}
add_action( 'admin_init', 'chatbot_ollama_api_settings_init' );
