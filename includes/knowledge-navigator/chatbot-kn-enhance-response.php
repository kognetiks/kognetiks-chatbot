<?php
/**
 * Kognetiks Chatbot - Knowledge Navigator - Enhance Response - Ver 1.6.9 - Updated in Ver 2.2.9
 * 
 * Updates
 * 
 * Ver 2.1.5 - 2024 09 13 - TBD
 * 
 * Ver 2.2.1 - 2024 12 01 - Added excerpts to enhanced responses
 *
 * This file contains the code for to utilize the DB with the TF-IDF data to enhance the chatbots response.
 * 
 *
 * @package chatbot-chatgpt
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die();
}

/**
 * Plain excerpt text safe to append to a chat reply.
 *
 * WordPress auto-excerpts end in the excerpt-more string "[&hellip;]".
 * The chatbot renderer escapes "&", so that marker would appear as the
 * literal text [&hellip;]. Turn it into a triple ellipsis, and decode any
 * other entities so they are not escaped a second time.
 *
 * @param string $post_excerpt Excerpt HTML or text from get_the_excerpt().
 * @return string
 */
function chatbot_chatgpt_normalize_excerpt_for_chat( $post_excerpt ) {

    if ( ! is_string( $post_excerpt ) || $post_excerpt === '' ) {
        return '';
    }

    $post_excerpt = html_entity_decode( $post_excerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $post_excerpt = html_entity_decode( $post_excerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $post_excerpt = wp_strip_all_tags( $post_excerpt );
    $post_excerpt = preg_replace( '/\[\s*(?:\x{2026}|&hellip;|&#0*8230;|&#x0*2026;|\.{3})\s*\]/iu', '...', $post_excerpt );

    return trim( (string) $post_excerpt );

}

function chatbot_chatgpt_enhance_with_tfidf($message) {

    global $wpdb;
    global $learningMessages;
    global $stopWords;

    $enhanced_response = "";
    $results = array();
    $limit = esc_attr(get_option('chatbot_chatgpt_enhanced_response_limit', 3));

    $search_results = chatbot_chatgpt_content_search($message);

    // Access the 'results' key from the returned array
    $results = isset($search_results['results']) ? $search_results['results'] : [];

    // Convert results to indexed array
    $results = array_values($results);

    // Select top three results
    $results = array_slice($results, 0, $limit);
    $links = [];

    // Option - Include Title in Enhanced Response
    $include_title = esc_attr(get_option('chatbot_chatgpt_enhanced_response_include_title', 'yes'));

    // Decide if the links to site content and exceprts should be included in the response
    $include_post_or_page_excerpt = esc_attr(get_option('chatbot_chatgpt_enhanced_response_include_excerpts', 'No'));

    foreach ($results as $result) {

        if (is_array($result) && isset($result['title'], $result['url'], $result['ID'])) {
            $title = esc_html( (string) $result['title'] );
            $url   = esc_url( (string) $result['url'] );
            if ('yes' == $include_title) {
                $links[] = "<li>[" . $title . "](" . $url . ")</li>";
            } else {
                $links[] = "[here](" . $url . ")";
            }

            if ($include_post_or_page_excerpt == 'Yes') {
                $post_excerpt = chatbot_chatgpt_normalize_excerpt_for_chat( get_the_excerpt( $result['ID'] ) );
                if (!empty($post_excerpt)) {
                    $links[] = "<li>" . esc_html( $post_excerpt ) . "</li>";
                }
            }
        }

    }

    if (!empty($links)) {

        if ('no' == $include_title) {
            // Formatting: here, here, and here.
            $links_string = implode(", ", $links);
            $links_string = ltrim($links_string, ',');
            $links_string = $links_string . ".";
        } else {
            // Formatting: bullet list
            $links_string = implode("", $links);
        }

        // Determine the pre-message based on the settings
        if (get_locale() !== "en_US") {
            $localized_learningMessages = get_localized_learningMessages(get_locale(), $learningMessages);
        } else {
            $localized_learningMessages = $learningMessages;
        }

        $chatbot_chatgpt_suppress_learnings = esc_attr(get_option('chatbot_chatgpt_suppress_learnings', 'Random'));
        $chatbot_chatgpt_custom_learnings_message = esc_attr(get_option('chatbot_chatgpt_custom_learnings_message', 'More information may be found here ...'));

        if ('Random' == $chatbot_chatgpt_suppress_learnings) {
            $enhanced_response .= "\n\n" . $localized_learningMessages[array_rand($localized_learningMessages)] . " ";
        } elseif ('Custom' == $chatbot_chatgpt_suppress_learnings) {
            $enhanced_response .= "\n\n" . $chatbot_chatgpt_custom_learnings_message . " ";
        }

        // Append the links to the enhanced response
        if ('yes' == $include_title) {
            $enhanced_response .= '<ul>' . $links_string . '</ul>';
        } else {
            $enhanced_response .= $links_string;
        }

    }

    return !empty($enhanced_response) ? $enhanced_response : null;

}

// Enhance the response with TF-IDF - Ver 1.6.9
function chatbot_chatgpt_enhance_with_tfidf_deprecated($message) {
    
    global $wpdb;
    global $learningMessages;
    global $stopWords;

    $enhanced_response = "";

    // Check if the Knowledge Navigator is finished running
    $chatbot_chatgpt_kn_status = esc_attr(get_option('chatbot_chatgpt_kn_status', ''));
    if (false === strpos($chatbot_chatgpt_kn_status, 'Completed')) {
        return;
    }

    $table_name = esc_sql( $wpdb->prefix . 'chatbot_chatgpt_knowledge_base' );

    // Check if the table exists
    if ($wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") !== $table_name) {
        prod_trace( 'WARNING', 'Table ' . $table_name . ' does not exist. Skipping knowledge base match step.');
        return null; // Skip processing if the table doesn't exist
    }

    // Split the message into words and remove stop words
    $words = explode(" ", $message);
    $words = array_diff($words, $stopWords);

    // Initialize arrays to hold word scores and results
    $word_scores = array();
    $results = array();
    $limit = esc_attr(get_option('chatbot_chatgpt_enhanced_response_limit', 3));

    // Calculate total score for each word
    foreach ($words as $word) {
        $word = rtrim($word, "s.,;:!?");
        // Get the total score for the word
        $query = $wpdb->prepare("SELECT SUM(score) as total_score FROM $table_name WHERE word = %s", $word);
        $total_score = $wpdb->get_var($query);
        // Store the word and its total score
        $word_scores[$word] = $total_score ? $total_score : 0;
    }

    // Sort words by their scores (lowest to highest)
    asort($word_scores);
    // Extract sorted words
    $sorted_words = array_keys($word_scores);
    $total_words = count($sorted_words);

    // Build placeholders for the prepared statement
    $placeholders = implode(',', array_fill(0, $total_words, '%s'));

    // Initialize the number of words to match (starting from all words)
    $num_words_to_match = $total_words;

    while ($num_words_to_match > 0 && count($results) < $limit) {
        // Prepare the SQL query
        $query_params = array_merge($sorted_words, [$num_words_to_match]);
        $query = $wpdb->prepare(
            "SELECT pid, url, title, SUM(score) as total_score, COUNT(DISTINCT word) as word_match_count
            FROM $table_name
            WHERE word IN ($placeholders)
            GROUP BY pid, url, title
            HAVING word_match_count = %d
            ORDER BY word_match_count DESC, pid DESC",
            $query_params
        );

        // Execute the query
        $rows = $wpdb->get_results($query);

        // Check if matches are found
        if ($rows) {
            foreach ($rows as $row) {
                if ( ! chatbot_chatgpt_is_post_eligible_for_knowledge( (int) $row->pid ) ) {
                    continue;
                }
                
                $result_key = hash('sha256', $row->url);
                if (!isset($results[$result_key])) {
                    $results[$result_key] = [
                        'pid' => $row->pid,
                        'score' => $row->total_score,
                        'url' => $row->url,
                        'title' => $row->title,
                        'word_match_count' => $row->word_match_count
                    ];
                }

                if (count($results) >= $limit) {
                    break 2;
                }

            }
        } else {

            
        }

        $num_words_to_match--;

    }

    // Convert results to indexed array
    $results = array_values($results);

    // Select top three results
    $results = array_slice($results, 0, $limit);
    $links = [];

    // Option - Include Title in Enhanced Response
    $include_title = esc_attr(get_option('chatbot_chatgpt_enhanced_response_include_title', 'yes'));

    // Decide if the links to site content and exceprts should be included in the response
    $include_post_or_page_excerpt = esc_attr(get_option('chatbot_chatgpt_enhanced_response_include_excerpts', 'No'));

    foreach ($results as $result) {

        if (is_object($result) && isset($result->post_title, $result->url, $result->ID)) {
            if ('yes' == $include_title) {
                $links[] = "<li>[" . $result->post_title . "](" . $result->url . ")</li>";
            } else {
                $links[] = "[here](" . $result->url . ")";
            }

            if ($include_post_or_page_excerpt == 'Yes') {
                $post_excerpt = chatbot_chatgpt_normalize_excerpt_for_chat( get_the_excerpt( $result->ID ) );
                if (!empty($post_excerpt)) {
                    $links[] = "<li>" . $post_excerpt . "</li>";
                }
            }
        
        }
    }

    if (!empty($links)) {

        if ('no' == $include_title) {
            // Formatting: here, here, and here.
            $links_string = implode(", ", $links);
            $links_string = ltrim($links_string, ',');
            $links_string = $links_string . ".";
        } else {
            // Formatting: bullet list
            $links_string = implode("", $links);
        }

        // Determine the pre-message based on the settings
        if (get_locale() !== "en_US") {
            $localized_learningMessages = get_localized_learningMessages(get_locale(), $learningMessages);
        } else {
            $localized_learningMessages = $learningMessages;
        }

        $chatbot_chatgpt_suppress_learnings = esc_attr(get_option('chatbot_chatgpt_suppress_learnings', 'Random'));
        $chatbot_chatgpt_custom_learnings_message = esc_attr(get_option('chatbot_chatgpt_custom_learnings_message', 'More information may be found here ...'));

        if ('Random' == $chatbot_chatgpt_suppress_learnings) {
            $enhanced_response .= "\n\n" . $localized_learningMessages[array_rand($localized_learningMessages)] . " ";
        } elseif ('Custom' == $chatbot_chatgpt_suppress_learnings) {
            $enhanced_response .= "\n\n" . $chatbot_chatgpt_custom_learnings_message . " ";
        }

        // Append the links to the enhanced response
        if ('yes' == $include_title) {
            $enhanced_response .= '<ul>' . $links_string . '</ul>';
        } else {
            $enhanced_response .= $links_string;
        }

    }

    return !empty($enhanced_response) ? $enhanced_response : null;
    
}
