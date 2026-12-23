=== Kognetiks Chatbot ===
Contributors: kognetiks
Tags: chat, chatgpt, ai, reporting, insights
Donate link: https://kognetiks.com/wordpress-plugins/donate/
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 2.6.4
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Quiet proof that your website is working. Turn real visitor conversations into clear insight, automatically. No dashboards. No guesswork.

== Description ==

**Quiet Proof for Your Website**

Most websites are having conversations you never see.

Visitors ask questions, express confusion, or look for answers without ever filling out a form or opening a ticket. Traditional analytics don’t show this. Chat logs are too noisy to monitor at scale.

**Kognetiks Chatbot turns those invisible interactions into quiet proof of value.**

Instead of guessing whether your chatbot is helping, you receive clear, human-readable summaries that show what visitors asked, where AI helped, and where attention may be needed.

No dashboards to babysit.
No transcripts to dig through.
Just insight, delivered.

== What Makes This Different ==

Kognetiks is not a novelty chatbot.  It is built for understanding, oversight, and long-term value.

It is designed for **visibility, oversight, and measurable outcomes**, so you can understand how AI is actually being used on your site.

AI assists.
Humans decide.

== Who This Is For ==

This plugin is a strong fit if you:

* Want to know what visitors are really asking
* Care about intent, not just answers
* Need proof that AI is providing value
* Prefer insight delivered automatically
* Value transparency over black-box automation

Common users include:

* Agencies managing client websites
* Consultants and site owners
* Product and content teams
* Founders who want clarity, not noise

== Who This Is Not For ==

This plugin may not be a fit if you:

* Only want a novelty chatbot
* Expect AI to operate without human oversight
* Prefer opaque or fully autonomous systems
* Don’t want visibility into AI behavior

== Key Outcomes ==

With Kognetiks, you can:

* See what visitors asked without reading every transcript
* Understand engagement and intent patterns over time
* Identify unanswered questions and content gaps
* Demonstrate real, ongoing value from conversational AI

== Conversation Digest ==

Automatically summarizes real chatbot interactions, including:

* Common questions and themes
* Signals of confusion, friction, or opportunity
* High-level engagement and sentiment indicators

Reports are delivered automatically to your inbox.

No dashboards required.

== Proof-of-Value Reporting ==

Turns invisible chatbot activity into visible outcomes:

* Usage and engagement trends
* Evidence of support and efficiency gains
* Insight you can act on or share

Ideal for agencies, consultants, and teams who need to justify ongoing value.

== Key Features ==

* Conversation Digest summaries
* Proof-of-value reporting
* Reports are designed to be shared as-is, without explanation
* Supports multiple AI engines (OpenAI, Azure OpenAI, NVIDIA, Anthropic, Mistral, DeepSeek, Google, JAN.AI, Ollama)
* Knowledge Navigator for site-aware responses
* Custom assistants for specific purposes
* Conversation logging with export options
* Sentiment and engagement signals
* Optional voice and speech support
* Embedded or floating chat via shortcode

== Philosophy ==

**Designed for visibility, not guesswork.**

The **Kognetiks Chatbot** helps you understand when AI is helping, when it needs adjustment, and where small changes can quietly make a big difference.

== Installation ==

1. Upload the plugin via Plugins → Add New → Upload Plugin
2. Activate the plugin
3. Go to Settings → Kognetiks Chatbot and choose an AI engine
4. Enter your API key (or connect to a local JAN.AI server)
5. Add the chatbot using `[chatbot]`, `[chatbot style=floating]`, `[chatbot style=embedded]` or `[chatbot style=embedded assistant="asst_xxxxxxxxxxxxxxxxxxxxxxxx"]`
6. Optionally use the Knowledge Navigator to teach the chatbot your site content

== Frequently Asked Questions ==

= Does this require coding? =
No. Setup is point-and-click simple.

= Which LLM engines are supported? =
You can use ChatGPT, NVIDIA, Anthropic, Mistral, DeepSeek, Google, Azure, or a local JAN.AI or Ollama server.

= How do I know if the chatbot is helping? =
Kognetiks provides conversation digests and proof-of-value summaries so you can see usage patterns, intent, and engagement without reviewing every conversation.

= Is it GDPR compliant? =
You control which AI engine processes data. Local AI options keep data on your own server.

== External Services ==

The **Kognetiks Chatbot** plugin relies on external AI services to provide chatbot functionality. It sends user queries and related data to a third-party AI provider for processing and response generation. By using this plugin, you agree to abide by each service's terms of service and privacy policy:

- **OpenAI**: [Terms of Use](https://platform.openai.com/terms) | [Privacy Policy](https://openai.com/policies/privacy-policy/)
- **Azure OpenAI**: [Terms of Use](https://learn.microsoft.com/en-us/legal/cognitive-services/openai/data-privacy?tabs=azure-portal) | [Privacy Policy](https://www.microsoft.com/en-us/privacy/privacystatement)
- **NVIDIA**: [Terms of Use](https://www.nvidia.com/en-us/about-nvidia/nv-accounts/) | [Privacy Policy](https://www.nvidia.com/en-us/about-nvidia/privacy-policy/)
- **Anthropic**: [Terms of Service](https://www.anthropic.com/legal/consumer-terms) | [Privacy Policy](https://docs.anthropic.com/en/docs/legal-center/privacy)
- **DeepSeek**: [Terms of Use](https://chat.deepseek.com/downloads/DeepSeek%20User%20Agreement.html) | [Privacy Policy](https://chat.deepseek.com/downloads/DeepSeek%20Privacy%20Policy.html)
- **Mistral**: [Terms of Service](https://mistral.ai/terms#terms-of-service) | [Privacy Policy](https://mistral.ai/terms#privacy-policy)
- **Google**: [Terms of Use](https://ai.google.dev/gemini-api/terms) | [Privacy Policy](https://policies.google.com/privacy)
- **JAN.AI**: [About](https://jan.ai/about) | [Privacy Policy](https://jan.ai/docs/privacy-policy)
- **Ollama**: [Terms of Service](https://ollama.com/terms) | [Privacy Policy](https://ollama.com/privacy)

**IMPORTANT**:

- This plugin requires an API key from OpenAI, NVIDIA, Anthropic, DeepSeek, Mistral, or Google to function. Without an API key, the chatbot cannot process user queries.

- Ollama runs on a server you choose, and you set its address in the Ollama settings. Models that run locally do not need an API key. Some Ollama models run in Ollama's cloud instead. For those, the Ollama server signs in to Ollama's cloud or uses an Ollama API key, so your prompts leave your server and Ollama's terms and privacy policy apply to them. A remote Ollama host may also require an API key.
- JAN.AI runs models on the server you set up. If you add a cloud provider inside JAN.AI, such as OpenAI or Anthropic, requests for those models are sent to that provider, and its terms and privacy policy apply. Local JAN.AI models do not need an API key. A provider key you add inside JAN.AI is stored and used by JAN.AI.

- Obtain API keys here:

   - [OpenAI API Keys](https://platform.openai.com/account/api-keys)
   - [Azure API Keys](https://azure.microsoft.com/en-us/pricing/purchase-options/azure-account?icid=ai-services)
   - [NVIDIA API Keys](https://developer.nvidia.com/nim)
   - [Anthropic API Keys](https://www.anthropic.com/)
   - [DeepSeek API Keys](https://platform.deepseek.com/sign_in)
   - [Mistral API Keys](https://console.mistral.ai/api-keys)
   - [Google API Keys](https://aistudio.google.com/api-keys)

- By entering your API key from the AI provider of your choice and activating the chatbot, you:

   - Consent to sending user queries and related data to the selected AI provider for processing and response generation.
   - Agree to abide by the provider's terms of service, pricing, and privacy policy.
   - Acknowledge that your data, including text submitted by users, may be transferred to and processed by the AI platform in accordance with its privacy policy.

**NOTE**: You are responsible for any fees associated with the use of the selected AI platform. Be sure to review each provider's pricing and usage policies before proceeding.

**Freemius** ([https://freemius.com](https://freemius.com)) is used for optional account connection, licensing, checkout, the 7-day Premium trial, and premium updates. It is not an AI provider and does not process chatbot conversations.

Free chatbot features work if you skip connecting an account. Freemius is contacted when you start a trial, activate a license, open checkout or the pricing/account screens, or opt in to diagnostics.

When that happens, Freemius may receive the site URL, WordPress version, PHP version, plugin version, and the administrator email used for the account. Visitor queries and chatbot messages are never sent to Freemius.

- [Freemius Terms of Service](https://freemius.com/terms/)
- [Freemius Privacy Policy](https://freemius.com/privacy/)

== Third-Party Libraries ==

**MathJax 3.2.0**

Kognetiks Chatbot includes locally hosted MathJax components for mathematical notation rendering in chatbot conversations.

- License: Apache License 2.0
- Project: https://www.mathjax.org/
- Source code: https://github.com/mathjax/MathJax-src
- Runtime components: https://github.com/mathjax/MathJax
- The distributed runtime components are included locally; the complete development source is publicly available from the MathJax project.

The bundled MathJax components are configured with additional security controls appropriate for rendering chatbot content.

== Disclaimer ==

WordPress, OpenAI, ChatGPT, NVIDIA, NIM, Anthropic, Claude, DeepSeek, Mistral, Google, Azure, JAN.AI and related trademarks are the property of their respective owners. Ollama and related trademarks are the property of Ollama Inc. Kognetiks is an independent entity and is not affiliated with, endorsed by, or sponsored by WordPress Foundation, OpenAI, NVIDIA, Anthropic, DeepSeek, Mistral, Google, JAN.AI, Ollama or other AI vendor or platform.

== Screenshots ==

1. Proof-of-value reporting
2. Conversation Digest summary
3. Floating chatbot
4. Embedded chatbot
5. Chatbot settings and configuration

== Changelog ==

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

### Security
* **Public content indexing**: Knowledge Navigator, local knowledge, and context-engine paths now apply shared eligibility rules so private, password-protected, draft, and other nonpublic WordPress content is excluded from indexing and retrieval under those rules.
* **Generated cache integrity**: Supported Sentential and Lexical generated-cache artifacts are authenticated with HMAC-based signatures. Modified or incomplete artifacts are rejected fail-closed, with controlled recovery instead of loading untrusted cache data.
* **Generated PHP cache guards**: Applicable generated PHP cache files include direct-access guards and validate authenticated cache data before load.
* **Signing context update**: Generated-file integrity now uses the versioned signing context `chatbot-chatgpt-gfi-v1`. Previously signed Sentential and Lexical caches are not signature-compatible and must be regenerated after upgrade.

### Improvements
* **Per-site cache storage**: Applicable generated caches are stored under site-specific directories in WordPress uploads, keeping generated data separate from installed plugin source.
* **Build concurrency**: Exclusive publication locking, caller-bound build ownership, and stale-worker fencing reduce the risk that an older builder overwrites a newer generation.
* **Interrupted builds**: Recovery handling for abandoned or interrupted cache builds is improved so a stuck build can be resumed or replaced safely.
* **Legacy cache cleanup**: Optional support is available to inventory and remove obsolete generated-cache artifacts from earlier layouts. Cleanup execution remains off unless explicitly enabled by the site operator; multisite shared-root cleanup has not been broadly validated.

### Upgrade Notes
* After upgrading to 2.6.1, regenerate Sentential and Lexical generated caches so they are signed with the new integrity format and signing context.
* Do not treat cache integrity authentication as a guarantee that every executable file on the server is harmless; it authenticates supported generated artifacts the plugin manages.

= 2.6.0 - Released 2026-11-17 =

### Security
- Fixed a stored cross-site scripting vulnerability involving MathJax rendering of untrusted mathematical expressions.
- Added secure mathematical rendering that prevents unsafe URLs and executable attributes from being introduced into chatbot content.
- Restricted MathJax processing to chatbot content, preventing the plugin from interpreting unrelated WordPress comments and page content.
- Improved MathJax initialization, dependency isolation, and asset versioning.

### Compatibility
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

= 2.4.4 - Released 2026-02-07 =

### Improvements
* **Documentation**: Added Unanswered Questions Detection Analysis documentation.
* **Vendor management**: Refined free→trial→premium upgrade path and messaging.
* **Reporting**: Modal prompts conversation logging when enabling digest or proof-of-value reports.
* **Uninstall**: Improved uninstall process and version handling.

### Bug Fixes
* Suppressed vendor notices and quieted third-party warnings.
* Replaced select error_log calls with back_trace for cleaner debugging.

= 2.4.3 - Released 2026-01-24 =

### Bug Fixes

* **Bug Fixes**: Fixed unsaved changes modal and assistant management.

= 2.4.2 - Released 2026-01-14 =

### Bug Fixes

* **Bug Fixes**: Premium features bug fixes and improvements.

= 2.4.1 - Released 2026-01-06 =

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

= 2.4 - Released 2025-12-23 =

### New Features
* **Ukrainian Language Support**: Added comprehensive Ukrainian language translation support with 131+ translated strings for chatbot-user interaction messages.

### Bug Fixes
* Fixed "headers already sent" errors affecting assistant API calls and conversation handling.
* Resolved infinite retry loop issues with OpenAI and Azure assistants.
* Improved graceful fallback handling when translation files are missing.
* Enhanced error handling for "system is busy processing" scenarios.
* Fixed deprecated error messages and warnings for PHP 8.5.0 compatibility.
* Fixed duplicate request detection errors and clear conversation failures across all API providers.
* Resolved SQL injection vulnerabilities in transient cleanup functions.

### Improvements
* Adjusted Token Usage font styling in dashboard widget to eliminate overflow issues.
* Updated OpenAI documentation links and fixed formatting issues throughout documentation.
* Improved code organization and maintainability.

= 2.3 - Released 2025-04-24 =

### New Features
* **Google API**: Added support for Google's API for advanced conversational capabilities.
* **Insights Dashboard**: Comprehensive dashboard providing conversation statistics, sentiment analysis, engagement metrics, and token usage tracking.
* **Mistral API**: Added Settings and API for Mistral's chat completions and agents, including realtime websearch support.
* **Conversation Digest**: Added feature to send conversation digest to site admin via email.
* **Conversation Locking**: Implemented mechanism to prevent multiple simultaneous requests.
* **JAN.AI Local Server**: Updated support for JAN.AI local server v0.6.8 with API key support.

### Improvements
* Improved conversation history display for logged-in users.
* Enhanced input processing to handle impatient user interactions more gracefully.
* Fixed dashboard widget errors and improved LaTeX rendering functionality.
* Improved error logging for developers.

= 2.2 - Released 2024-11-22 =

### New Features
* **Azure OpenAI**: Added support for Azure OpenAI API.
* **DeepSeek API**: Added support for DeepSeek's API and Reasoner model (DeepSeek-R1).
* **Anthropic API**: Added support for Anthropic's API.
* **Multiple Language Translations**: Added translations for Czech, German, Spanish, French, Italian, Polish, Portuguese, and Russian.
* **Customizable Icons**: Added support for custom icons to replace default chatbot icons.
* **Sentential Context Model**: Added beta support for response generation using site content without external AI platforms.
* **Display Message Count**: Added setting to display message count in chatbot responses (e.g., 29/50).
* **Conversation Transcript**: Added feature to send conversation transcript to site admins.
* **Dashboard Widget**: Added widget to display chatbot statistics and token usage in WordPress admin.
* **Custom Post Types**: Added support for custom post types to Knowledge Navigator.

### Improvements
* Enhanced Assistant context with site content for improved responses.
* Improved Knowledge Navigator for more accurate and relevant responses.
* Added glyph rendering support (enable/disable).
* Improved response formatting for better readability.
* Added option to include post/page excerpts in chatbot responses.
* Enhanced security for assistant management and support page access.
* Improved rate limit exceeded error handling with automatic retry.
* Performance improvements with minimized database calls.

= 2.1 - Released 2024-08-22 =

### New Features
* **NVIDIA NIM API**: Added support for NVIDIA's NIM API.
* **Speech Recognition**: Added support for speech recognition to transcribe speech into text.
* **Remote Server Access**: Added feature to allow access to assistants from remote servers with whitelisting mechanism.
* **Message Limit Periods**: Added options to set message limits for visitors and logged-in users (Hourly, Daily, Weekly, Lifetime).
* **Math Handling**: Enhanced chatbot's ability to render complex mathematical expressions.

### Improvements
* Improved conversation continuity for visitors and logged-in users across sessions.
* Enhanced Knowledge Navigator algorithm to prioritize search results by relevance and recency.
* Improved table formatting in chatbot responses.
* Fixed script load order to prevent incorrect style application.
* Code cleanup and optimization with standardized variable names.
* Added JavaScript version control for cache busting.
* Improved conversation log CSV export handling.
* Fixed charset fallback to utf8 when utf8mb4 is not supported.
* Added option to suppress footer chatbots when embedded on page.

= 2.0 - Released 2024-05-09 =

### New Features
* **Enhanced Assistant Management**: New intuitive interface for managing all chatbot Assistants.
* **Assistant Configuration**: Added Max Prompt Tokens, Max Completion Tokens, Temperature, and Top P settings for Assistants.
* **Dynamic Shortcodes**: Added support for dynamic shortcodes with Assistant ID selection.
* **Transcript Download**: Added option for users to download conversation transcripts.
* **File Download Support**: Added support for downloading files generated on OpenAI platform.
* **Custom Error Handling**: Added option to display custom error messages to users.
* **Model Support**: Dynamic addition of latest OpenAI models including gpt-4o and gpt-4o-mini.
* **Error Log Management**: Added ability to manage, download, and delete chatbot error logs.
* **Conversation Continuation**: Added setting to enable conversation continuation after returning to previously visited pages.
* **Whisper API Prompting**: Improved speech-to-text prompting capabilities.
* **Interaction Limiting**: Expanded interaction limiting for visitors and logged-in users.

### Improvements
* Improved Knowledge Navigator settings tab organization.
* Enhanced security for file upload options.
* Improved shortcode handling and Assistant selection.
* Revised reporting settings layout and export functions.
* Fixed conversation logging and session handling.
* Improved image sizing and Knowledge Navigator analysis capabilities.

= 1.9 - Released 2024-02-21 =

### New Features
* **Plugin Rebranding**: Changed name to Kognetiks Chatbot.
* **Voice Options**: Added voice options (Allow, Echo, Fable, Onyx, Nova, Shimmer) and output formats (MP3, Opus, AAC, FLAC, WAV, PCM).
* **Image and Speech Generation**: Added support for DALL-E image generation and TTS text-to-speech models.
* **Multiple File Uploads**: Enabled multiple file uploads to Assistants.
* **Conversation History Shortcode**: Added [chat_history] shortcode for logged-in users.
* **Hot Prompts**: Added option to call chatbot with hot prompts via shortcode.
* **Thread Retention**: Added thread retention periods (default 36 hours, up to 720 hours) for Assistant conversation continuity.
* **Transcript Downloads**: Added option to download transcripts to text files.
* **Customizable Input Rows**: Added option to set number of rows for message input (1-10).
* **Assistant API Versioning**: Added option to select OpenAI Assistants v1 or v2 API.
* **Daily Message Limits**: Added daily chatbot message limit (defaults to 999).

### Improvements
* Improved chatbot responses with bullet points and titles for links.
* Enhanced Knowledge Navigator for large sites with TF-IDF scoring depth parameter.
* Expanded enhanced responses from 1 to selectable number (1-10).
* Improved conversation clearing and inter-page handling.
* Enhanced HTML markup handling in responses.
* Improved Knowledge Navigator to include/exclude posts, pages, products, and comments.
* Re-sequenced custom CSS loading for easier customization.
* Added audience choice options (All Audiences, Logged-in Only, Visitors Only).
* Comprehensive cleanup upon plugin uninstallation.

= 1.8 - Released 2024-01-24 =

### New Features
* **Custom Avatars**: Added support for custom avatars with settings page.
* **Appearance Settings**: Added Appearance Chatbot settings tabs to override CSS.
* **Token Reporting**: Added reporting and data export for prompt, completion, and total tokens.
* **Conversation Logging**: Added conversation logging to retain visitor and chatbot exchanges.
* **Alternate API Endpoints**: Added support for alternate API endpoints via URL setting.
* **Timeout Settings**: Added adjustable timeout settings to prevent long-running queries.

### Improvements
* Improved mobile experience with active adjustments for orientation changes.
* Enhanced conversation continuity for longer interactions.
* Added conversation reset functionality.
* Improved CSS organization and removed unnecessary styling.
* Fixed font color in appearance settings.
* Added user customizable CSS rules support.
* Fixed iOS and Chrome mobile issues.
* Improved file download handling for conversation and interaction data.

= 1.7 - Released 2023-12-07 =

### New Features
* **OpenAI Assistants Support**: Added support for Custom GPTs developed in OpenAI Playground.
* **Unlimited Assistants**: Added support for unlimited Assistants with shortcode parameters.
* **Embedded and Floating Chatbots**: Added support for embedded or floating chatbot styles via shortcode.
* **Learning Messages**: Added option for none, random, or custom learning messages.
* **File Uploads**: Added file uploads to Assistants for processing, search, and retrieval.
* **Multi-line Input**: Expanded input to accommodate multi-line for both embedded and floating styles.
* **Conversation Logging**: Added conversation logging to retain visitor and chatbot exchanges.

### Improvements
* Improved Custom GPT Assistants with update thread handling.
* Enhanced Knowledge Navigator with expanded HTML tag removal and special character handling.
* Added localization for stop words, learning messages, and error messages.
* Improved conversation continuity across pages.
* Enhanced multithreading processing for multiple simultaneous interactions.
* Reduced wait duration when using Assistants.
* Fixed GPT Assistant selection in shortcodes.
* Improved conversation reset and clearing functionality.

= 1.6 - Released 2023-07-31 =

### New Features
* **Knowledge Navigator**: Added innovative component to perform in-depth analysis of website for better, context-aware responses.
* **Cron Scheduling**: Added cron scheduling for Knowledge Navigator to refresh knowledge base (hourly, daily, weekly).
* **Knowledge Navigator Analysis**: Added analysis tool to download results as CSV for insights.
* **Custom Buttons**: Added option for two user-configurable buttons at bottom of chatbot.
* **API Key Validation**: Added option to check API key validity.
* **Echo Knowledge Base Support**: Added support for Echo Knowledge Base (EKB) post_type.
* **GPT-4 Turbo Support**: Expanded OpenAI models to include GPT-4 Turbo.
* **Seasonal Avatars**: Added expanded selection of seasonal avatars (Chinese New Year, Christmas, Fall, Halloween, Spring, Summer, Thanksgiving, Winter).

### Improvements
* Updated Knowledge Navigator acquisition of site content.
* Added reporting of chatbot interactions to Knowledge Navigator.
* Improved Knowledge Navigator handling of site content.
* Enhanced CSS adaptation for theme compatibility.
* Improved formatting of chatbot responses.
* Added custom chatbot message prompt option.
* Enhanced diagnostic and error logging for developers.
* Added output buffering.

= 1.5 - Released 2023-07-26 =

### New Features
* **Avatar Support**: Added support for avatars and avatar greetings.
* **Visitor Detection**: Added support to open chatbot for new visitor vs returning visitor.
* **AI Disclaimer**: Added additional phrases to add or remove default AI disclaimer.
* **Diagnostics Toggle**: Added option to turn on/off diagnostics for developer support.

### Improvements
* Fixed conversation appending multiple times.
* Fixed inconsistent variable names.

= 1.4 - Released 2023-04-16 =

### New Features
* **GPT-4 API Support**: Added support for GPT-4 API in settings.
* **Max Tokens**: Added support for max tokens (maximum number of tokens to generate).
* **Bot Message Modes**: Added support for narrow or wide bot message modes.

### Improvements
* Updated start bot open or closed option.
* Updated Setting Page with tabs for API/Model, Greetings, and Support.
* Updated directory assets.

= 1.3 - Released 2023-04-16 =

* Updated Setting Page adding tabs for API/Model, Greetings, and Support.
* Updated directory assets.

= 1.2 - Released 2023-04-09 =

* Removed initial styling on bot to ensure proper rendering timing.
* Added local storage to save conversation between bot sessions.

= 1.1 - Released 2023-04-08 =

* Added bot state persistence when navigating between pages (stays open or closed).
* Ensured Dashicons font is properly enqueued.
* Added options to change Bot Name, start with bot Open or Closed, and personalize Initial and Subsequent Greetings.

= 1.0 - Released 2023-03-28 =

* Initial release.

== Upgrade Notice ==

= 2.6.4 =

* **Ollama**: Ollama is now an AI platform option. Set its server address and model in the new Ollama settings tab. Local Ollama models do not need an API key, and the first installed model is selected by default.
* **Ollama timeout**: Ollama has its own timeout setting, so large models that take minutes to load can finish. The timeout is capped at 10 minutes.
* **Premium override**: The developer premium override is honoured only when `CHATBOT_CHATGPT_DEV_PREMIUM` is defined as `true` in wp-config.php.
* **Proof of Value emails**: Scheduled Proof of Value reports now run on WP-Cron in every build. Previously, the free tier's weekly report had no listener.
* **Proof of Value scheduling**: Scheduled events are found whatever their arguments, so duplicate events are no longer created.
* **JAN.AI (Local Server) settings**: The API key, model, and connection status now use the correct saved settings.
* **JAN.AI default address**: The default base URL is now `http://127.0.0.1:1337/v1`.
* **Local and Ollama errors**: Errors from these servers are returned as chat replies, so the typing indicator clears.

= 1.0.0 =
* Initial release.
