<?php
/**
 * Kognetiks Chatbot - Settings - Setup Page
 *
 * This file contains the code for the Chatbot settings page.
 * It handles the setup settings and other parameters.
 * 
 *
 * @package chatbot-chatgpt
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die();
}

// General settings section callback - Ver 2.0.2.1
function chatbot_chatgpt_bot_settings_section_callback($args) {

    ?>
    <p>Configure the general settings for the Chatbot plugin, including name of the chatbot, prompts and greetings, and general settings.</p>
    <p><b><i>Don't forget to click </i><code>Save Settings</code><i> to save any changes your might make.</i></b></p>
    <p style="background-color: #e0f7fa; padding: 10px;"><b>For an explanation of the general Settings and additional documentation please click <a href="?page=chatbot-chatgpt&tab=support&dir=settings&file=settings.md">here</a>.</b></p>
    <?php

}

// AI Platform Selection section callback - Ver 2.1.8
function chatbot_ai_engine_section_callback($args) {

    $chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));

    ?>
    <p>Configure the AI Platform for the Chatbot plugin. The default will be one of <?php echo esc_html( $chatbot_ai_platform_choice ); ?>'s AI models; assumes you have or will provide a valid API key.</p>
    <?php

}

// AI Platform Choice - Ver 2.1.8
function chatbot_ai_platform_choice_callback($args) {

    $chatbot_ai_platform_choice = esc_attr(get_option('chatbot_ai_platform_choice', 'OpenAI'));

    $platforms = ['Anthropic', 'Azure OpenAI', 'DeepSeek', 'Google', 'Local Server', 'Markov Chain', 'Mistral', 'NVIDIA', 'Ollama', 'OpenAI', 'Transformer'];
    if (!in_array($chatbot_ai_platform_choice, $platforms)) {
        $chatbot_ai_platform_choice = 'OpenAI';
    }
    update_option('chatbot_ai_platform_choice', $chatbot_ai_platform_choice);

    // The per-platform *_api_enabled switches are written by chatbot-chatgpt.php on each load.

    ?>
    <select id="chatbot_ai_platform_choice" name="chatbot_ai_platform_choice">
        <option value="OpenAI" <?php selected( $chatbot_ai_platform_choice, 'OpenAI' ); ?>><?php echo esc_html( 'OpenAI' ); ?></option>
        <option value="Anthropic" <?php selected( $chatbot_ai_platform_choice, 'Anthropic' ); ?>><?php echo esc_html( 'Anthropic' ); ?></option>
        <option value="Azure OpenAI" <?php selected( $chatbot_ai_platform_choice, 'Azure OpenAI' ); ?>><?php echo esc_html( 'Azure OpenAI' ); ?></option>
        <option value="DeepSeek" <?php selected( $chatbot_ai_platform_choice, 'DeepSeek' ); ?>><?php echo esc_html( 'DeepSeek' ); ?></option>
        <option value="Google" <?php selected( $chatbot_ai_platform_choice, 'Google' ); ?>><?php echo esc_html( 'Google' ); ?></option>
        <option value="Local Server" <?php selected( $chatbot_ai_platform_choice, 'Local Server' ); ?>><?php echo esc_html( 'Local Server' ); ?></option>
        <option value="Mistral" <?php selected( $chatbot_ai_platform_choice, 'Mistral' ); ?>><?php echo esc_html( 'Mistral' ); ?></option>
        <option value="NVIDIA" <?php selected( $chatbot_ai_platform_choice, 'NVIDIA' ); ?>><?php echo esc_html( 'NVIDIA' ); ?></option>
        <option value="Ollama" <?php selected( $chatbot_ai_platform_choice, 'Ollama' ); ?>><?php echo esc_html( 'Ollama' ); ?></option>
        <?php
        $chatbot_chatgpt_enable_beta_features = esc_attr(get_option('chatbot_chatgpt_enable_beta_features', 'no'));
        if ($chatbot_chatgpt_enable_beta_features === 'yes') : ?>
            <!-- <option value="Markov Chain" <?php selected( $chatbot_ai_platform_choice, 'Markov Chain' ); ?>><?php echo esc_html( 'Markov Chain' ); ?></option> -->
            <option value="Transformer" <?php selected( $chatbot_ai_platform_choice, 'Transformer' ); ?>><?php echo esc_html( 'Transformer' ); ?></option>
        <?php endif; ?>
    </select>
    <?php

}

// Configure the chatbot's name and start status
function chatbot_chatgpt_name_section_callback($args) {

    ?>
    <p>Configure the name of the chatbot and start status for the Chatbot.</p>
    <?php

}

function chatbot_chatgpt_message_limits_section_callback($args) {
    ?>
    <p>Configure message limits for (logged-in/registered) Users and (guest/unregistered) Visitors access.</p>
    <p>The User Message Limit applies to authenticated, registered, and logged-in users. Until you save a user limit, that default is 999 messages over the account's lifetime. The Visitor Message Limit applies to guests. Until you save a visitor limit, that default is 20 messages per day. A limit you have already saved stays as you saved it.</p>
    <?php
}

// Greeting settings section callback - Ver 1.3.0
function chatbot_chatgpt_greetings_section_callback($args) {

    ?>
    <p>Configure the prompt and greetings for the Chatbot.</p>
    <?php

}

// Display Message Count - Ver 2.2.4
function chatbot_chatgpt_display_message_count_callback($args) {
    $chatbot_chatgpt_display_message_count = esc_attr(get_option('chatbot_chatgpt_display_message_count', 'No'));
    ?>
    <select id="chatbot_chatgpt_display_message_count" name="chatbot_chatgpt_display_message_count">
        <option value="Yes" <?php selected( $chatbot_chatgpt_display_message_count, 'Yes' ); ?>><?php echo esc_html( 'Yes' ); ?></option>
        <option value="No" <?php selected( $chatbot_chatgpt_display_message_count, 'No' ); ?>><?php echo esc_html( 'No' ); ?></option>
    </select>
    <?php
}

// Logged-in User Message Limit - Ver 1.9.6
function chatbot_chatgpt_user_message_limit_setting_callback($args) {
    $user_quota = chatbot_chatgpt_actor_message_quota( true );
    $message_limit = esc_attr( $user_quota['limit'] );
    // Allow for a range of message limits between 1 and 999 in 1-step increments - Ver 1.9.6
    ?>
    <select id="chatbot_chatgpt_user_message_limit_setting" name="chatbot_chatgpt_user_message_limit_setting">
        <?php
        for ($i=1; $i<=999; $i++) {
            echo '<option value="' . esc_attr($i) . '" ' . selected($message_limit, (string)$i, false) . '>' . esc_html($i) . '</option>';
        }
        ?>
    </select>
    <?php
}

// Limit Period Setting - Ver 2.1.6
function chatbot_chatgpt_user_message_limit_period_setting_callback($args) {
    // Options: Hourly, Daily, Weekly, Monthly, Quarterly, Yearly, Lifetime
    $user_quota = chatbot_chatgpt_actor_message_quota( true );
    $message_limit_period = esc_attr( $user_quota['period'] );
    ?>
    <select id="chatbot_chatgpt_user_message_limit_period_setting" name="chatbot_chatgpt_user_message_limit_period_setting">
        <option value="Hourly" <?php selected($message_limit_period, 'Hourly'); ?>>Hourly</option>
        <option value="Daily" <?php selected($message_limit_period, 'Daily'); ?>>Daily</option>
        <option value="Weekly" <?php selected($message_limit_period, 'Weekly'); ?>>Weekly</option>
        <option value="Monthly" <?php selected($message_limit_period, 'Monthly'); ?>>Monthly</option>
        <option value="Quarterly" <?php selected($message_limit_period, 'Quarterly'); ?>>Quarterly</option>
        <option value="Yearly" <?php selected($message_limit_period, 'Yearly'); ?>>Yearly</option>
        <option value="Lifetime" <?php selected($message_limit_period, 'Lifetime'); ?>>Lifetime</option>
    </select>
    <?php
}


// Visitor Message Limit - Ver 2.0.1
function chatbot_chatgpt_visitor_message_limit_setting_callback($args) {
    $visitor_quota = chatbot_chatgpt_actor_message_quota( false );
    $visitor_message_limit = esc_attr( $visitor_quota['limit'] );
    // Allow for a range of visitor message limits between 1 and 999 in 1-step increments - Ver 2.0.1
    ?>
    <select id="chatbot_chatgpt_visitor_message_limit_setting" name="chatbot_chatgpt_visitor_message_limit_setting">
        <?php
        for ($i=1; $i<=999; $i++) {
            echo '<option value="' . esc_attr($i) . '" ' . selected($visitor_message_limit, (string)$i, false) . '>' . esc_html($i) . '</option>';
        }
        ?>
    </select>
    <?php
}

// Limit Period Setting - Ver 2.1.6
function chatbot_chatgpt_visitor_message_limit_period_setting_callback($args) {
    // Options: Hourly, Daily, Weekly, Monthly, Quarterly, Yearly, Lifetime
    $visitor_quota = chatbot_chatgpt_actor_message_quota( false );
    $message_limit_period = esc_attr( $visitor_quota['period'] );
    ?>
    <select id="chatbot_chatgpt_visitor_message_limit_period_setting" name="chatbot_chatgpt_visitor_message_limit_period_setting">
        <option value="Hourly" <?php selected($message_limit_period, 'Hourly'); ?>>Hourly</option>
        <option value="Daily" <?php selected($message_limit_period, 'Daily'); ?>>Daily</option>
        <option value="Weekly" <?php selected($message_limit_period, 'Weekly'); ?>>Weekly</option>
        <option value="Monthly" <?php selected($message_limit_period, 'Monthly'); ?>>Monthly</option>
        <option value="Quarterly" <?php selected($message_limit_period, 'Quarterly'); ?>>Quarterly</option>
        <option value="Yearly" <?php selected($message_limit_period, 'Yearly'); ?>>Yearly</option>
        <option value="Lifetime" <?php selected($message_limit_period, 'Lifetime'); ?>>Lifetime</option>
    </select>
    <?php
}

// Additional settings section callback - Ver 1.3.0
function chatbot_chatgpt_additional_setup_section_callback($args) {
    ?>
    <p>Configure several additional settings for the Chatbot.</p>
    <?php

}

// Settings section callback - Ver 1.3.0
function chatbot_chatgpt_settings_section_callback($args) {
    ?>
    <p>Configure settings for the Chatbot plugin, including the bot name, start status, and greetings.</p>
    <?php
}

// Chatbot Name
function chatbot_chatgpt_bot_name_callback($args) {
    $bot_name = esc_attr(get_option('chatbot_chatgpt_bot_name', 'Kognetiks Chatbot'));
    ?>
    <input type="text" id="chatbot_chatgpt_bot_name" name="chatbot_chatgpt_bot_name" value="<?php echo esc_attr( $bot_name ); ?>" class="regular-text">
    <?php
}

function chatbot_chatgpt_start_status_callback($args) {
    $start_status = esc_attr(get_option('chatbot_chatgpt_start_status', 'closed'));
    ?>
    <select id="chatbot_chatgpt_start_status" name="chatbot_chatgpt_start_status">
        <option value="open" <?php selected( $start_status, 'open' ); ?>><?php echo esc_html( 'Open' ); ?></option>
        <option value="closed" <?php selected( $start_status, 'closed' ); ?>><?php echo esc_html( 'Closed' ); ?></option>
    </select>
    <?php
}

function chatbot_chatgpt_start_status_new_visitor_callback($args) {
    $start_status = esc_attr(get_option('chatbot_chatgpt_start_status_new_visitor', 'closed'));
    ?>
    <select id="chatbot_chatgpt_start_status_new_visitor" name="chatbot_chatgpt_start_status_new_visitor">
        <option value="open" <?php selected( $start_status, 'open' ); ?>><?php echo esc_html( 'Open' ); ?></option>
        <option value="closed" <?php selected( $start_status, 'closed' ); ?>><?php echo esc_html( 'Closed' ); ?></option>
    </select>
    <?php
}

// Added in Ver 1.6.6
function chatbot_chatgpt_bot_prompt_callback($args) {
    $chatbot_chatgpt_bot_prompt = esc_attr(get_option('chatbot_chatgpt_bot_prompt', 'Enter your question ...'));
    ?>
    <input type="text" id="chatbot_chatgpt_bot_prompt" name="chatbot_chatgpt_bot_prompt" value="<?php echo esc_attr( $chatbot_chatgpt_bot_prompt ); ?>" class="regular-text" required>
    <?php
}

function chatbot_chatgpt_initial_greeting_callback($args) {
    $initial_greeting = esc_attr(get_option('chatbot_chatgpt_initial_greeting', 'Hello! How can I help you today?'));
    ?>
    <textarea id="chatbot_chatgpt_initial_greeting" name="chatbot_chatgpt_initial_greeting" rows="2" cols="50"><?php echo esc_textarea( $initial_greeting ); ?></textarea>
    <?php
}

function chatbot_chatgpt_subsequent_greeting_callback($args) {
    $subsequent_greeting = esc_attr(get_option('chatbot_chatgpt_subsequent_greeting', 'Hello again! How can I help you?'));
    ?>
    <textarea id="chatbot_chatgpt_subsequent_greeting" name="chatbot_chatgpt_subsequent_greeting" rows="2" cols="50"><?php echo esc_textarea( $subsequent_greeting ); ?></textarea>
    <?php
}

// Option to allow downloading transcripts - Ver 2.0.3
function chatbot_chatgpt_allow_download_transcript_callback($args) {
    $chatbot_chatgpt_allow_download_transcript = esc_attr(get_option('chatbot_chatgpt_allow_download_transcript', 'Yes'));
    ?>
    <select id="chatbot_chatgpt_allow_download_transcript" name="chatbot_chatgpt_allow_download_transcript">
        <option value="Yes" <?php selected( $chatbot_chatgpt_allow_download_transcript, 'Yes' ); ?>><?php echo esc_html( 'Yes' ); ?></option>
        <option value="No" <?php selected( $chatbot_chatgpt_allow_download_transcript, 'No' ); ?>><?php echo esc_html( 'No' ); ?></option>
    </select>
    <?php    
}

// Option to force page reload on conversation cleared - Ver 2.0.4
function chatbot_chatgpt_force_page_reload_callback($args) {
    $chatbot_chatgpt_force_page_reload = esc_attr(get_option('chatbot_chatgpt_force_page_reload', 'No'));
    ?>
    <select id="chatbot_chatgpt_force_page_reload" name="chatbot_chatgpt_force_page_reload">
        <option value="Yes" <?php selected( $chatbot_chatgpt_force_page_reload, 'Yes' ); ?>><?php echo esc_html( 'Yes' ); ?></option>
        <option value="No" <?php selected( $chatbot_chatgpt_force_page_reload, 'No' ); ?>><?php echo esc_html( 'No' ); ?></option>
    </select>
    <?php    
}

// Conversation Continuation - Ver 2.0.7
function chatbot_chatgpt_conversation_continuation_callback($args) {
    $chatbot_chatgpt_conversation_continuation = esc_attr(get_option('chatbot_chatgpt_conversation_continuation', 'Off'));
    ?>
    <select id="chatbot_chatgpt_conversation_continuation" name="chatbot_chatgpt_conversation_continuation">
        <option value="On" <?php selected( $chatbot_chatgpt_conversation_continuation, 'On' ); ?>><?php echo esc_html( 'On' ); ?></option>
        <option value="Off" <?php selected( $chatbot_chatgpt_conversation_continuation, 'Off' ); ?>><?php echo esc_html( 'Off' ); ?></option>
    </select>
    <?php    
}

// Option to remove OpenAI disclaimer - Ver 1.4.1
function chatbot_chatgpt_disclaimer_setting_callback($args) {
    $chatbot_chatgpt_disclaimer_setting = esc_attr(get_option('chatbot_chatgpt_disclaimer_setting', 'Yes'));
    ?>
    <select id="chatbot_chatgpt_disclaimer_setting" name="chatbot_chatgpt_disclaimer_setting">
        <option value="Yes" <?php selected( $chatbot_chatgpt_disclaimer_setting, 'Yes' ); ?>><?php echo esc_html( 'Yes' ); ?></option>
        <option value="No" <?php selected( $chatbot_chatgpt_disclaimer_setting, 'No' ); ?>><?php echo esc_html( 'No' ); ?></option>
    </select>
    <?php    
}

// Audience Choice - Ver 1.9.0
function chatbot_chatgpt_audience_choice_callback($args) {
    $chatbot_chatgpt_audience_choice = esc_attr(get_option('chatbot_chatgpt_audience_choice', 'all'));
    ?>
    <select id="chatbot_chatgpt_audience_choice" name="chatbot_chatgpt_audience_choice">
        <option value="all" <?php selected( $chatbot_chatgpt_audience_choice, 'all' ); ?>><?php echo esc_html( 'All Audiences' ); ?></option>
        <option value="logged-in" <?php selected( $chatbot_chatgpt_audience_choice, 'logged-in' ); ?>><?php echo esc_html( 'Logged-in Only' ); ?></option>
        <option value="visitors" <?php selected( $chatbot_chatgpt_audience_choice, 'visitors' ); ?>><?php echo esc_html( 'Visitors Only' ); ?></option>
    </select>
    <?php
}

// Input Rows - Ver 1.9.9
function chatbot_chatgpt_input_rows_callback($args) {
    $chatbot_chatgpt_input_rows = esc_attr(get_option('chatbot_chatgpt_input_rows', '2'));
    // A picklist with a number between 1 and 10
    ?>
    <select id="chatbot_chatgpt_input_rows" name="chatbot_chatgpt_input_rows">
        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo '<option value="' . esc_attr( (string) $i ) . '"' . selected( $chatbot_chatgpt_input_rows, $i, false ) . '>' . esc_html( (string) $i ) . '</option>';
        }
        ?>
    </select>
    <?php
}

// Speech Recognition - Ver 2.1.5.1
function chatbot_chatgpt_speech_recognition_callback($args) {
    $chatbot_chatgpt_speech_recognition = esc_attr(get_option('chatbot_chatgpt_speech_recognition', 'No'));
    ?>
    <select id="chatbot_chatgpt_speech_recognition" name="chatbot_chatgpt_speech_recognition">
        <option value="Yes" <?php selected( $chatbot_chatgpt_speech_recognition, 'Yes' ); ?>><?php echo esc_html( 'Yes' ); ?></option>
        <option value="No" <?php selected( $chatbot_chatgpt_speech_recognition, 'No' ); ?>><?php echo esc_html( 'No' ); ?></option>
    </select>
    <?php    
}

// Advanced Content Search - Ver 2.2.4
function chatbot_chatgpt_advanced_search_settings_callback($args) {
    ?>
    <p>Configure the advanced content search settings for the Chatbot plugin.</p>
    <?php
}

// Enable Advanced Content Search - Ver 2.2.4
function chatbot_chatgpt_use_advanced_content_search_callback($args) {
    $chatbot_chatgpt_use_advanced_content_search = esc_attr(get_option('chatbot_chatgpt_use_advanced_content_search', 'No'));
    ?>
    <select id="chatbot_chatgpt_use_advanced_content_search" name="chatbot_chatgpt_use_advanced_content_search">
        <option value="Yes" <?php selected( $chatbot_chatgpt_use_advanced_content_search, 'Yes' ); ?>><?php echo esc_html( 'Yes' ); ?></option>
        <option value="No" <?php selected( $chatbot_chatgpt_use_advanced_content_search, 'No' ); ?>><?php echo esc_html( 'No' ); ?></option>
    </select>
    <?php
}

// Register the settings
function chatbot_chatgpt_settings_setup_init() {

    add_settings_section(
        'chatbot_chatgpt_bot_settings_section',
        'General Settings',
        'chatbot_chatgpt_bot_settings_section_callback',
        'chatbot_chatgpt_bot_settings_general'
    );

    // Settings settings tab - Ver 1.3.0
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_bot_name',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_start_status',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_start_status_new_visitor',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_bot_prompt',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_initial_greeting',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_subsequent_greeting',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_allow_download_transcript',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'chatbot_chatgpt_sanitize_yes_no',
            'default'           => 'Yes',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_force_page_reload',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'chatbot_chatgpt_sanitize_yes_no',
            'default'           => 'No',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_conversation_continuation',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'Off',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_disclaimer_setting',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'chatbot_chatgpt_sanitize_yes_no',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_audience_choice',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_input_rows',
        array(
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_speech_recognition',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'chatbot_chatgpt_sanitize_yes_no',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_display_message_count',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'chatbot_chatgpt_sanitize_yes_no',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_user_message_limit_setting',
        array(
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
            'default'           => 999,
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_user_message_limit_period_setting',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'Lifetime',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_visitor_message_limit_setting',
        array(
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
            'default'           => 20,
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_visitor_message_limit_period_setting',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'Daily',
        )
    );
    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_chatgpt_use_advanced_content_search',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'chatbot_chatgpt_sanitize_yes_no',
        )
    );

    register_setting(
        'chatbot_chatgpt_settings',
        'chatbot_ai_platform_choice',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    // Chatbot Settings - AI Platform Selection
    add_settings_section(
        'chatbot_ai_engine_section',
        'AI Platform Selection',
        'chatbot_ai_engine_section_callback',
        'chatbot_ai_engine_settings'
    );

    add_settings_field(
        'chatbot_ai_platform_choice',
        'AI Platform Choice',
        'chatbot_ai_platform_choice_callback',
        'chatbot_ai_engine_settings',
        'chatbot_ai_engine_section'
    );

    // Chatbot Settings - Chatbot Name, Start Status, Start Status New Visitor
    add_settings_section(
        'chatbot_chatgpt_name_section',
        'Chatbot Settings',
        'chatbot_chatgpt_name_section_callback',
        'chatbot_chatgpt_name_settings'
    );

    add_settings_field(
        'chatbot_chatgpt_bot_name',
        'Chatbot Name',
        'chatbot_chatgpt_bot_name_callback',
        'chatbot_chatgpt_name_settings',
        'chatbot_chatgpt_name_section'
    );

    add_settings_field(
        'chatbot_chatgpt_start_status',
        'Start Status',
        'chatbot_chatgpt_start_status_callback',
        'chatbot_chatgpt_name_settings',
        'chatbot_chatgpt_name_section'
    );

    add_settings_field(
        'chatbot_chatgpt_start_status_new_visitor',
        'Start Status New Visitor',
        'chatbot_chatgpt_start_status_new_visitor_callback',
        'chatbot_chatgpt_name_settings',
        'chatbot_chatgpt_name_section'
    );

    add_settings_section(
        'chatbot_chatgpt_message_limits_section',
        'Message Limit Settings',
        'chatbot_chatgpt_message_limits_section_callback',
        'chatbot_chatgpt_message_limits_settings'
    );

    add_settings_field(
        'chatbot_chatgpt_display_message_count',
        'Display Message Count',
        'chatbot_chatgpt_display_message_count_callback',
        'chatbot_chatgpt_message_limits_settings',
        'chatbot_chatgpt_message_limits_section'
    );

    add_settings_field(
        'chatbot_chatgpt_user_message_limit_setting',
        'User Message Limit per Period',
        'chatbot_chatgpt_user_message_limit_setting_callback',
        'chatbot_chatgpt_message_limits_settings',
        'chatbot_chatgpt_message_limits_section'
    );

    add_settings_field(
        'chatbot_chatgpt_user_message_limit_period_setting',
        'User Message Limit Period',
        'chatbot_chatgpt_user_message_limit_period_setting_callback',
        'chatbot_chatgpt_message_limits_settings',
        'chatbot_chatgpt_message_limits_section'
    );

    add_settings_field(
        'chatbot_chatgpt_visitor_message_limit_setting',
        'Visitor Message Limit per Period',
        'chatbot_chatgpt_visitor_message_limit_setting_callback',
        'chatbot_chatgpt_message_limits_settings',
        'chatbot_chatgpt_message_limits_section'
    );

    add_settings_field(
        'chatbot_chatgpt_visitor_message_limit_period_setting',
        'Visitor Message Limit Period',
        'chatbot_chatgpt_visitor_message_limit_period_setting_callback',
        'chatbot_chatgpt_message_limits_settings',
        'chatbot_chatgpt_message_limits_section'
    );

    // Chatbot Prompts and Greetings: Chatbot Prompt, Initial Greeting, Subsequent Greeting
    add_settings_section(
        'chatbot_chatgpt_greetings_section',
        'Prompts and Greetings',
        'chatbot_chatgpt_greetings_section_callback',
        'chatbot_chatgpt_greetings_settings'
    );

    add_settings_field(
        'chatbot_chatgpt_bot_prompt',
        'Chatbot Prompt',
        'chatbot_chatgpt_bot_prompt_callback',
        'chatbot_chatgpt_greetings_settings',
        'chatbot_chatgpt_greetings_section'
    );

    add_settings_field(
        'chatbot_chatgpt_initial_greeting',
        'Initial Greeting',
        'chatbot_chatgpt_initial_greeting_callback',
        'chatbot_chatgpt_greetings_settings',
        'chatbot_chatgpt_greetings_section'
    );

    add_settings_field(
        'chatbot_chatgpt_subsequent_greeting',
        'Subsequent Greeting',
        'chatbot_chatgpt_subsequent_greeting_callback',
        'chatbot_chatgpt_greetings_settings',
        'chatbot_chatgpt_greetings_section'
    );

    // Additional Settings: Disclaimer, Audience, Input Rows
    add_settings_section(
        'chatbot_chatgpt_additional_setup_section',
        'Additional Settings',
        'chatbot_chatgpt_additional_setup_section_callback',
        'chatbot_chatgpt_additional_setup_settings'
    );

    // Speech Recognition - Ver 2.1.5.1
    add_settings_field(
        'chatbot_chatgpt_speech_recognition',
        'Allow Speech Recognition',
        'chatbot_chatgpt_speech_recognition_callback',
        'chatbot_chatgpt_additional_setup_settings',
        'chatbot_chatgpt_additional_setup_section'
    );

    // Option to allow downloading transcripts - Ver 2.0.3
    add_settings_field(
        'chatbot_chatgpt_allow_download_transcript',
        'Allow Downloading Transcripts',
        'chatbot_chatgpt_allow_download_transcript_callback',
        'chatbot_chatgpt_additional_setup_settings',
        'chatbot_chatgpt_additional_setup_section'
    );

    // Option to force page reload on conversation cleared - Ver 2.0.3
    add_settings_field(
        'chatbot_chatgpt_force_page_reload',
        'Force Page Reload on Conversation Cleared',
        'chatbot_chatgpt_force_page_reload_callback',
        'chatbot_chatgpt_additional_setup_settings',
        'chatbot_chatgpt_additional_setup_section'
    );

    // Conversation Continuation - Ver 2.0.7
    add_settings_field(
        'chatbot_chatgpt_conversation_continuation',
        'Conversation Continuation',
        'chatbot_chatgpt_conversation_continuation_callback',
        'chatbot_chatgpt_additional_setup_settings',
        'chatbot_chatgpt_additional_setup_section'
    );

    // Option to remove the OpenAI disclaimer - Ver 1.4.1
    add_settings_field(
        'chatbot_chatgpt_disclaimer_setting',
        'Include "As an AI language model" disclaimer',
        'chatbot_chatgpt_disclaimer_setting_callback',
        'chatbot_chatgpt_additional_setup_settings',
        'chatbot_chatgpt_additional_setup_section'
    );

    // Audience setting - Ver 1.9.0
    add_settings_field(
        'chatbot_chatgpt_audience_choice',
        'Audience for Chatbot',
        'chatbot_chatgpt_audience_choice_callback',
        'chatbot_chatgpt_additional_setup_settings',
        'chatbot_chatgpt_additional_setup_section'
    );

    // Input rows setting - Ver 1.9.9
    add_settings_field(
        'chatbot_chatgpt_input_rows',
        'Input Rows',
        'chatbot_chatgpt_input_rows_callback',
        'chatbot_chatgpt_additional_setup_settings',
        'chatbot_chatgpt_additional_setup_section'
    );   

    // Chatbot Settings - Advanced Search Settings
    add_settings_section(
        'chatbot_chatgpt_advanced_search_settings_section',
        'Advanced Search Settings',
        'chatbot_chatgpt_advanced_search_settings_callback',
        'chatbot_chatgpt_advanced_search_settings'
    );

    add_settings_field(
        'chatbot_chatgpt_use_advanced_content_search',
        'Enable Advanced Content Search',
        'chatbot_chatgpt_use_advanced_content_search_callback',
        'chatbot_chatgpt_advanced_search_settings',
        'chatbot_chatgpt_advanced_search_settings_section'
    );

}
add_action('admin_init', 'chatbot_chatgpt_settings_setup_init');
