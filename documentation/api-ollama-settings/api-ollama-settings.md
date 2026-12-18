# API/Ollama Settings

Ollama lets you run AI models on your own computer or on a server you control. Kognetiks Chatbot can send chat messages to an Ollama server and show the replies on your site.

Ollama is a separate platform from JAN.AI (the API/Local settings). You can use either one, but not both at the same time.

## Before you start

1. Install Ollama from [ollama.com](https://ollama.com).
2. Download at least one model. For example, run `ollama pull llama3.1:8b` in a terminal.
3. Confirm Ollama is running. Its default address is `http://127.0.0.1:11434`.

Ollama's terms and privacy policy apply to its software and any hosted services you use: [Terms of Service](https://ollama.com/terms) and [Privacy Policy](https://ollama.com/privacy). Models that run locally keep your prompts on your server. Some Ollama models run in Ollama's cloud, which sends prompts off your server and requires signing in to Ollama or an Ollama API key. A remote Ollama host is run by its operator, who handles the data it receives.

## Set up the plugin

1. In **Settings > Kognetiks Chatbot**, open the **General** tab and set **AI Platform** to **Ollama**. Save.
2. Open the **API/Ollama** tab.
3. Check the **Base URL**. The default, `http://127.0.0.1:11434`, is correct for Ollama on the same computer as WordPress.
4. Leave **API Key** blank for a local install.
5. Click **Save Settings**. The **Model** list loads from your Ollama server.
6. Choose a model and click **Save Settings** again.

## Settings

### API Settings

- **API Key (optional)**: leave blank for a local install. Enter a key only if a remote host or proxy in front of Ollama requires one, or if you use Ollama cloud models through an Ollama API key. The key is stored encrypted and is never shown in full.

### Chat Settings

- **Model**: the model Ollama uses for chat replies. The list comes from your Ollama server. To add models, run `ollama pull <model>` on that server, then click **Save Settings**.
- **Max Tokens**: the longest reply, in tokens.
- **Conversation Context**: instructions that tell the model how to respond.
- **Temperature**: higher values give more varied replies. Lower values give more predictable replies.
- **Top P**: limits replies to the most likely words. Usually left at the default.
- **Context Window**: how much text Ollama can consider at once, including the conversation history. Larger values use more memory and time.

### Advanced API Settings

- **Base URL**: the address of your Ollama server.
  - Local: `http://127.0.0.1:11434` (or `http://localhost:11434`).
  - Remote server: use an `https` address, such as `https://ollama.example.com`. Ollama does not provide HTTPS by itself, so put it behind a reverse proxy (for example, Caddy or nginx) that handles HTTPS. Plain `http` is allowed only for localhost.
- **Ollama Timeout**: how many seconds to wait for a reply. Loading a large model the first time can take several minutes, so raise this value for large models.
- **Reasoning**: some models reason before they answer.
  - **No - hide reasoning** (default): only the final answer is shown.
  - **Yes - show reasoning above the reply**: the reasoning appears in a block above each answer. Reasoning uses more time and tokens.

## Shortcodes

Use the default model:

```
[chatbot]
```

Use a specific installed model:

```
[chatbot model="llama3.1:8b"]
```

## Troubleshooting

- **Connection Error: Could not load models**: Ollama is not running, the Base URL is wrong, or a firewall is blocking the connection. Check the address in a browser or with `curl http://127.0.0.1:11434/api/tags`.
- **The model "..." is not installed**: run `ollama pull <model>` on the Ollama server, or choose an installed model in the Model list.
- **The first reply takes a long time**: Ollama is loading the model into memory. Later replies are faster. Increase **Ollama Timeout** if replies stop before they finish.
- **Replies are cut off**: increase **Max Tokens** or **Context Window**.
- **Remote server is rejected**: the Base URL must start with `https://` for any address other than localhost.
