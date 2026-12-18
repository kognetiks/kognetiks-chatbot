# Kognetiks Chatbot – Changelog

> We make AI chat simple for WordPress.  
> This document tracks all notable changes to the **Kognetiks Chatbot** plugin.  
> Follows [Semantic Versioning](https://semver.org/) guidelines: MAJOR.MINOR.PATCH.

---

= 2.6.4 - Released TBD =

### Improvements
* **Ollama**: Ollama is now an AI platform option. Set its server address and model in the new Ollama settings tab. Local Ollama models do not need an API key, and the first installed model is selected by default.
* **Ollama timeout**: Ollama has its own timeout setting, so large models that take minutes to load can finish. The timeout is capped at 10 minutes.
* **Premium override**: The developer premium override is honoured only when `CHATBOT_CHATGPT_DEV_PREMIUM` is defined as `true` in wp-config.php.

### Bug Fixes
* **Proof of Value emails**: Scheduled Proof of Value reports now run on WP-Cron in every build. Previously, the free tier's weekly report had no listener.
* **Proof of Value scheduling**: Scheduled events are found whatever their arguments, so duplicate events are no longer created.
* **JAN.AI (Local Server) settings**: The API key, model, and connection status now use the correct saved settings.
* **JAN.AI default address**: The default base URL is now `http://127.0.0.1:1337/v1`.
* **Local and Ollama errors**: Errors from these servers are returned as chat replies, so the typing indicator clears.

= 2.6.3 - Released 2026-12-11 =

### Improvements
* **Assistants**: Assistant IDs and Prompt IDs are no longer required.
* **Assistants tab**: Rows alternate between light blue-grey and white bars to make each assistant's data easier to tell apart.
* **File search answers**: Citation markers are removed from replies. The source document names are listed once at the end of the reply.

### Bug Fixes
* **ChatGPT Assistants**: Bridge and local notices are no longer shown for ChatGPT Assistants.
* **Response text**: Spacing before punctuation at the end of a line is tidied.

= 2.6.2 - Released 2026-11-26 =

### Bug Fixes
* **Version history**: The version history was missing the 2.6.1 release. It is now included.

= 2.6.1 - Released 2026-11-26 =

**Security**
- Public content indexing: Knowledge Navigator, local knowledge, and context-engine paths now apply shared eligibility rules so private, password-protected, draft, and other nonpublic WordPress content is excluded from indexing and retrieval under those rules.
- Generated cache integrity: Supported Sentential and Lexical generated-cache artifacts are authenticated with HMAC-based signatures. Modified or incomplete artifacts are rejected fail-closed, with controlled recovery instead of loading untrusted cache data.
- Generated PHP cache guards: Applicable generated PHP cache files include direct-access guards and validate authenticated cache data before load.
- Signing context update: Generated-file integrity now uses the versioned signing context `chatbot-chatgpt-gfi-v1`. Previously signed Sentential and Lexical caches are not signature-compatible and must be regenerated after upgrade.

**Improvements**
- Per-site cache storage: Applicable generated caches are stored under site-specific directories in WordPress uploads, keeping generated data separate from installed plugin source.
- Build concurrency: Exclusive publication locking, caller-bound build ownership, and stale-worker fencing reduce the risk that an older builder overwrites a newer generation.
- Interrupted builds: Recovery handling for abandoned or interrupted cache builds is improved so a stuck build can be resumed or replaced safely.
- Legacy cache cleanup: Optional support is available to inventory and remove obsolete generated-cache artifacts from earlier layouts. Cleanup execution remains off unless explicitly enabled by the site operator; multisite shared-root cleanup has not been broadly validated.

**Upgrade Notes**
- After upgrading to 2.6.1, regenerate Sentential and Lexical generated caches so they are signed with the new integrity format and signing context.
- Do not treat cache integrity authentication as a guarantee that every executable file on the server is harmless; it authenticates supported generated artifacts the plugin manages.

= 2.6.0 - Released 2026-11-17 =

**Security**
- Fixed a stored cross-site scripting vulnerability involving MathJax rendering of untrusted mathematical expressions.
- Added secure mathematical rendering that prevents unsafe URLs and executable attributes from being introduced into chatbot content.
- Restricted MathJax processing to chatbot content, preventing the plugin from interpreting unrelated WordPress comments and page content.
- Improved MathJax initialization, dependency isolation, and asset versioning.

**Compatibility**
- Preserved mathematical notation rendering in chatbot conversations.
- Improved compatibility with other plugins that use MathJax.

= 2.5.9 - Released 2026-11-12 =

### Improvements
* **Open-tab conversations**: Model memory and Assistants or Responses conversation ids now stay with the open browser tab, the page, and the assistant. Refresh continues that visit. A new tab, or a return after the tab is closed, starts a new provider conversation. Clear deletes that visit's memory and starts a new one. Older conversation ids are not resumed.
* **Account switch**: With Conversation Continuation on, the saved transcript belongs to the WordPress user. Another account in the same tab does not see the previous transcript. Continuation still defaults to Off.
* **Signed visitor cookie**: Send, erase, upload, and queue status refuse a session id that does not match this browser's signed cookie. Read aloud follows the account and the open tab, and no longer falls back to the conversation log.
* **Personal data and logs**: Export and Erase Personal Data include an account's chatbot messages. Error and widget logs store a keyed IP token instead of the raw address, and those folders deny direct web access on Apache.
* **Message limits**: The server enforces the saved visitor and user message caps before it calls the AI provider. A prompt over 4,000 characters is refused. Guests are limited to 10 messages per minute per address, and each account, including administrators, to 20 per minute. A guest must stay under both the signed visitor cookie and the address, so a new cookie leaves the address count in place. Until a visitor limit is saved, the default is 20 messages per day. A limit already saved stays as it was saved.

### Documentation
* **Privacy**: A new privacy guide explains who can see a conversation, the settings that change that, and what remains visible when conversation logging or digest email is on.

= 2.5.8 - Released 2026-11-11 =

### Bug Fixes
* **OpenAI reasoning models**: Chat requests for GPT-5 and later, and for the o-series, now send max_completion_tokens and omit temperature and top_p, which those models reject.

= 2.5.7 - Released 2026-11-09 =

### Bug Fixes
* **Save Settings on GPT Assistants**: Assistant ID and Common Name on the new-assistant row were marked required for the whole settings form, so the browser blocked Save Settings until both were filled in. Those fields are required only when you click Add New Assistant.
* **Responses API errors**: An OpenAI error, such as a missing vector store, was saved in the conversation log and then replaced with the generic visitor message. It was not written to the error log. The API message is now recorded with prod_trace before that replacement.

= 2.5.6 - Released 2026-11-07 =

### New Features
* **Local mode for hosted prompts**: OpenAI retires hosted Prompt Objects (`pmpt_`) on 30 November 2026. Manage Assistants can keep a prompt on Bridge, which still sends the hosted prompt, or switch it to Local, which sends the model, Additional Instructions, and vector stores saved in WordPress. Existing prompts stay on Bridge until you save Local mode. The update leaves hosted instructions, models, and tools where they are, so copy what you need before you switch.
* **Prompt retirement notice**: While a `pmpt_` row still needs that migration, administrators see a warning with a link to the Local mode guide. Dismiss applies to the current set of rows. A later return to Bridge shows the warning again.

### Improvements
* **Manage Assistants**: Each saved assistant opens in a Details panel for appearance, messages, knowledge, and Hosted Prompt Mode. One row can store several vector store IDs, separated by commas.
* **Per-assistant model**: A GPT Assistants row can save its own model, or follow the site ChatGPT Model Default. A `model` attribute on the shortcode overrides the row model. Bridge keeps using the hosted prompt's model.
* **Shared assistant IDs**: Requests carry the assistants-table row, so two rows that share an assistant ID each keep their own configuration.
* **OpenAI conversation continuity**: The next message starts a new Responses conversation when the effective mode, model, instructions, or file search changes. The reply is written to the conversation that produced it. Clearing that chatbot drops a reply still in flight, and an older reply is discarded once a newer one is underway.
* **Gemini models**: Google no longer serves Gemini 2.0 Flash. A saved `gemini-2.0-flash` id is rewritten to `gemini-3.8-flash`. Gemini 3 requests omit temperature, which those models reject.

### Bug Fixes
* **Assistant text on save**: Quotes, apostrophes, and intentional backslashes in assistant settings changed on every save because WordPress slashes form data. They now stay as entered.
* **Numbered shortcodes**: `[chatbot-n]`, `[assistant-n]`, and `[agent-n]` were registered for every number up to the highest row id. One high id could exhaust memory. Only saved rows are registered now.

= 2.5.5 - Released 2026-11-01 =

### Bug Fixes
* **Anthropic replies**: Current Claude models can return a thinking block before the answer. The plugin read only the first block, so a successful reply was replaced with a generic API error. Replies are now taken from the text blocks. Haiku 5.5, Sonnet 5, and Opus 5 turn thinking off so the token cap is available for the answer. Sonnet 5.5 uses between-tools thinking, which does not spend that cap before a normal chat reply.
* **Anthropic output limit**: Opus 5.5 and Fable keep thinking on, and those thinking tokens count against the max tokens setting. A setting below 4,000 is sent as 4,000 for those models. If the model still uses the whole cap before it writes a reply, the chatbot names the model and asks you to increase the Anthropic max tokens setting.

= 2.5.4 - Released 2026-10-31 =

### Bug Fixes
* **Anthropic model list**: The Anthropic model list had become stale. It is now refreshed from the API.

= 2.5.3 - Released 2026-10-29 =

### Bug Fixes
* **Transcript download**: Download Transcript now saves a text file in the browser from the conversation shown in that chatbot.

= 2.5.2 - Released 2026-10-28 =

### Bug Fixes
* **Retired OpenAI models**: OpenAI retired `gpt-3.5-turbo` and `gpt-image-1` on 23 October 2026, and the plugin was still sending them when no newer model was saved. Chat now uses `gpt-5.6-terra` (or `gpt-5.6-sol` for the old `gpt-4` ids), and images use `gpt-image-2.5-flare`. A saved model that is still available is left as you set it.

= 2.5.1 - Released 2026-10-19 =

### Bug Fixes
* **Security token on send**: Sending a message could show "Oops! Security token is missing. Please refresh the page." The shortcode replaced the page settings after the security token was created, so Send no longer had a token. The shortcode now keeps that token.

= 2.5.0 - Released 2026-10-09 =

### Bug Fixes
* **File upload and download handling**: Uploaded files, and files saved from an assistant reply, were kept with fewer checks than intended and could use a name supplied with the file. Uploads now require a logged-in user who is allowed to upload, and only when file uploads are turned on. Files are checked against an allowed type list, saved under a name the plugin generates, and the upload, download, audio, and transcript folders no longer run scripts.


= 2.4.9 - Released 2026-10-04 =

### Bug Fixes
* **Read aloud cost controls**: The text-to-speech endpoint now stays off when Read Aloud is disabled, rate-limits guests and non-administrators to 5 requests per 10 minutes per IP, and speaks only the latest stored chatbot reply (capped at 2,000 characters, 4,096 hard maximum). Arbitrary visitor text is no longer sent to the paid speech API.

= 2.4.8 - Released 2026-09-17 =

### New Features
* **Signed remote widget**: Embed the chatbot on allowlisted remote sites via `/kognetiks-chatbot-widget/` using HMAC tokens bound to each domain + assistant pair. Supporting browsers are limited with CSP `frame-ancestors`. Referer is logged for audit only and is not used for authorization. Remote access stays off until you enable it.

### Improvements
* **OpenAI Responses migration**: OpenAI `asst_` IDs now chat through the Responses API (Assistants API sunset). Local Common Name and Additional Instructions are sent with each call. Hosted `pmpt_` prompt objects remain a temporary bridge until 30 November 2026.
* **Vector stores (file search)**: GPT Assistants rows can store an OpenAI Vector Store ID (`vs_…`). Responses calls then send `file_search` so large PDFs stay searchable without pasting them into Additional Instructions.
* **AJAX nonce refresh**: Chat sessions can refresh expired nonces. Refresh requires a valid message nonce, is rate-limited for guests, and only returns admin unlock/reset tokens to users with `manage_options`.
* **Internationalization**: Plugin header now declares Text Domain and Domain Path; translations load from `/languages`. A `chatbot-chatgpt.pot` template is bundled.

### Bug Fixes
* **Legacy widget bootstrap**: `widgets/chatbot-widget-endpoint.php` no longer walks parent directories to load WordPress; it only redirects to the signed WordPress endpoint.
* **Uninstall**: Delete-on-uninstall now runs after Freemius uninstall as well as a native WordPress uninstall.
* **KFlow conversation lookup**: Visitor answers are now fetched with `$wpdb->prepare()` so session, user, page, and assistant IDs cannot alter the conversation-log query.

= 2.4.7 - Released 2026-08-12 =

### Improvements
* **Lexical Context Model**: Major upgrades to on-site answer quality, including answer intent detection, fact condensation, template-based synthesis, quality gates, IDF scoring, query expansion, and scheduled lexical cache builds.
* **Local AI (JAN.AI)**: Updated Local API integration for compatibility with JAN.AI Version 8.0, including model discovery and chat-completions handling improvements.
* **Assistants Admin UI**: Refined OpenAI, Azure, and Mistral assistant/agent management table action buttons for clearer WordPress admin styling.
* **Documentation**: Fixed missing images, broken links, and orphaned documentation pages.

### Bug Fixes
* **Lexical Context Reliability**: Fixed lexical context timeouts and stabilized retrieval/build behavior for larger corpora.
* **Conversation Handling**: Improved erase-conversation and related helper-path robustness for Local AI and frontend flows.

= 2.4.6 - Released 2026-02-13 =

### Bug Fixes
* **Uninstall**: Fixed uninstall process and version handling.

= 2.4.5 - Released 2026-02-12 =

### New Features
* **OpenAI Prompts (Responses API)**: Shortcode now supports prompt IDs (`pmpt_...`) in addition to assistant IDs (`asst_...`) for OpenAI Responses API usage.
* **Conversation Logging**: Added option to retain conversation logs indefinitely.

### Improvements
* **Documentation**: Updated documentation for OpenAI Prompts (Responses API) and Conversation Logging.

### Bug Fixes
* **PHP execution time**: Fixed timeouts on long-running API calls by temporarily adjusting and restoring `max_execution_time` for OpenAI Chat Completions and Assistants API requests.

## 2.4.4 - Released 2026-02-07

### Improvements
* **Documentation**: Added Unanswered Questions Detection Analysis documentation.
* **Vendor management**: Refined free→trial→premium upgrade path and messaging.
* **Reporting**: Modal prompts conversation logging when enabling digest or proof-of-value reports.
* **Uninstall**: Improved uninstall process and version handling.

### Bug Fixes
* Suppressed vendor notices and quieted third-party warnings.
* Replaced select error_log calls with back_trace for cleaner debugging.

## 2.4.3 - Released 2026-01-24

### Bug Fixes
* **Bug Fixes**: Fixed unsaved changes modal and assistant management.

## 2.4.2 - Release 2026-01-14

### Bug Fixes
* **Bug Fixes**: Premium features bug fixes and improvements.

## 2.4.1 - Released 2026-01-06

### New Features
* **Automated Email Reports**: Added Conversation Digest and Proof of Value Reports email functionality with scheduling options
* **Enhanced Fallback Pattern Matching**: Improved detection of unanswered questions by including human messages with clarification/confusion patterns in top unanswered questions query
* **Unsaved Changes Modal**: Added modal to warn users about unsaved changes in settings
* **Insights Tab UI Enhancements**: Minor UI upgrades to the Insights tab for better user experience

### Improvements
* **Email Scheduling**: Enhanced scheduling system for Conversation Digest and Proof of Value emails with proper enable/disable functionality
* **Query Execution**: Added detailed comments and debug logging for SQL query execution in fallback pattern matching
* **Internationalization**: Added global translations for fallback pattern values to various language files
* **Terminology Update**: Renamed "analytics" to "insights" throughout the codebase for better clarity
* **Documentation**: Updated documentation including proof of value email examples and conversation digest email guides
* **Settings UI**: Added links to view reports, "remind me later", and dismiss buttons for better user workflow

### Bug Fixes
* Fixed options saving functionality in settings
* Fixed unscheduling of automated emails when disabled
* Corrected footer content for free and premium tiers in Proof of Value reports
* Removed redundant sections from Proof of Value reporting

## 2.4.0 - Released 2025-12-23

### New Features
* **Ukrainian Language Support**: Added comprehensive Ukrainian language translation support (`chatbot-globals-uk.php`) with 131+ translated strings for chatbot-user interaction messages, making the plugin accessible to Ukrainian-speaking users.

### Bug Fixes
* **Headers Already Sent Error**: Fixed "headers already sent" errors that were causing issues with assistant API calls and conversation handling.
* **Infinite Retry Loop**: Resolved infinite retry loop issue with OpenAI and Azure assistants by implementing proper retry logic and error handling in assistant API calls.
* **Translation File Fallback**: Improved graceful fallback handling when translation files are missing, preventing errors and ensuring the plugin continues to function properly even if translation files are unavailable.
* **System Busy Processing Error**: Enhanced error handling for "system is busy processing" scenarios to provide better user feedback and prevent request failures.
* **PHP 8.5.0 Compatibility**: Fixed deprecated error messages and warnings after upgrading to PHP 8.5.0, ensuring full compatibility with the latest PHP version.
* **Duplicate Request Detection**: Fixed duplicate request detection errors and clear conversation failures by properly clearing message UUID transients and improving session validation across all API providers (OpenAI, Azure, Anthropic, DeepSeek, Google, Mistral, NVIDIA, Kognetiks, Local, and more).
* **SQL Injection Prevention**: Resolved SQL injection vulnerabilities in transient cleanup functions by implementing proper sanitization and prepared statements.

### Improvements
* **Token Usage Display**: Adjusted Token Usage font styling in the dashboard widget to eliminate overflow issues and improve readability.
* **Documentation Updates**: 
  - Updated OpenAI documentation links for assistants and max tokens settings to reflect current API documentation.
  - Added missing documentation links to parent pages across all API settings documentation.
  - Fixed formatting issues by correcting triple backwards apostrophes to single apostrophes throughout documentation.
  - Updated functional details documentation with improved clarity and accuracy.
  - Minor corrections to README.md file for better accuracy.
* **Code Quality**: Improved code organization and maintainability across multiple files.

## 2.3.9 - Released 2025-12-03

* **Google API**: Added support for Google's API to provide advanced conversational capabilities for the chatbot.
* **Conversation Digest**: Added a new feature to send a digest of the conversation to the site admin via email.
* **Conversation History**: Improved the conversation history display to show the conversation history for the logged-in user.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.3.8.

## 2.3.8 - Released 2025-11-22

## 2.3.7 - Released 2025-11-07

* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.3.6.

## 2.3.6 - Released 2025-10-17

* **Insights**: Comprehensive dashboard providing conversation statistics, sentiment analysis, engagement metrics, and token usage tracking to help optimize chatbot performance and user experience.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.3.5.

## 2.3.5 - Released 2025-10-08

* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.3.4.

## 2.3.4 - Released 2025-09-29

* **Conversation Locking**: Implemented conversation locking mechanism to prevent multiple simultaneous requests and improve user experience.
* **Input Processing**: Enhanced input processing to handle impatient user interactions more gracefully.
* **Dashboard Widget**: Fixed dashboard widget errors and improved LaTeX rendering functionality.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.3.3.

## 2.3.3 - Released 2025-08-14

* **Local Server**: Updated support for the latest release of JAN.AI local server v0.6.8. See [JAN.AI](https://jan.ai/) for more information.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.3.2.

## 2.3.2 - Released 2025-07-10

* **Local Server**: Fixed status check message for local server.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.3.1.

## 2.3.1 - Released 2025-06-26

* **Mistral API Websearch**: Added support for realtime websearch using a Mistral Assistant.
* **LocalServer**: JAN.AI requires an API key for local models which is set when server is started.
* **Error Logging**: For developers improved error logging for troubleshooting and debugging.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.3.0.

## 2.3.0 - Released 2025-04-24

* **Mistral API**: Added Settings and API for Mistral's API for chat completions and agents.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.9.

## 2.2.9 - Released 2025-04-18

* **Display Message Count**: Added a setting to display the message count in the chatbot's response, such as `(29/50)`, i.e., 29 prompts out of 50 limited, to help visitors and logged-in users understand how many exchanges they have had with the chatbot.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.8.

## 2.2.8 - Released 2025-03-29

* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.7.

## 2.2.7 - Released 2025-03-28

* **Conversation Transcript**: Added a new feature to send the conversation transcript to site admins when OpenAI Assistants are instructed to do so (see Support tab in Settings).
* **Dashboard Widget**: Added a dashboard widget to display chatbot statistics and token usage in the WordPress admin dashboard.
* **Custom Post Types**: Added support for custom post types to the Knowledge Navigator.
* **Performance Improvements**: Minimized unnecessary calls to the database to improve performance.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.6.

## 2.2.6 - Released 2025-03-12

* **Azure OpenAI**: Added support for the Azure OpenAI API to provide advanced conversational capabilities for the chatbot.
* **Local Server**: Added support for the JAN.AI local server, enabling users to run AI models on their own servers for enhanced control and flexibility.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.5.

## 2.2.5 - Released 2025-02-16

* **Enhanced Context for Assistants**: Added option to enhance Assistant context with site content for improved responses. When enabled, this feature allows the chatbot to pull information from your site's existing content, such as posts, pages, products, and other custom post types, to provide richer and more accurate answers.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.4.

## 2.2.4 - Released 2025-02-06

* **Improved Knowledge Navigator**: Enhanced the Knowledge Navigator to provide more accurate and relevant responses based on your site's content.
* **Glyph Rendering**: Added support to enable/disable glyph rendering for the chatbot's response, enabled by default.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.3.

## 2.2.3 - Released 2025-02-03

* **DeepSeek Reasoner**: Added a select for DeepSeek's Reasoner model (which points to the new DeepSeek-R1 model) supporting advanced conversational capabilities for the chatbot.
* **Response Formating**: Improved the formatting of chatbot responses to ensure better readability and clarity.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.2.

## 2.2.2 - Released 2025-01-21

* **DeepSeek API Integration**: Added support for DeepSeek's API to provide advanced conversational capabilities for the chatbot.
* **Select Translations**: The plugin's literals, including chatbot-user interaction messages, have been translated into the following languages: Czech, German, Spanish, French, Italian, Polish, Portuguese, and Russian.
* **Customizable Icons**: Added support for custom icons to replace the default chatbot icons for send, attached, read aloud, and others.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.1.

## 2.2.1 - Released 2025-01-06

* **Anthropic API Integration**: Added support for Anthropic's API to provide advanced conversational capabilities for the chatbot.
* **NVIDIA Settings**: Added support documentation for the NVIDIA API settings.
* **Sentential Context Model**: Added beta support for the Sentential Context Model, enabling response generation using your site's content without relying on external AI platforms.
* **Knowledge Navigator Update**: Added option to include post or page excerpts in chatbot responses when enhanced responses is enabled.
* **Documentation Updates**: Revised several section of the online documentation to align with current options and previous updates.
* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.2.0.

## 2.2.0 - Released 2024-11-22

* **Rate Limit Exceeded Errors**: Added improved error handling for rate limit exceeded errors to retry the request after the delay specified by the API.

## 2.1.9 - Release 2024-11-10

* **Bug Fixes**: Removed extra line breaks after the chatbot's response, among other minor issues identified after the release of version 2.1.8.

## 2.1.8 - Released 2024-11-05

* **NVIDIA NIM API Integration**: Added support for NVIDIA's NIM API to provide advanced conversational capabilities for the chatbot.
* **Assistant Management**: Resolved the issue with adding, updating and deleting Assistants when using Firefox browser.
* **Conversation Continuation**: Improved conversation continuity for visitors and logged-in users to ensure a seamless experience across sessions.
* **Additional Security**: Enhanced security to reduce vulnerabilities associated with assistant management.
* **Additional Security**: Enhanced security to reduce vulnerabilities associated with accessing chatbot support pages.

## 2.1.7 - Released 2024-10-06

* **Bug Fixes**: Resolved minor issues and bugs identified after release of version 2.1.6.

## 2.1.6 - Released 2024-10-02

* **Message Limit Periods**: Added options to set message limits periods for visitors and logged-in users, from ```Hourly```, ```Daily```, ```Weekly```, up to ```Lifetime```.
* **Charset Fallback Adjustment**: Added fallback to ```utf8``` character set when ```utf8mb4``` is not supported, ensuring compatibility across different database configurations.
* **Suppress Footer Chatbots**: Suppress chatbot in the footer when the chatbot is embedded on the page.

## 2.1.5 - Released 2024-09-14

* **Speech Recognition Integration**: Added support for speech recognition to enhance user interaction with the chatbot. Users can now speak to the chatbot, which will transcribe the speech into text for processing.
* **Knowledge Navigator Update**:  Updated the Knowledge Navigator algorithm to prioritize and return search results that match the highest number of input words first, ordered by relevance and recency, to provide the most relevant and recent links.
* **Bug Fix**: Removed unnecessary code that was causing a cannot modify header information in the chatbot-shortcode.php file.

## 2.1.4 - Released 2024-09-02

* **Improved Table Formatting**: Enhanced the appearance of tables in chatbot responses for better readability.
* **Bug Fixes**: Resolved minor issues and bugs identified during the development process.

## 2.1.3 - Released 2024-08-31

* **Remote Server Access**: The **Kognetiks Chatbot** now includes the advanced feature to allow access to your assistants from remote servers.  Coupled with security measures to control and monitor remote access to your chatbots, you must enable the **Remote Widget Access** feature.  This will allow specific remote servers to interact with your chatbot(s) via an endpoint. To ensure that only authorized servers and chatbots can access your resources, the system uses a whitelisting mechanism that pairs domains with specific chatbot shortcodes.
* **Improving Math Handling**: Integrated code enhances chatbot's ability to render complex mathematical expressions.
* **Bug Fixes**: Resolved minor issues and bugs identified during the development process.

## 2.1.2 - Released 2024-08-28

* **Changed Script Load Order**: Adjusted the loading order of scripts to ensure that critical settings are defined before the main chatbot script executes, preventing incorrect style application.

## 2.1.1 - Released 2024-08-27
* **Code Cleanup and Optimization**: Refined and optimized the codebase for improved performance and maintainability.
* **Variable Unification**: Standardized variable names across the project to ensure consistency and reduce potential errors.
* **User Experience Consistency**: Addressed inconsistencies in the chatbot experience between logged-in and non-logged-in users, ensuring a uniform experience.
* **Bug Fixes**: Resolved minor issues and bugs identified during the development process.

## 2.1.0 - Released 08-22-2024  
* **JavaScript Version Control**: Added JavaScript version control to help with cache busting.
* **Conversation Log CSV Export**: Added a check to determine if $value is not null before calling mb_convert_encoding to prevent PHP warnings.

## 2.0.9 - Released 2024-08-17
* **Adjusted Module Name Conflict**: Renamed one module that had a name conflict with another vendor's plugin.
* **Reworked Conversation Continuity**: Improved the way the chatbot handles conversation continuity for visitors and logged-in users, ensuring a seamless experience across pages.
* **Alternate Attribution Message**: Allows for replacing the attribution message with 'Chatbot plugin by Kognetiks' with a text message of your choosing.
* **Refactored Inline Styles**: Moved inline styles to an external CSS file for better maintainability and separation of concerns.
* **floating-style CSS Class Rename**: Renamed the .floating-style CSS class to chatbot-floating-style to avoid conflicts with other plugins or themes.
* **embedded-style CSS Class Rename**: Renamed the .embedded-style CSS class to chatbot-embedded-style to avoid conflicts with other plugins or themes.
* **chatgptTitle CSS ID Rename**: Renamed the chatgptTitle CSS ID renamed to chatbot-chatgpt-title to avoid conflicts with other plugins or themes.
* **chatbot-user-text CSS Class Rename**: Renamed the user-text CSS class to chatbot-user-text to avoid conflicts with other plugins or themes.
* **bot-text CSS Class Rename**: Renamed the bot-text CSS class to chatbot-bot-text to avoid conflicts with other plugins or themes.

## 2.0.8 - Released 2024-08-01
* **Logic Error Updated**: Corrected a logic error that was causing some visitors and logged-in users to lose their session continuity with the Assistants. This ensures a smoother and more consistent experience for all users.
* **Fixed Special Characters Display Issue**: Improved the way special characters are handled in chatbot names. Previously, the code was converting special characters like '&' into their HTML equivalents (e.g., '&' became '&').

## 2.0.7 - Released 2024-07-25
* **Model Support**: The latest models available from OpenAI are dynamically added to model picklists.  Available models now include gpt-4o and gpt-4o-mini.  See Chatbot Settings > API/Model > Chat Settings.
* **Manage Chatbot Error Logs**: Added the ability to manage chatbot error logs, including the ability to download and delete logs. See Chatbot Settings > Tools. TIP: You must enable Diagnostics access the Tools tab. See Chatbot Settings > Messages > Messages and Diagnostics.
* **Revised Reporting Settings Layout**: Revised and refreshed the Reporting Settings page layout for better visualization. See Chatbot Settings > Reporting.
* **Conversation Continuation**: Added a setting to enable conversation continuation after returning to a page previously visited. See Chatbot Settings > Settings > Additional Settings.

## 2.0.6 - Released 2024-07-11
* **Dynamic Shortcode**: Added support for dynamic shortcodes to allow for more flexible Assistant selection. Add all parameters to the shortcode, including the Assistant ID on the GTP Assistant tab. For example, `[chatbot-1]`.
* **Logic Error Updated**: Corrected a logic error that prevented visitors and logged-in users from interacting with Assistants.

## 2.0.5 - Released 2024-07-06
* **Enhanced Assistant Management**: A new intuitive interface for managing all your chatbot Assistants in one place.
* **Assistant ID Integration**: Easily add Assistants developed in the OpenAI Playground using their unique ID.
* **Improved Shortcode Usage**: Tips for optimal placement and usage of the `[chatbot assistant="Common Name"]` shortcode.
* **Customizable Assistant Attributes**: Tailor each Assistant's settings such as Styling, Target Audience, Voice, Allow File Uploads, Allow Transcript Downloads, Show Assistant Name, Initial Greeting, Subsequent Greeting, Placeholder Prompt, and Additional Instructions.
* **Support Tab**: Reverted the "Support" tab to correctly display the plugin's support documentation overview.
* **Embedded Chatbot Formatting Updated**: Added a closing `</div>` tag to the embedded chatbot to ensure proper formatting.
* **Force Page Reload on Conversation Cleared**: Added an option to force a page reload when the conversation is cleared.
* **Knowledge Navigator Analysis**: Moved the Knowledge Navigator Analysis for export to the bottom of the Knowledge Navigator tab.
* **Custom Buttons Expanded**: Now supports up to four custom buttons, on floating only, embedded only, or on both chatbot styles.

## 2.0.4 - Released 2024-06-21
* Removed session id from the chatbot shortcode and replaced with a unique id for visitors and logged-in users alike.

## 2.0.3 - Released 2024-06-12
* **Transcript Download Option**: You can now choose whether users can download a transcript of their conversations with the chatbot.
* **Improved Image Sizing**: Images smaller than the chatbot's message view now display in their actual size for better clarity.
* **Knowledge Navigator Settings**: We've added an option to disable the Knowledge Navigator if you only want to use assistants for chatbot interactions.
* **Knowledge Navigator Analysis**: Increased the maximum number of top keywords to 10,000 for more detailed analysis.
* **File Download Support**: The chatbot now supports downloading files generated on the OpenAI platform.
* **Custom Error Handling**: When there's an issue with the chatbot, you can now display a custom error message to users.

## 2.0.2 - Released 2024-05-27
* Overhauled the Support documentation with extensive information on the chatbot settings - See the Support tab in Settings
* Revised the export function for Conversation Data, Interaction Data and Token Usage Data
* Reverted the function ```str_contains``` to ```strpos``` as the latter is only available in PHP 8

## 2.0.1 - Released 2024-05-16
* Support for OpenAI's latest models: gpt-4o and gpt-4o-2024-05-13

## 2.0.1 Configuration Options
* Added Max Prompt Tokens setting for Assistants
  - Controls the maximum prompt token usage.
  - Example: If set to 500, prompts will be truncated at 500 tokens.
  - More Info: https://platform.openai.com/docs/assistants/how-it-works/max-completion-and-max-prompt-tokens

* Added Max Completion Tokens setting for Assistants
  - Controls the maximum completion token usage.
  - Example: If set to 1000, the completion will cap the output at 1000 tokens.
  - More Info: https://platform.openai.com/docs/assistants/how-it-works/max-completion-and-max-prompt-tokens

* Added Temperature setting for Assistants
  - Controls randomness. Lowering the temperature results in less random completions. As the temperature approaches zero, the model will become deterministic and repetitive.

* Added Top P setting for Assistants
  - Controls diversity via nucleus sampling. For example, setting Top P to 0.5 means half of all likelihood-weighted options are considered.

## 2.0.1 Speech-to-Text Prompting
* Improved Whisper API prompting capabilities
  - Using a prompt can improve the quality of transcripts generated by the Whisper API.
  - The model will try to match the style of the prompt, using proper capitalization and punctuation.
  - More Info: https://platform.openai.com/docs/guides/speech-to-text/prompting

## 2.0.1 Interaction Limiting
* Expanded interaction limiting into limits for visitors and logged-in users.
  - See the Chatbot Settings > API/Model tab
  - Chatbot Daily Message Limit - this is for logged-in users
  - Visitor Daily Message Limit - this is for casual visitors

## 2.0.0 - Released 2024-05-09
* Revise Knowledge Navigator settings tab grouping similar options together
* Grouped Suppress Learning Messages, Customer Learnings Messages, and Enhanced Response Limit together on the Knowledge Navigator tab
* Added an option to allow the Read Aloud option, see API/Model > Voice Settings > Allow Read Aloud Yes/No
* Enhanced security to reduced vulnerabilities associated with file upload options

## 1.9.9 - Released 2024-05-05
* Improved the chatbot's response using bullet points for clarity
* Included titles along with the links to relevant posts, pages, and products to better inform what it's the links about
* Added thread retention periods (default 36 hours with 720 hours or 30 days) for Assistant conversation continuity
* Added either the chatbot name or the assistant name to the conversation log
* Upgraded conversation history shortcode (see Support for details [chatbot_chatgpt_history]) include the assistant or chatbot's name
* Added option to download transcript to text file on chatter's computer
* Added option to set the number of rows for chatter's message input - from 1 to 10 rows
* Comprehensive cleanup upon uninstalling the plugin

## 1.9.8 - Released 2024-04-29
* Wrap shortcode examples with a code tag
* Close the open php session after acquiring a session id

## 1.9.7 - Released 2024-04-26
* Removed "here, here, here" when Suppress Learning Messages is set to None.

## 1.9.6 - Released 2024-04-24
* Revised Knowledge Navigator process to sites with large numbers of pages, posts and products
* Add a turing parameter for the Knowledge Navigator to set the depth of TF-IDF scoring based on page, post, or product content length
* Expanded the enhanced responses from only one to a selectable number between 1 and 10
* Enhanced responses are links to your site's pages, posts, and products with the highest match to visitor input
* Added an option to select either v1: OpenAI-Beta: assistants=v1 or v2: OpenAI-Beta: assistants=v2 (v2 is the default)
* See [OpenAI Migration Guide](https://platform.openai.com/docs/assistants/migration/accessing-v1-data-in-v2) for details on what is changing
* Added a daily chatbot message limit, defaults to 999 daily messages, resets daily.  See Chatbot Settings > Chatbot Daily Message Limit

## 1.9.5 - Released 2024-04-13
* Added voice options including: Allow, Echo, Fable, Onyx, Nova, and Shimmer
* Added voice output options including: MP3, Opus, AAC, FLAC, WAV, and PCM
* Moved the chatbot controls (submit, file upload, erase, text-to-speech) buttons below the input box
* Redesigned the API/Model setting page for chat, image and speech generation parameters and tuning

## 1.9.4 - Released 2024-03-27
* Enable personalization for initial and subsequent greetings for chatbot
* Added option to display the name of the Assistant sourced from the OpenAI platform
* See Setting > Kognetiks Chatbot > GPT Assistants > Display GPT Assistant Name
* Expanded the list of support models to now include image and speech
* The chatbot now can generate images using DALL-E models and convert text to speech using TTS models

## 1.9.3 - Released 2024-03-18
* Additional instructions can be included to send with user prompts
* See Settings > GPT Assistants > Assistant Instructions and Alternate Assistant Instructions
* Improved conversation clearing (trashcan)
* Improved inter-page handling of conversations

## 1.9.2 - Released 2024-03-14
* Enabled multiple file uploads to Assistants
* Added Conversation History shortcode [chat_history] to retrieve logged-in user's conversation history.
* Chat history may be retrieved by Logged-in users.
* Corrected problems with and improved the handling of HTML Markup in responses.

## 1.9.1 - Released 2024-02-21
* Knowledge Navigator now allows for including/excluding posts, pages, products and/or comments.
* Knowledge Navigator only consider published posts and pages, and only consider approved comments.
* Added an option to call the chatbot with a 'hot prompt' that will kick off a chat session based on the supplied prompt
* Use a shortcode with this format: [chatbot prompt="What happened on this day in history?"]
* Hot prompts can be used with floating/embedded and with assistants, i.e., where ever you can add a shortcode.

## 1.9.0
* Changed the name of the chatbot to Kognetiks Chatbot
* Re-sequenced user's custom CSS to load for precedence over the plugin's CSS to allow for easier customization.
* Added functionality to set the audience choice for the chatbot: All Audiences, Logged-in Only, or Visitors Only

## 1.8.9 - Released 2024-02-17
* Allow custom Avatar - see Settings > Avatars for more information.
* Resolved IOS and Chrome mobile issues with the chatbot.

## 1.8.8 - Released 2024-02-15
* Add an adjustable timeout settings to the chatbot to prevent long-running queries.

## 1.8.7 - Released 2024-02-15
* Quick fix for collapse button

## 1.8.6 - Released 2024-02-15
* Added functionality for a conversation reset clearing user interaction history.
* Improved conversation continuity for longer interactions.
* Now supports your custom avatar - see Settings > Avatars for more information.
* Corrected font color in appearance settings for the chatbot.
* Support added for user customizable CSS rules - see Settings > Appearance for more details.

## 1.8.5 - Released 2024-02-09
* Appended message types for prompt, completion, and total tokens to the conversation log.
* Added reporting and data export for total tokens, prompt tokens, and completion tokens - see Settings > Reporting.
* Additional adjustments to css and appearance settings.

## 1.8.4 - Released 2024-02-06
* Removed unnecessary styling.

## 1.8.3 - Released 2024-02-05
* Removed font family inheritance from the body tag to prevent conflicts with themes.

## 1.8.2 - Released 2024-02-05
* Removed verbose diagnostics

## 1.8.1 - Released 2024-02-05
* Added Appearance Chatbot settings tabs.  These will override the CSS with user selected settings.
* Improved mobile experience.  Active adjustments for changes in orientation (portrait and landscape).
* If mobile, always start chatbot in closed status upon page load.
* Added support for alternate API endpoints via a URL setting.
* Added prompt tokens, completion tokens, and total tokens to the conversation log.
* Reporting on token counts coming soon.

## 1.8.0 - Released 2024-01-24
* Corrected path/name error for file downloads for conversation and interaction data

## 1.7.9 - Released 2024-01-22
* Added file uploads to Assistants **only** for use in processing, search, retrieval, etc.
* Added additional error handling for reporting output to files

## 1.7.8 - Released 2024-01-12
* Correct closing the active session and REST API error that is encountered
* Removed charting from Reporting tab as this has caused some users issues and a table instead
* Replaced with an option to download Interaction data as a CSV file

## 1.7.7 - Released 2024-01-11
* Expanded input to accommodate multi-line for both embedded and floating styles
* Reduced wait duration when using Assistants to improve response time
* Added Conversation Logging to retain visitor and chatbot exchanges

## 1.7.5 - Released 2024-01-03
* Expanded support TF-IDF indexing for WooCommerce product post-type.
* Corrected with GPT Assistant not being selected correctly when using the assistant parameter in the shortcode.

## 1.7.4
* Enhanced handling for multithreading processing has been implemented to efficiently manage simultaneous interactions from multiple chatbot visitors, ensuring an improved experience for each chatter.

## 1.7.3 - Released 2024-01-01
* Added support for unlimited Assistants in addition to 'original', 'primary' and 'alternate' shortcode parameters.
* Use ```[chatbot style-"floating" assistant="asst_xxxxxxxxxxxxxxxxxxxxxxxx"]``` for floating Assistants.
* Use ```[chatbot style-"embedded" assistant="asst_xxxxxxxxxxxxxxxxxxxxxxxx"]``` for embedded Assistants.
* Moved hard coded css from .js to the .css file for floating wide/narrow and embedded styling.
* Fixed Updating Failed JSON error when editing pages where the Chatbot shortcode appears.

## 1.7.2 - Released 2023-12-27
* Improved Custom GPI Assistants with update thread handling for improved performance.
* Use [chatbot style=floating assistant=primary] to display the chatbot as floating using your primary assistant.
* Use [chatbot style=embedded assistant=primary] to display the chatbot as embedded using your primary assistant.
* Use [chatbot style=floating assistant=alternate] to display the chatbot as floating using your alternate assistant.
* Use [chatbot style=embedded assistant=alternate] to display the chatbot as embedded using your alternate assistant.
* **Expanded the list of HTML tags removed during the Knowledge Navigator scan.**
* **Enhanced handling of special characters such as 'á' or 'é' found in non-English languages.**
* **Localization for stop words, learning messages, and error messages based on Site Language settings**

## 1.7.1 - Released 2023-12-07
* Added option to have none, random or custom learnings messages.
* Added support for an embedded chatbot or floating chatbot.
* Use [chatbot] or [chatbot style=floating] to display the chatbot as a floating chatbot.
* Use [chatbot style=embedded] to display the chatbot as an embedded chatbot.

## 1.7.0 - Released 2023-12-07
* Corrected logic error to chatbot's response when no enhanced response was available.

## 1.6.9 - Released 2023-11-25
* Added additional installation and support information for using Assistants.
* Added enhanced diagnostic and error logging for developers.

## 1.6.8 - Released 2023-11-23
* Added output buffering.

## 1.6.7 - Released 2023-11-23
* The Kognetiks Chatbot now supports Custom GPTs developed in the OpenAI Playground.
* See [https://platform.openai.com/docs/assistants/overview](https://platform.openai.com/docs/assistants/overview) to learn more about Assistants.
* Added an expanded selection of seasonal avatars celebrating Chinese New Year, Christmas, Fall, Halloween, Spring, Summer, Thanksgiving, and Winter.
* Enhanced CSS adaptation to improve compatibility across different themes.
* Improved formatting of responses from the chatbot for clearer and more user-friendly communication.
* Minor updates to the Reporting (formatting and fonts).

## 1.6.6 - Released 2023-11-10
* Expanded the list of OpenAI models supported - See Settings - API/Model now supports GPT-4 Turbo ('gpt-4-1106-preview' with training data up to April 2023).
* Added a new option to customize the chatbot's message prompt - See Settings, then Settings.

## 1.6.5 - Released 2023-10-27
* Added option for two user configurable buttons at the bottom of the chatbot - See Settings - Custom Buttons.
* User configurable buttons can direct chatters to contact forms, email, or other pages.
* Added a new option to check API key validity - See Settings > Diagnostics & Notices.
* Added support for Echo Knowledge Base (EKB) post_type - Ver 1.6.5.
* Minor updates to the Knowledge Navigator for better handling of site content.

## 1.6.4 - Released 2023-09-30
* Minor Updates

## 1.6.3 - Released 2023-09-29
* Updated Knowledge Navigator acquisition of site content.
* Added reporting of chatbot interactions to the Knowledge Navigator.

## 1.6.2 - Released 2023-08-20
* Added cron scheduling for the Knowledge Navigator to refresh the knowledge base hourly, daily, and weekly, as well as to cancel schedule.
* Added Knowledge Navigator Analysis to facilitate downloading results as a CSV file for insights into Knowledge base.

## 1.6.1 - Released 2023-08-11
* Added the Knowledge Navigator which is an innovative component of the plugin designed to perform an in-depth analysis of your website for better, more contextual relevant responses by the chatbot.

## 1.6.0 - Released 2023-07-31
* Corrected for inconsistent variable name.

## 1.5.1 - Released 2023-07-27
* Corrected for conversation appending multiple times.

## 1.5.0 - Released 2023-07-26=
* Added support for an avatar and avatar greetings.
* Added support the open chatbot for new visitor vs returning visitor.
* Added additional phrases to the add or removed default AI disclaimer.
* Added an option to turn on/off diagnostics for developer support.

## 1.4.2 - Released 2023-05-13
* Added support for the GPT-4 API in settings - requires access to gpt-4 API, see [https://openai.com/waitlist/gpt-4-api](https://openai.com/waitlist/gpt-4-api).
* Added support for max tokens (the maximum number of tokens to generate in the completion).
* Added support for narrow or wide bot message modes (other options coming soon).

## 1.4.1 - Released 2023-04-21 
* Updated start bot open or closed.
* Add or remove default AI disclaimer.

## 1.4.0 - Released 2023-04-16
* SVN Update Error - 1.2.0 did not update to 1.3.0.

## 1.3.0 - Released 2023-04-16
* Updated Setting Page adding tabs for API/Model, Greetings, and Support.
* Updated directory assets.

## 1.2.0 - Released 2023-04-09
* Removed initial styling on bot to ensure it renders at the appropriate time.
* Save the conversation locally between bot sessions in local storage.

## 1.1.0 - Released 2023-04-08
* If bot is closed stay closed or if open stay open when navigating between pages.
* Ensure the Dashicons font is properly enqueued.
* Added options to change Bot Name, start with the bot Open or Closed, and option to personalize Initial and Subsequent Greetings by the bot.

## 1.0.0 - Released 2023-03-28
* Initial release.

# Upgrade Notice

## 1.0.0
* Initial release.

---

## Notes
- **Full documentation:** [https://kognetiks.com/plugin-support/kognetiks-chatbot-documentation/](https://kognetiks.com/plugin-support/kognetiks-chatbot-documentation/)
- **Support:** [https://kognetiks.com/plugin-support](https://kognetiks.com/plugin-support)
- **License:** GPLv3 or later
- **Author:** Kognetiks  

