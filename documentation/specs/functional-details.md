# Kognetiks Chatbot - Functional Specification

## Overview

The **Kognetiks Chatbot** is a comprehensive WordPress plugin that integrates advanced AI capabilities into WordPress websites. It provides intelligent conversational experiences through multiple AI platforms, offering both cloud-based and local AI solutions for enhanced visitor engagement, customer support, and interactive assistance.

**Version:** 2.6.4
**License:** GPLv3 or later  
**WordPress Compatibility:** Tested up to WordPress 7.1.4

## Core Functionality

### AI Platform Integration

The plugin supports multiple AI platforms, allowing users to choose the most suitable option for their needs:

#### Supported AI Platforms

1. **OpenAI**
   - Models: GPT-3.5-turbo, GPT-4, GPT-4-turbo, GPT-4o, GPT-4o-mini, and variants
   - Capabilities: Text generation, image generation (DALL-E), speech synthesis (TTS), speech recognition (Whisper)
   - API Endpoint: https://api.openai.com/v1/

2. **Anthropic Claude**
   - Models: Claude-3-5-sonnet-latest, Claude-3-opus, Claude-3-sonnet, Claude-3-haiku
   - Capabilities: Advanced text generation with safety features
   - API Endpoint: https://api.anthropic.com/

3. **Azure OpenAI**
   - Models: GPT-3.5-turbo, GPT-4, GPT-4-turbo variants
   - Capabilities: Text generation, image generation, speech synthesis
   - Integration with Microsoft Azure cloud services

4. **DeepSeek**
   - Models: DeepSeek-chat, DeepSeek-reasoner (DeepSeek-R1)
   - Capabilities: Text generation, reasoning capabilities
   - API Endpoint: https://api.deepseek.com/

5. **Google Gemini**
   - Models: gemini-2.0-flash, gemini-3.0-flash, gemini-flash-latest and variants
   - Capabilities: Text generation
   - API Endpoint: https://generativelanguage.googleapis.com/v1beta 

6. **Mistral**
   - Models: Mistral-7B-Instruct, Mistral-8x7B-Instruct, Mistral-8x22B-Instruct
   - Capabilities: Text generation, agent functionality
   - API Endpoint: https://api.mistral.ai/
   
7. **NVIDIA NIM (NVIDIA Inference Microservices)**
   - Models: Various NVIDIA-optimized models including Llama variants
   - Capabilities: High-performance text generation
   - Optimized for NVIDIA hardware

8. **Local Server (JAN.AI)**
   - Models: Various open-source models (Llama, Mistral, etc.)
   - Capabilities: Local processing, privacy-focused
   - No external API calls required

9. **Markov Chain (Beta)**
   - Capabilities: Basic text generation using statistical models
   - No external API required

10. **Transformer Models**
   - Models: lexical-context-model, sentential-context-model, sentential-context-model-lite
   - Capabilities: Local transformer-based text generation
   - No external API required

### Display Styles

The chatbot supports two primary display styles:

1. **Floating Style**
   - Appears as a floating widget on the page
   - Can be positioned in corners or fixed locations
   - Minimizable/maximizable interface
   - Mobile-responsive design

2. **Embedded Style**
   - Integrated directly into page content
   - Appears as part of the page layout
   - Suitable for dedicated chatbot pages or sections

### Shortcode Implementation

The plugin uses WordPress shortcodes for easy integration:

**Basic Shortcodes:**
- `[chatbot]` - Default floating chatbot
- `[chatbot style="floating"]` - Explicit floating style
- `[chatbot style="embedded"]` - Embedded style

**Dynamic Shortcodes:**
- `[chatbot-1]`, `[chatbot-2]`, etc. - Direct assistant access by number
- `[assistant-1]`, `[assistant-2]`, etc. - Alternative syntax (normalized to chatbot-n)
- `[agent-1]`, `[agent-2]`, etc. - Alternative syntax (normalized to chatbot-n)
- Automatically registered for each configured assistant

**Advanced Shortcodes:**
- `[chatbot style="floating" model="gpt-4"]` - Specific AI model
- ```[chatbot style="embedded" assistant="asst_xxxxxxxxxxxxxxxxxxxxxxxx"]``` - Custom assistant by ID
- `[chatbot style="embedded" assistant="primary"]` - Use primary assistant
- `[chatbot style="embedded" assistant="alternate"]` - Use alternate assistant
- `[chatbot style="floating" audience="logged-in"]` - Audience targeting (all, logged-in, visitors)
- `[chatbot style="embedded" prompt="How can I help you?"]` - Initial prompt (hot prompt)

**Hot Prompt Shortcodes:**
- `[chatbot prompt="What happened on this day in history?"]` - Start conversation with initial prompt
- Works with both floating and embedded styles
- Compatible with assistants

**Model-Specific Shortcodes:**
- `[chatbot style="embedded" model="dall-e-3"]` - Image generation
- `[chatbot style="embedded" model="tts-1-1106"]` - Text-to-speech
- `[chatbot style="embedded" model="whisper-1"]` - Speech recognition

**Conversation History Shortcodes:**
- `[chatbot_chatgpt_history]` - Display logged-in user's conversation history
- `[chatbot_conversation]` - Alternative syntax for conversation history
- `[chat_history]` - Shortest syntax for conversation history
- **Note**: Only available to logged-in users
- Displays conversations grouped by date with collapsible threads

## Advanced Features

### Assistant Management

The plugin supports OpenAI Assistants for enhanced functionality:

- **Unlimited Assistants**: Deploy multiple assistants with unique IDs
- **API Version Selection**: Choose between v1 and v2 Assistant APIs
  - v2 is the default (recommended)
  - v1 available for backward compatibility
  - See OpenAI Migration Guide for details
- **Custom Instructions**: Tailor assistant behavior with specific instructions
- **Additional Instructions**: Extra context for prompts
- **File Upload Support**: Assistants can process uploaded files (multiple file uploads supported)
- **Thread Management**: Maintain conversation context across sessions
- **Thread Retention**: Configurable conversation thread retention periods
  - Default: 36 hours
  - Maximum: 720 hours (30 days)
  - Maintains conversation context across sessions
  - Automatic cleanup of expired threads
- **Enhanced Context for Assistants**: Option to enhance Assistant context with site content
  - Pulls information from posts, pages, products, and custom post types
  - Provides richer and more accurate answers
  - Integrates with Knowledge Navigator data
  - Can include post/page excerpts in responses
- **Assistant Attributes**: Comprehensive configuration options
  - Max Prompt Tokens: Controls maximum prompt token usage
  - Max Completion Tokens: Controls maximum completion token usage
  - Temperature: Controls randomness (0-2)
  - Top P: Controls diversity via nucleus sampling (0-1)
  - Display Assistant Name: Show/hide assistant name in conversations

### Knowledge Navigator

An intelligent content analysis system that enhances chatbot responses:

- **Website Content Analysis**: Scans posts, pages, products, and custom post types
- **TF-IDF Analysis**: Identifies relevant keywords and content relationships
  - Configurable depth parameter based on content length
  - Prioritizes results matching highest number of input words
  - Ordered by relevance and recency
- **Scheduled Updates**: Automatic content scanning (hourly, daily, weekly, or cancel)
- **Enhanced Responses**: Provides contextually relevant links to site content
  - Configurable number of enhanced responses (1-10)
  - Can include post/page excerpts
  - Shows titles along with links
- **Custom Post Type Support**: Works with WooCommerce products and other custom types
- **Content Filtering**: 
  - Include/exclude posts, pages, products, and comments
  - Only considers published posts and approved comments
- **Analysis Export**: Download analysis results as CSV for insights
- **Learning Messages**: Option for none, random, or custom learning messages
- **Suppress Learning Messages**: Control display of learning messages

### Insights and Reporting

Comprehensive insights package for monitoring chatbot performance, consisting of three integrated components:

**Note**: The terminology has been updated from "Analytics" to "Insights" throughout the plugin for better clarity.

#### Insights Dashboard

Real-time analytics dashboard accessible directly in the WordPress admin panel:

- **Conversation Statistics**: Track total conversations, unique visitors, and engagement metrics
- **Sentiment Analysis**: Analyze user sentiment in conversations with automated or manual scoring
  - Average sentiment scores (range: -1.0 to +1.0)
  - Positive conversation percentages
  - Separate analysis for visitor/user messages vs chatbot responses
- **Engagement Analysis**: Evaluate chatbot effectiveness
  - High engagement rate tracking
  - Average messages before drop-off
  - Session duration metrics
- **Message Statistics**: Track message volume and types
  - Total messages exchanged
  - Visitor vs chatbot message breakdowns
- **Token Usage Tracking**: Monitor API usage and costs
  - Daily token consumption
  - Cost estimation capabilities
- **Period Comparison**: Compare performance across different time periods (Today vs Yesterday, This Week vs Last Week, etc.)
- **Data Export**: CSV export of conversation, interaction, and token data
- **Performance Metrics**: Response times, success rates, error tracking

#### Conversation Digest Email

Automated email reports delivering conversation summaries and transcripts directly to your inbox:

- **Automated Delivery**: Conversations automatically collected and sent at regular intervals
- **Frequency Options**: 
  - Free users: Weekly only
  - Premium users: Hourly, Daily, or Weekly
- **Free Tier Content**: Summary statistics including total conversations, pages with activity, unique visitors, and logged-in users
- **Premium Tier Content**: Full conversation transcripts with:
  - Complete message-by-message transcripts with timestamps
  - Session IDs, user IDs, page IDs, and thread IDs
  - Assistant names used
  - Clear Visitor vs Chatbot message labeling
- **Smart Tracking**: 
  - Incremental time windows (no duplicates)
  - Session-based grouping
  - Filtered content (excludes token data and system messages)
- **Use Cases**: Monitor activity without daily logins, quality assurance reviews, content planning, customer service follow-ups

#### Proof of Value Reports Email

Premium email reports providing actionable insights and performance metrics:

- **Performance Metrics**: 
  - Total conversations and messages
  - Estimated time saved
  - Resolved rate
  - Engagement depth
- **Top Pages by Chat Activity**: Identify which pages generate the most chatbot interactions
- **Top Assistants Used**: Track which chatbot assistants are most frequently utilized
- **Top Unanswered Questions**: Automatic detection of questions the chatbot couldn't answer
  - Pattern-matching for fallback responses
  - Question identification and frequency ranking
  - Knowledge gap identification
- **Suggested Next Steps**: Actionable recommendations based on chatbot performance
- **Use Cases**: Identify knowledge gaps, improve knowledge base, track performance trends, measure optimization impact

**Configuration**: All insights features require conversation logging to be enabled. Configure email reports in **Chatbot Settings** → **Reporting** tab → **"Conversation Digest and Insight Settings"** section.

### Dashboard Widget

Real-time statistics widget in WordPress admin dashboard:

- **Chat Activity Graph**: Visual representation of conversations over time
  - Bar chart showing conversations per day/hour
  - Scrollable horizontal view
  - Time period selection: 24 hours, 7 days, 30 days, 90 days, 365 days

- **Statistics Display**:
  - Total Sessions or Interactions (selectable view type)
  - Average Conversation Duration (human-readable format)
  - Token Usage: Prompt tokens, Completion tokens, Total tokens

- **View Types**:
  - Sessions: Unique conversations
  - Interactions: Total messages exchanged

- **Access**: Available to administrators in WordPress dashboard

### Remote Widget Access

Cross-domain chatbot deployment with security controls:

- **Domain-Assistant Pair Whitelisting**: Secure access control
  - Pairs domains with specific chatbot shortcodes
  - Format: `domain.com,chatbot-n`
  - Only whitelisted pairs can access chatbots

- **Widget Endpoint**: Dedicated endpoint for remote access
  - URL: `/kognetiks-chatbot-widget/` (signed `assistant` + `token` query args)
  - Legacy `widgets/chatbot-widget-endpoint.php` redirects into WordPress; it does not load `wp-load.php`
  - Supports iframe embedding
  - Dynamic resizing support
  - Authorization is HMAC token + exact-host allowlist; Referer is audit-only
  - CSP `frame-ancestors` limits which sites may embed the iframe

- **Widget Logging**: Track all remote access attempts
  - Valid and invalid access logging
  - Download and manage logs via Tools tab
  - Security monitoring and audit trail

- **Use Cases**:
  - Deploy chatbot on multiple domains
  - Embed chatbot in external websites
  - Multi-site deployments
  - White-label solutions

### User Experience Features

- **Personalized Greetings**: Dynamic greetings using WordPress user data
- **Custom Avatars**: Upload custom avatars or choose from seasonal options
- **Audience Targeting**: Show chatbot to all users, logged-in users, or visitors only
- **Message Limits**: The server enforces a separate cap for guests and for logged-in accounts
  - Period options: Hourly, Daily, Weekly, Monthly, Quarterly, Yearly, and Lifetime
  - Until a visitor limit is saved, guests are limited to 20 messages per day. A saved limit stays as saved. Until a user limit is saved, each account is limited to 999 messages over Lifetime.
  - A prompt over 4,000 characters is refused. Guests are also limited to 10 messages per minute per address. Accounts, including administrators, are limited to 20 messages per minute.
  - A guest must stay under both the signed visitor cookie and the address cap. The on-screen count is a display.
  - Message count display shows current usage (e.g., "29/50")
  - The selected period resets the count. Lifetime keeps the count at the selected number.
- **Message Count Display**: Show message count in responses (e.g., "29/50") to help users track their usage against limits
- **Custom Buttons**: Support for up to 4 customizable buttons
  - Can be displayed on floating only, embedded only, or both styles
  - Each button can link to any URL (pages, contact forms, email, etc.)
  - Configurable button names and links
  - Useful for directing users to important pages or actions
- **Voice Options**: Multiple voice choices for text-to-speech
  - Available voices: Alloy, Echo, Fable, Onyx, Nova, Shimmer
  - Output formats: MP3, Opus, AAC, FLAC, WAV, PCM
  - Read Aloud feature can be enabled/disabled
  - Voice selection per assistant or globally
- **Conversation Locking**: Prevents multiple simultaneous requests
  - Prevents duplicate submissions
  - Improves user experience by handling impatient interactions
  - Reduces race conditions and API errors
- **Conversation Continuity**: Maintain context across page navigation
- **Conversation Continuation**: Maintain conversations when returning to previously visited pages
- **Glyph Rendering**: Enable/disable glyph rendering in responses (enabled by default)
- **Math Handling**: LaTeX rendering for complex mathematical expressions
- **Transcript Downloads**: Users can download conversation transcripts as text files
- **Input Rows Configuration**: Set number of rows for message input (1-10 rows)
- **Force Page Reload**: Option to force page reload when conversation is cleared
- **Suppress Footer Chatbots**: Automatically suppress footer chatbots when embedded chatbot is present on page
- **Mobile Optimization**: Responsive design for all device types

### Security and Privacy

- **API Key Encryption**: Secure storage of API credentials
- **Conversation Locking**: Prevents duplicate requests and race conditions
- **Input Sanitization**: XSS protection and data validation
  - Shortcode attribute sanitization
  - HTML content sanitization with wp_kses_post
  - SQL injection prevention with prepared statements
- **Remote Access Control**: Whitelist specific domains for remote widget access
  - Domain-assistant pair validation
  - Request validation and logging
- **Data Retention Settings**: Configurable conversation log retention periods
- **Error Log Management**: 
  - Download and delete error logs
  - Diagnostic tools for troubleshooting
  - Secure error logging with access controls
- **Session Management**: 
  - Unique visitor identification via cookies
  - Secure cookie handling (HttpOnly, Secure flags)
  - User ID tracking for logged-in users

## Configuration Options

### General Settings

- **AI Platform Selection**: Choose primary AI provider
- **Chatbot Name**: Customize chatbot identity
- **Start Status**: Configure initial display state (Open/Closed)
- **Start Status New Visitor**: Separate setting for new visitors
- **Message Limits**: Set interaction limits per user type. The server enforces the saved number.
  - Period options: Hourly, Daily, Weekly, Monthly, Quarterly, Yearly, and Lifetime
  - Separate limits for visitors and logged-in users. An unsaved visitor limit is 20 per day. An unsaved user limit is 999 over Lifetime.
  - A prompt over 4,000 characters is refused. Guests are limited to 10 messages per minute per address, and each account to 20 per minute.
  - Display message count option
- **Timeout Settings**: Configure request timeout values
- **Conversation Continuation**: Enable/disable conversation continuation after page return
- **Force Page Reload**: Option to force page reload when conversation cleared

### API Configuration

Each AI platform requires specific configuration:

- **API Keys**: Secure credential management
- **Model Selection**: Choose specific models for different tasks
- **Rate Limiting**: Configure request limits and retry logic
- **Endpoint Configuration**: Custom API endpoints for enterprise use

### Appearance Customization

- **CSS Customization**: User-defined stylesheet support
- **Color Schemes**: Background, text, and accent colors
- **Font Settings**: Typography customization
- **Dimensions**: Width, height, and positioning options
- **Icon Customization**: Custom send, upload, and control icons

### Advanced Features

- **Voice Settings**: Text-to-speech configuration
  - Voice selection (Alloy, Echo, Fable, Onyx, Nova, Shimmer)
  - Output format selection (MP3, Opus, AAC, FLAC, WAV, PCM)
  - Read Aloud enable/disable
- **File Upload**: Enable/disable file processing
  - Multiple file upload support
  - File type restrictions
  - Security measures for file handling
- **Transcript Downloads**: Allow users to download conversation history
- **Remote Widget Access**: Enable cross-domain chatbot access
  - Domain whitelisting
  - Widget logging
- **Diagnostic Tools**: Error logging and troubleshooting utilities
  - Error log management (download/delete)
  - Diagnostic mode toggle
  - Verbose logging options
- **Glyph Rendering**: Enable/disable glyph rendering in responses
- **Math Handling**: LaTeX rendering for mathematical expressions
- **Input Rows**: Configure number of rows for message input (1-10)
- **Custom Error Messages**: Display custom error messages to users
- **Unsaved Changes Warning**: Modal to warn about unsaved settings changes

## Technical Requirements

### WordPress Requirements

- **WordPress Version**: 7.1 or higher
- **PHP Version**: 7.0 or higher (tested with PHP 8.2.12)
- **MySQL**: 5.6 or higher
- **Memory**: Minimum 128MB PHP memory limit
- **Storage**: Varies based on conversation logging settings

### External Dependencies

- **API Keys**: Required for cloud-based AI platforms
- **Internet Connection**: Required for API calls (except local server mode)
- **HTTPS**: Recommended for secure API communication

### Database Schema

The plugin creates several database tables:

- **Conversation Logs**: Stores chat interactions
  - Session IDs, User IDs, Page IDs
  - Message text, timestamps
  - Thread IDs, Assistant IDs
  - Token usage (prompt, completion, total)
  - Sentiment scores
- **Knowledge Navigator Data**: Content analysis results
  - TF-IDF scores
  - Keyword relationships
  - Content metadata
- **Insights Data**: Performance and usage metrics
  - Conversation statistics
  - Engagement metrics
  - Token usage tracking
- **Assistant Threads**: OpenAI Assistant conversation threads
  - Thread retention management
  - Context preservation
- **Widget Logs**: Remote widget access logs
  - Access attempts (valid/invalid)
  - Domain and assistant tracking
  - Timestamp and request details

## Installation and Setup

### Installation Process

1. **Plugin Upload**: Upload plugin files to WordPress
2. **Activation**: Activate through WordPress admin
3. **API Configuration**: Enter API keys for chosen AI platform
4. **Basic Settings**: Configure chatbot name, greetings, and display options
5. **Shortcode Placement**: Add shortcodes to desired pages/posts
6. **Knowledge Navigator**: Run initial content scan (optional)

### Initial Configuration Steps

1. Choose AI platform in General Settings
2. Enter API key in corresponding API settings tab
3. Configure chatbot appearance and behavior
4. Set up Knowledge Navigator (optional)
5. Test chatbot functionality
6. Deploy shortcodes to live pages

## Use Cases

### Business Applications

- **Customer Support**: 24/7 automated customer assistance
- **Lead Generation**: Qualify and capture potential customers
- **FAQ Automation**: Answer common questions automatically
- **Product Recommendations**: Suggest products based on user queries

### Educational Applications

- **Student Support**: Answer academic questions
- **Course Information**: Provide course details and enrollment info
- **Learning Assistance**: Help with homework and assignments

### E-commerce Applications

- **Product Support**: Answer product-related questions
- **Order Assistance**: Help with order status and returns
- **Shopping Guidance**: Assist with product selection

### Content Applications

- **Content Discovery**: Help users find relevant content
- **Site Navigation**: Guide users through website sections
- **Information Retrieval**: Answer questions about site content

## Support and Documentation

### Documentation Structure

- **Overview**: General plugin information
- **Settings**: Detailed configuration guides
- **API Documentation**: Platform-specific setup instructions
- **Assistants**: OpenAI Assistant configuration
- **Insights**: Reporting and insights features
- **Support**: Troubleshooting and help resources

### Support Channels

- **Plugin Support**: https://kognetiks.com/plugin-support/
- **Documentation**: Comprehensive online documentation
- **Diagnostic Tools**: Built-in troubleshooting utilities
- **Error Logging**: Detailed error tracking and reporting

### Internationalization and Language Support

- **Multi-Language Ready**: Automatically adapts to WordPress site language
- **Translated Languages**: 
  - Czech, German, Spanish, French, Italian, Polish, Portuguese, Russian, Ukrainian
  - 131+ translated strings for chatbot-user interaction messages
- **Fallback Handling**: Graceful fallback when translation files are missing
- **Localized Content**: 
  - Stop words localization
  - Learning messages localization
  - Error messages localization
  - Fallback pattern translations

### Error Handling and Diagnostics

- **Error Logging**: Comprehensive error tracking and reporting
  - Detailed error logs with timestamps
  - Error log management (download/delete)
  - Diagnostic mode toggle
- **Error Types Handled**:
  - API errors (rate limits, timeouts, invalid keys)
  - Network errors
  - Database errors
  - Validation errors
- **User-Friendly Error Messages**: Custom error messages for users
- **Developer Tools**: 
  - Diagnostic utilities
  - Verbose logging options
  - Error log analysis

## Compliance and Legal

### Data Handling

- **Conversation Logging**: Configurable data retention
- **Privacy Controls**: User data protection measures
- **GDPR Compliance**: European data protection compliance
- **Data Export**: User data export capabilities

### External Service Agreements

Users must agree to terms of service for each AI platform:

- **OpenAI**: Terms of Use and Privacy Policy
- **Anthropic**: Anthropic Terms of Service and Privacy Policy
- **Azure OpenAI**: Microsoft Terms and Privacy Statement
- **DeepSeek**: DeepSeek User Agreement and Privacy Policy
- **Google**: Google User Agreement and Privacy Policy
- **Mistral**: Mistral Terms of Service and Privacy Policy
- **NVIDIA**: NVIDIA Terms and Privacy Policy
- **JAN.AI**: JAN.AI About and Privacy Policy
- **Ollama**: Ollama Terms of Service and Privacy Policy
- **Disclosure (JAN.AI and Ollama)**: Models that run on your own server keep prompts there and need no API key. A cloud provider or cloud model used through JAN.AI or Ollama receives the prompts, under its own terms and privacy policy.

## Version History

## What's new in Version 2.6.4 - Released TBD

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

## What's new in Version 2.6.3 - Released 2026-12-11

### Improvements
* **Assistants**: Assistant IDs and Prompt IDs are no longer required.
* **Assistants tab**: Rows alternate between light blue-grey and white bars to make each assistant's data easier to tell apart.
* **File search answers**: Citation markers are removed from replies. The source document names are listed once at the end of the reply.

### Bug Fixes
* **ChatGPT Assistants**: Bridge and local notices are no longer shown for ChatGPT Assistants.
* **Response text**: Spacing before punctuation at the end of a line is tidied.

## What's new in Version 2.6.2 - Released 2026-11-26

### Bug Fixes
* **Version history**: The version history was missing the 2.6.1 release. It is now included.

## What's new in Version 2.6.1 - Released 2026-11-26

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

## What's new in Version 2.5.9 - Released 2026-11-12

### Improvements
* **Open-tab conversations**: Model memory and Assistants or Responses conversation ids now stay with the open browser tab, the page, and the assistant. Refresh continues that visit. A new tab, or a return after the tab is closed, starts a new provider conversation. Clear deletes that visit's memory and starts a new one. Older conversation ids are not resumed.
* **Account switch**: With Conversation Continuation on, the saved transcript belongs to the WordPress user. Another account in the same tab does not see the previous transcript. Continuation still defaults to Off.
* **Signed visitor cookie**: Send, erase, upload, and queue status refuse a session id that does not match this browser's signed cookie. Read aloud follows the account and the open tab, and no longer falls back to the conversation log.
* **Personal data and logs**: Export and Erase Personal Data include an account's chatbot messages. Error and widget logs store a keyed IP token instead of the raw address, and those folders deny direct web access on Apache.
* **Message limits**: The server enforces the saved visitor and user message caps before it calls the AI provider. A prompt over 4,000 characters is refused. Guests are limited to 10 messages per minute per address, and each account, including administrators, to 20 per minute. A guest must stay under both the signed visitor cookie and the address, so a new cookie leaves the address count in place. Until a visitor limit is saved, the default is 20 messages per day. A limit already saved stays as it was saved.

### Documentation
* **Privacy**: A new privacy guide explains who can see a conversation, the settings that change that, and what remains visible when conversation logging or digest email is on.

## What's new in Version 2.5.8 - Released 2026-11-11

### Bug Fixes

* **OpenAI reasoning models**: Chat requests for GPT-5 and later, and for the o-series, now send max_completion_tokens and omit temperature and top_p, which those models reject.

## What's new in Version 2.5.7 - Released 2026-11-09

### Bug Fixes

* **Save Settings on GPT Assistants**: Assistant ID and Common Name on the new-assistant row were marked required for the whole settings form, so the browser blocked Save Settings until both were filled in. Those fields are required only when you click Add New Assistant.
* **Responses API errors**: An OpenAI error, such as a missing vector store, was saved in the conversation log and then replaced with the generic visitor message. It was not written to the error log. The API message is now recorded with prod_trace before that replacement.


## What's new in Version 2.5.6 - Released 2026-11-07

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

## What's new in Version 2.5.5 - Released 2026-11-01

### Bug Fixes
* **Anthropic replies**: Current Claude models can return a thinking block before the answer. The plugin read only the first block, so a successful reply was replaced with a generic API error. Replies are now taken from the text blocks. Haiku 5.5, Sonnet 5, and Opus 5 turn thinking off so the token cap is available for the answer. Sonnet 5.5 uses between-tools thinking, which does not spend that cap before a normal chat reply.
* **Anthropic output limit**: Opus 5.5 and Fable keep thinking on, and those thinking tokens count against the max tokens setting. A setting below 4,000 is sent as 4,000 for those models. If the model still uses the whole cap before it writes a reply, the chatbot names the model and asks you to increase the Anthropic max tokens setting.

## What's new in Version 2.5.4 - Released 2026-10-31

### Bug Fixes
* **Anthropic model list**: The Anthropic model list had become stale. It is now refreshed from the API.

## What's new in Version 2.5.3 - Released 2026-10-29

### Bug Fixes
* **Transcript download**: Download Transcript now saves a text file in the browser from the conversation shown in that chatbot.

## What's new in Version 2.5.2 - Released 2026-10-28

### Bug Fixes
* **Retired OpenAI models**: OpenAI retired `gpt-3.5-turbo` and `gpt-image-1` on 23 October 2026, and the plugin was still sending them when no newer model was saved. Chat now uses `gpt-5.6-terra` (or `gpt-5.6-sol` for the old `gpt-4` ids), and images use `gpt-image-2.5-flare`. A saved model that is still available is left as you set it.

## What's new in Version 2.5.1 - Released 2026-10-19

### Bug Fixes
* **Security token on send**: Sending a message could show "Oops! Security token is missing. Please refresh the page." The shortcode replaced the page settings after the security token was created, so Send no longer had a token. The shortcode now keeps that token.

## What's new in Version 2.5.0 - Released 2026-10-09

### Bug Fixes
* **File upload and download handling**: Uploaded files, and files saved from an assistant reply, were kept with fewer checks than intended and could use a name supplied with the file. Uploads now require a logged-in user who is allowed to upload, and only when file uploads are turned on. Files are checked against an allowed type list, saved under a name the plugin generates, and the upload, download, audio, and transcript folders no longer run scripts.

## What's new in Version 2.4.9

### Bug Fixes
* **Read aloud cost controls**: The text-to-speech endpoint now stays off when Read Aloud is disabled, rate-limits guests and non-administrators to 5 requests per 10 minutes per IP, and speaks only the latest stored chatbot reply (capped at 2,000 characters, 4,096 hard maximum). Arbitrary visitor text is no longer sent to the paid speech API.

## What's new in Version 2.4.8

### New Features
* **Signed remote widget**: Embed the chatbot on allowlisted remote sites via `/kognetiks-chatbot-widget/` using HMAC tokens bound to each domain + assistant pair. Supporting browsers are limited with CSP `frame-ancestors`. Referer is logged for audit only and is not used for authorization. Remote access stays off until you enable it.

### Improvements
* **OpenAI Responses migration**: OpenAI `asst_` IDs now chat through the Responses API. Local Common Name and Additional Instructions are included in each call. Hosted `pmpt_` prompt objects remain a temporary bridge until 30 November 2026.
* **Vector stores**: Optional `vs_…` ID on each GPT Assistants row enables Responses `file_search` for large documents.
* **AJAX nonce refresh**: Chat sessions can refresh expired nonces. Refresh requires a valid message nonce, is rate-limited for guests, and only returns admin unlock/reset tokens to users with `manage_options`.
* **Internationalization**: Plugin header now declares Text Domain and Domain Path; translations load from `/languages`.

### Bug Fixes
* **Legacy widget bootstrap**: `widgets/chatbot-widget-endpoint.php` no longer walks parent directories to load WordPress; it only redirects to the signed WordPress endpoint.
* **Uninstall**: Delete-on-uninstall now runs after Freemius uninstall as well as a native WordPress uninstall.
* **KFlow**: Conversation-log lookups use prepared SQL.

## What's new in Version 2.4.7

### Bug Fixes
* **Miscellaneous**: Fixed miscellaneous bugs and issues identified after release of version 2.4.6.

## What's new in Version 2.4.6

### Bug Fixes
* **Uninstall**: Fixed uninstall process and version handling.

## What's new in Version 2.4.5

### New Features
* **OpenAI Prompts (Responses API)**: Shortcode now supports prompt IDs (`pmpt_...`) in addition to assistant IDs (`asst_...`) for OpenAI Responses API usage.
* **Conversation Logging**: Added option to retain conversation logs indefinitely.

### Improvements
* **Documentation**: Updated documentation for OpenAI Prompts (Responses API) and Conversation Logging.

### Bug Fixes
* **PHP execution time**: Fixed timeouts on long-running API calls by temporarily adjusting and restoring `max_execution_time` for OpenAI Chat Completions and Assistants API requests.

## What's new in Version 2.4.4

### Improvements
* **Documentation**: Added Unanswered Questions Detection Analysis documentation.
* **Vendor management**: Refined free→trial→premium upgrade path and messaging.
* **Reporting**: Modal prompts conversation logging when enabling digest or proof-of-value reports.
* **Uninstall**: Improved uninstall process and version handling.

### Bug Fixes
* Suppressed vendor notices and quieted third-party warnings.
* Replaced select error_log calls with back_trace for cleaner debugging.

## What's new in Version 2.4.3

* **Bug Fixes**: Fixed unsaved changes modal and assistant management.

## What's new in Version 2.4.2

* **Bug Fixes**: Minor bug fixes and improvements.

## What's new in Version 2.4.1

### New Features
* **Automated Email Reports**: Added Conversation Digest and Proof of Value Reports email functionality with scheduling options
* **Enhanced Fallback Pattern Matching**: Improved detection of unanswered questions by including human messages with clarification/confusion patterns
* **Unsaved Changes Modal**: Added modal to warn users about unsaved changes in settings
* **Insights Tab UI Enhancements**: Minor UI upgrades to the Insights tab for better user experience

### Improvements
* **Email Scheduling**: Enhanced scheduling system for Conversation Digest and Proof of Value emails with proper enable/disable functionality
* **Internationalization**: Added global translations for fallback pattern values to various language files
* **Terminology Update**: Renamed "analytics" to "insights" throughout the codebase for better clarity

### Bug Fixes
* Fixed options saving functionality, unscheduling of automated emails, and corrected footer content for free and premium tiers

### Key Milestones

- **Version 2.4.1**: Automated email reports, enhanced fallback pattern matching, unsaved changes modal
- **Version 2.4.0**: Insights Package overhaul with Insights Dashboard, Conversation Digest Email, and Proof of Value Reports Email, Ukrainian language support
- **Version 2.3.9**: Google API support, Conversation Digest email feature, improved conversation history display
- **Version 2.3.8**: Google Gemini API integration
- **Version 2.3.6**: Comprehensive Insights Dashboard with conversation statistics, sentiment analysis, engagement metrics
- **Version 2.3.4**: Conversation locking mechanism, improved input processing, dashboard widget fixes
- **Version 2.3.3**: Updated JAN.AI local server support (v0.6.8)
- **Version 2.3.1**: Mistral API websearch support, JAN.AI API key requirement
- **Version 2.3.0**: Mistral API integration
- **Version 2.2.9**: Message count display feature
- **Version 2.2.7**: Conversation transcript feature, dashboard widget, custom post types support
- **Version 2.2.6**: Azure OpenAI and Local Server (JAN.AI) support
- **Version 2.2.5**: Enhanced context for Assistants with site content
- **Version 2.2.4**: Improved Knowledge Navigator, glyph rendering support
- **Version 2.2.3**: DeepSeek Reasoner model (DeepSeek-R1) support
- **Version 2.2.2**: DeepSeek API integration, multiple language translations, customizable icons
- **Version 2.2.1**: Anthropic API integration, Sentential Context Model, Knowledge Navigator updates
- **Version 2.1.8**: NVIDIA NIM API integration, improved assistant management, conversation continuation
- **Version 2.1.6**: Message limit periods (Hourly, Daily, Weekly, Lifetime)
- **Version 2.1.5**: Speech recognition integration, Knowledge Navigator algorithm improvements
- **Version 2.1.3**: Remote server access with whitelisting mechanism, math handling improvements
- **Version 2.1.0**: JavaScript version control, conversation log CSV export improvements
- **Version 2.0.9**: Conversation continuity improvements, custom CSS support
- **Version 2.0.7**: Dynamic model support, error log management, conversation continuation
- **Version 2.0.6**: Dynamic shortcodes with Assistant ID selection
- **Version 2.0.5**: Enhanced Assistant Management interface, custom buttons expanded to 4
- **Version 2.0.4**: Unique ID system for visitors and logged-in users
- **Version 2.0.3**: Transcript download option, file download support, custom error handling
- **Version 2.0.2**: Support documentation overhaul, export function improvements
- **Version 2.0.1**: GPT-4o model support, Max Prompt/Completion Tokens, Temperature, Top P settings
- **Version 2.0.0**: Knowledge Navigator settings reorganization, Read Aloud option

## Summary

The Kognetiks Chatbot provides a comprehensive, flexible solution for integrating AI-powered conversational experiences into WordPress websites. With support for multiple AI platforms, advanced features like Knowledge Navigator and Insights, and extensive customization options, it offers both technical sophistication and user-friendly implementation for businesses, educators, and content creators seeking to enhance their website's interactive capabilities.

The plugin's modular architecture allows for easy maintenance and future enhancements, while its comprehensive documentation and support resources ensure successful deployment and ongoing management.

---

- **[Back to the Overview](/overview.md)**
