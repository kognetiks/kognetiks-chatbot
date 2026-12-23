# **Kognetiks Chatbot** Plugin Documentation

**Kognetiks Chatbot** is a plugin that allows you to effortlessly integrate conversational chat from OpenAI, Azure, Mistral, NVIDIA, Anthropic, DeepSeek, or local models using open-source servers into your website, providing a powerful, AI-driven chatbot for enhanced user experience and personalized support.

Conversational AI platforms - like those from OpenAI, Azure, Mistral, NVIDIA, Anthropic, DeepSeek, local AI servers, and others - use natural language processing and machine learning algorithms to interact with users in a human-like manner. They are designed to answer questions, provide suggestions, and engage in conversations with users. This is important because it can provide assistance and support to people who need it, especially in situations where human support is not available or is limited. It can also be used to automate customer service, reduce response times, and improve customer satisfaction. Moreover, these platforms can be used in various fields such as healthcare, education, finance, and many more.

The **Kognetiks Chatbot** is powered by OpenAI, Azure, Mistral, NVIDIA, Anthropic, DeepSeek, or other AI platforms, via their APIs and Models to bring artificial intelligence to life within your WordPress website.

## External Services

The **Kognetiks Chatbot** plugin relies on external AI services to provide chatbot functionality. It sends user queries and related data to a third-party AI provider for processing and response generation. By using this plugin, you agree to abide by each service's terms of service and privacy policy:

- **OpenAI**: [Terms of Use](https://platform.openai.com/terms) | [Privacy Policy](https://openai.com/policies/privacy-policy/)
- **NVIDIA**: [Terms of Use](https://www.nvidia.com/en-us/about-nvidia/nv-accounts/) | [Privacy Policy](https://www.nvidia.com/en-us/about-nvidia/privacy-policy/)
- **Anthropic**: [Terms of Service](https://www.anthropic.com/legal/consumer-terms) | [Privacy Policy](https://docs.anthropic.com/en/docs/legal-center/privacy)
- **DeepSeek**: [Terms of Use](https://chat.deepseek.com/downloads/DeepSeek%20User%20Agreement.html) | [Privacy Policy](https://chat.deepseek.com/downloads/DeepSeek%20Privacy%20Policy.html)
- **Mistral**: [Terms of Service](https://mistral.ai/terms#terms-of-service) | [Privacy Policy](https://mistral.ai/terms#privacy-policy)
- **Google**: [Terms of Use](https://ai.google.dev/gemini-api/terms) | [Privacy Policy](https://policies.google.com/privacy)
- **JAN.AI**: [About](https://jan.ai/about) | [Privacy Policy](https://jan.ai/docs/privacy-policy)
- **Ollama**: [Terms of Service](https://ollama.com/terms) | [Privacy Policy](https://ollama.com/privacy)
- JAN.AI runs models on the server you set up. If you add a cloud provider inside JAN.AI, such as OpenAI or Anthropic, requests for those models are sent to that provider, and its terms and privacy policy apply. Local JAN.AI models do not need an API key. A provider key you add inside JAN.AI is stored and used by JAN.AI.
- Ollama runs on a server you choose, and you set its address in the Ollama settings. Models that run locally do not need an API key. Some Ollama models run in Ollama's cloud instead. For those, the Ollama server signs in to Ollama's cloud or uses an Ollama API key, so your prompts leave your server and Ollama's terms and privacy policy apply to them. A remote Ollama host may also require an API key.

**IMPORTANT**:

- This plugin requires an API key from OpenAI, NVIDIA, Anthropic, DeepSeek, Google, Mistral to function. Without an API key, the chatbot cannot process user queries.

- Obtain API keys here:

   - [OpenAI API Keys](https://platform.openai.com/account/api-keys)
   - [Azure API Keys](https://azure.microsoft.com/en-us/pricing/purchase-options/azure-account?icid=ai-services)
   - [NVIDIA API Keys](https://developer.nvidia.com/nim)
   - [Anthropic API Keys](https://www.anthropic.com/)
   - [DeepSeek API Keys](https://platform.deepseek.com/sign_in)
   - [Google API Keys](https://aistudio.google.com/api-keys)
   - [Mistral API Keys](https://console.mistral.ai/api-keys)
   
- By entering your API key from the AI provider of your choice and activating the chatbot, you:

   - Consent to sending user queries and related data to the selected AI provider for processing and response generation.
   - Agree to abide by the provider's terms of service, pricing, and privacy policy.
   - Acknowledge that your data, including text submitted by users, may be transferred to and processed by the AI platform in accordance with its privacy policy.

**NOTE**: You are responsible for any fees associated with the use of the selected AI platform. Be sure to review each provider's pricing and usage policies before proceeding.

## Third-Party Libraries

**MathJax 3.2.0**

Kognetiks Chatbot includes locally hosted MathJax components for mathematical notation rendering in chatbot conversations.

- License: Apache License 2.0
- Project: https://www.mathjax.org/
- Source code: https://github.com/mathjax/MathJax-src
- Runtime components: https://github.com/mathjax/MathJax
- The distributed runtime components are included locally; the complete development source is publicly available from the MathJax project.

The bundled MathJax components are configured with additional security controls appropriate for rendering chatbot content.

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


* Information about past updates can be found [here](updates/updates.md).

---

## Quick Start

- [Overview](support/overview.md)

- [Getting Started](support/getting-started.md)

- [Official Sites](support/official-sites.md)

- [Frequently Asked Questions](support/faqs.md)

---

## 🧱 Core Setup  
*Make it work*

- [General](settings/settings.md)  
- [Messages](messages/messages.md)

---

## 🤖 AI Engines & Models  
*Choose how the chatbot thinks*

- [API / ChatGPT Settings](api-chatgpt-settings/api-chatgpt-model-settings.md)  
- [API / Azure OpenAI Settings](api-azure-openai-settings/api-azure-openai-model-settings.md)  
- [API / NVIDIA Settings](api-nvidia-settings/api-nvidia-model-settings.md)  
- [API / Anthropic Settings](api-anthropic-settings/api-anthropic-model-settings.md)  
- [API / DeepSeek Settings](api-deepseek-settings/api-deepseek-model-settings.md)  
- [API / Google Settings](api-google-settings/api-google-model-settings.md)  
- [API / Mistral Settings](api-mistral-settings/api-mistral-model-settings.md)  
- [API / Local Server Settings](api-local-settings/api-local-model-settings.md)

---

## 🧠 Assistants & Knowledge  
*What the chatbot knows*

- [Assistants Local Mode](assistants-local-mode/assistants-local-mode.md)
- [Assistants](assistants/manage-assistants.md)
- [Assistant/Agent Settings](assistants/assistants.md)
- [OpenAI's Responses API](api-openai-responses-api/prompt-agent-build-and-deploy-guide.md)
- [Knowledge Navigator](knowledge-navigator/knowledge-navigator.md)  
- [Knowledge Navigator Analysis](knowledge-navigator/knowledge-navigator-analysis.md)

---

## 🎨 Experience & Interface  
*How it looks and behaves for visitors*

- [Avatars](avatars/avatars.md)  
- [Appearance](appearance/appearance.md)  
- [Custom Icons](appearance/custom-icons.md)  
- [Buttons](buttons/buttons.md)

---

## 👀 Visibility & Oversight  
*What’s happening and when it matters*

- [Dashboard Widget](dashboard/dashboard.md)  
- [Reporting](reporting/reporting.md)  
- [Reporting Settings](reporting/reporting-settings.md)  
- [Conversation Digest (Settings)](reporting/conversation-digest.md)  
- [Insights](analytics-package/analytics-package.md)  
- [Proof of Value Reports Email](analytics-package/proof-of-value-reports-email.md)  
- [Conversation Digest Email](analytics-package/conversation-digest-email.md)  

---

## 🔒 Privacy  
*Who can see a conversation, and which settings change that*

- [Privacy](privacy/privacy.md)

---

## 🛠️ Utilities & Management  
*Advanced and supporting tools*

- [Tools](tools/tools.md)
- [Remote Widget Settings](assistants/remote-widget-settings.md)

---

## 🔐 Premium Capabilities

Kognetiks Premium is designed to help you **stay aware**, **act with confidence**, and **demonstrate real value** from your chatbot — without constant monitoring.

- **🧠 Insights & Reporting**  
  Understand how conversations are performing over time, identify patterns, and spot when attention is needed.  
  → [Insights & Reporting Overview](analytics-package/analytics-package.md)

- **📧 Conversation Digest Email**  
  Stay informed automatically with scheduled summaries of new chatbot conversations delivered to your inbox.  
  → [Conversation Digest Email](analytics-package/conversation-digest-email.md)

- **💎 Proof of Value Reports Email**  
  Turn chatbot activity into clear, executive-ready summaries that demonstrate impact, performance, and ROI.  
  → [Proof of Value Reports Email](analytics-package/proof-of-value-reports-email.md)

- **❓ Unanswered Questions Detection**  
  Technical details on how unanswered questions are detected and why results may vary.  
  → [Unanswered Questions Detection Analysis](analytics-package/unanswered-questions-dectection-analysis.md)

---

## 🧩 Premium Subscription & Support

- **🎧 Premium Support**  
  Priority assistance, guidance, and troubleshooting for Premium users running production chatbots.  
  → [Premium Support](premium-support/premium-support.md)  
  → [Premium Activation](premium-support/premium-activation.md)

---

## Functional Details

- [Functional Details](specs/functional-details.md)

---

## Beta Support

The Transformer beta answers from your site's published content on your own server. Turn on beta features, save, then choose **Transformer** on the General tab. Try it on a staging site before a live site.

**Transformer Model Choice** has three models:

- `lexical-context-model` answers from individual words and how they appear together in your pages and posts.
- `sentential-context-model-lite` matches the visitor's question against sentences in your pages and posts by shared words.
- `sentential-context-model` compares the question with a saved map of which words appear near each other in your content, then returns the closest sentences.

Window size, sentence count, and similarity for these models are on the API/Transformer tab.

`markov-chain-flask` and `markov-chain-beaker` are planned for a later release. They are not in the Transformer Model Choice list yet.

- [Enabling Beta Features](beta-features/beta-features.md)

- [API/Transformer Settings](api-transformer-settings/api-transformer-model-settings.md) **BETA FEATURE**  
- [API/Transformer Model Build Status](api-transformer-settings/api-transformer-model-build-status.md) **BETA FEATURE**

--- 

## Support Documentation

- [How the Kognetiks Chatbot Works](support/how-it-works.md)

- [Chatbots and Assistants](support/chatbots-and-assistants.md)

- [Conversation Logging and History](support/conversation-logging-and-history.md)

- [API Key Safety and Security](support/api-key-safety-and-security.md)

- [Diagnostics - For Developers](support/diagnostics.md)

---

## Notice

While AI-powered applications strive for accuracy, they can sometimes make mistakes. We recommend that you and your users verify critical information to ensure its reliability.

## Disclaimer

WordPress, OpenAI, ChatGPT, NVIDIA, NIM, Anthropic, Claude, DeepSeek, Mistral, Google, Azure, JAN.AI and related trademarks are the property of their respective owners. Ollama and related trademarks are the property of Ollama Inc. Kognetiks is an independent entity and is not affiliated with, endorsed by, or sponsored by WordPress Foundation, OpenAI, NVIDIA, Anthropic, DeepSeek, Mistral, Google, JAN.AI, Ollama or other AI vendor or platform.

---

* **[Back to the Overview](/overview.md)**
