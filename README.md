# Kognetiks Chatbot

### Turn chatbot conversations into insight, not just answers.

Conversational AI is easy. Understanding its impact is not — until now.

The **Kognetiks Chatbot** helps WordPress site owners go beyond simply adding AI chat by turning real conversations into **clear, actionable insight**.

Instead of wondering whether your chatbot is helping, you’ll *see* what visitors are asking, *understand* why they’re asking it, and *prove* the value AI is delivering — automatically.

---

## Why Kognetiks Chatbot Exists

Adding AI chat is easy.

Understanding whether it’s *helping* is not.

Kognetiks is built for WordPress site owners who want visibility, accountability, and measurable value from conversational AI — not a black box.

---

## Conversation Digest

Automatically receive summarized insights from real chatbot conversations:
- Common questions and themes
- Emerging visitor intent
- Signals of confusion, friction, or opportunity
- High-level sentiment and engagement indicators

No dashboards to babysit.  
No transcripts to read.  
Just insight delivered to you.

---

## Proof-of-Value Reporting

AI is only useful if it creates value you can see.

Kognetiks generates proof-of-value summaries that help you:
- Understand usage and engagement trends
- Identify where AI is reducing repetitive work
- See where responses are strong — and where to improve
- Make informed decisions about prompts, content, and assistants

---

## How It Works

1. Visitors interact with your chatbot
2. Conversations are logged securely
3. Key signals are extracted and summarized
4. Insight and value reports are delivered automatically
5. You stay informed and in control

---

## Who This Is For

Kognetiks Chatbot is for you if:

- You want **visibility** into what visitors are actually asking
- You care about **understanding intent**, not just answering questions
- You want AI that supports **human decision-making**
- You value transparency, control, and measurable outcomes
- You want insight delivered automatically, not buried in dashboards

---

## Who This Is Not For

Kognetiks Chatbot may not be a fit if:

- You only want a novelty chatbot with no interest in insight
- You prefer opaque, autonomous AI systems
- You don’t want visibility into how AI is being used
- You expect AI to replace judgment rather than support it

---

## Capabilities That Support the Outcome

- Multiple AI engines: OpenAI, Azure OpenAI, NVIDIA, Anthropic, Mistral, DeepSeek, Google, or local JAN.AI or Ollama
- Knowledge Navigator for site-aware responses
- Custom assistants and prompts for specific purposes
- Conversation logging with export options
- Sentiment and engagement signals
- Optional speech recognition and voice replies
- Embedded or floating chat via shortcode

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

## Installation

1. **Upload the Plugin**
   Go to *Plugins → Add New → Upload Plugin*.

   Upload the `chatbot-chatgpt.zip` file and click **Install Now**.

2. **Activate**
   Click **Activate Plugin** when installation completes.

3. **Connect Your AI Engine**
   In *Settings → Kognetiks Chatbot*, choose your AI platform and enter an API key  
   (OpenAI, NVIDIA, Anthropic, DeepSeek, Google, Mistral, or Azure).
   
   You can also connect to a local JAN.AI or Ollama server. Local models need no API key. JAN.AI and Ollama can also forward requests to cloud providers, which then need their own keys and terms.

4. **Add to Your Site**
   Use `[chatbot]` or `[chatbot style=floating]` to add AI chat anywhere.

   For embedded chat, use `[chatbot style=embedded]`.

5. **Teach Your Chatbot**
   Use the **Knowledge Navigator** to scan your site and make responses context-aware.

## Frequently Asked Questions

**Does it require coding?**

No. Setup is point-and-click simple.

**Can I use it without OpenAI?**

Yes. You can use NVIDIA, Anthropic, Mistral, DeepSeek, Google, Azure, or even run your own local AI server like JAN.AI or Ollama.

**Can I customize the chatbot look?**

Absolutely. You can personalize greetings, avatars, colors, and layout to match your brand.

**Is it GDPR compliant?**

Yes. You control which AI engine processes data, and local AI options keep all data on your server.

## External Services

The **Kognetiks Chatbot** plugin relies on external AI services to provide chatbot functionality.

By using this plugin, you agree to abide by each service's terms of service and privacy policy.

| Provider | Terms | Privacy | API Key |
|--|--|-|-|
| **OpenAI** | [Terms of Use](https://platform.openai.com/terms) | [Privacy Policy](https://openai.com/policies/privacy-policy/) | [API Key](https://platform.openai.com/account/api-keys)
| **Azure OpenAI** | [Terms of Use](https://learn.microsoft.com/en-us/legal/cognitive-services/openai/data-privacy?tabs=azure-portal) | [Privacy Policy](https://www.microsoft.com/en-us/privacy/privacystatement) | [API Key](https://azure.microsoft.com/en-us/pricing/purchase-options/azure-account?icid=ai-services)
| **NVIDIA** | [Terms of Use](https://www.nvidia.com/en-us/about-nvidia/nv-accounts/) | [Privacy Policy](https://www.nvidia.com/en-us/about-nvidia/privacy-policy/) | [API Key](https://developer.nvidia.com/nim)
| **Anthropic** | [Terms of Service](https://www.anthropic.com/legal/consumer-terms) | [Privacy Policy](https://docs.anthropic.com/en/docs/legal-center/privacy) | [API Key](https://www.anthropic.com/)
| **DeepSeek** | [Terms of Use](https://chat.deepseek.com/downloads/DeepSeek%20User%20Agreement.html) | [Privacy Policy](https://chat.deepseek.com/downloads/DeepSeek%20Privacy%20Policy.html) | [API Key](https://platform.deepseek.com/sign_in)
| **Mistral** | [Terms of Service](https://mistral.ai/terms#terms-of-service) | [Privacy Policy](https://mistral.ai/terms#privacy-policy) | [API Key](https://console.mistral.ai/api-keys)
| **Google** | [Terms of Use](https://ai.google.dev/gemini-api/terms) | [Privacy Policy](https://policies.google.com/privacy) | [API Keys](https://aistudio.google.com/api-keys)
| **JAN.AI** | [About](https://jan.ai/about) | [Privacy Policy](https://jan.ai/docs/privacy-policy) | [API Keys](https://www.jan.ai/docs/desktop/api-server)
| **Ollama** | [Terms of Service](https://ollama.com/terms) | [Privacy Policy](https://ollama.com/privacy) | [Download](https://ollama.com) |

**Note:** You are responsible for any fees associated with the use of third-party APIs.

**Freemius** is used for optional account connection, licensing, checkout, the 7-day Premium trial, and premium updates. It is not an AI provider.

Free chatbot features work without a Freemius account. Freemius is contacted when you start a trial, activate a license, open checkout or the pricing/account screens, or opt in to diagnostics.

When that happens, Freemius may receive the site URL, WordPress version, PHP version, plugin version, and the administrator email used for the account. Visitor queries and chatbot messages are never sent to Freemius.

| Provider | Terms | Privacy |
|--|--|--|
| **Freemius** | [Terms of Service](https://freemius.com/terms/) | [Privacy Policy](https://freemius.com/privacy/) |

## Third-Party Libraries

**MathJax 3.2.0**

Kognetiks Chatbot includes locally hosted MathJax components for mathematical notation rendering in chatbot conversations.

- License: Apache License 2.0
- Project: https://www.mathjax.org/
- Source code: https://github.com/mathjax/MathJax-src
- Runtime components: https://github.com/mathjax/MathJax
- The distributed runtime components are included locally; the complete development source is publicly available from the MathJax project.

The bundled MathJax components are configured with additional security controls appropriate for rendering chatbot content.

## License

- **License:** GPLv3 or later

- **License URI:** [https://www.gnu.org/licenses/gpl-3.0.html](https://www.gnu.org/licenses/gpl-3.0.html)

## Support

Need help? Visit [https://kognetiks.com/plugin-support/](https://kognetiks.com/plugin-support/)

## Disclaimer

WordPress is a registered trademark of the WordPress Foundation. OpenAI, ChatGPT, and related trademarks are the property of OpenAI. NVIDIA, NIM, and related trademarks are the property of NVIDIA. Anthropic, Claude, and related trademarks are the property of Anthropic. DeepSeek and related trademarks are the property of DeepSeek. Mistral and related trademarks are the property of Mistral. Ollama and related trademarks are the property of Ollama Inc. Google Gemini and related trademarks are the property of Google. JAN.AI and related trademarks are the property of JAN.AI. Kognetiks is an independent entity and is not affiliated with, endorsed by, or sponsored by WordPress Foundation, OpenAI, NVIDIA, Anthropic, DeepSeek, Mistral, Google, JAN.AI, Ollama.

## Thank You

The **Kognetiks Chatbot** is designed around human oversight. AI assists. Humans decide.
