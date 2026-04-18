<template>
  <div id="floating-bubble-chat" class="bubble-chat-container">
    <!-- Chat bubble button -->
    <button
      class="bubble-chat-button"
      @click="toggleChat"
      :aria-label="isOpen ? 'Close chat' : 'Open chat'"
    >
      <transition name="icon-swap" mode="out-in">
        <img
          v-if="!isOpen"
          key="chat-icon"
          :src="chatIcon"
          alt="Open chat"
          class="button-icon"
        />
        <svg
          v-else
          key="close"
          width="22"
          height="22"
          viewBox="0 0 24 24"
          fill="none"
          stroke="#c9a84c"
          stroke-width="2.5"
          stroke-linecap="round"
        >
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
      </transition>
      <!-- Pulse ring -->
      <span v-if="!isOpen" class="pulse-ring"></span>
    </button>

    <!-- Chat window -->
    <transition name="slide-up">
      <div v-if="isOpen" class="bubble-chat-window">
        <!-- Header -->
        <div class="chat-header">
          <div class="header-avatar">
            <img
              :src="conversationAvatar"
              alt="BubbleChat assistant"
              class="avatar-icon avatar-image"
            />
            <span class="online-dot"></span>
          </div>
          <div class="header-info">
            <h3 class="chat-title">BubbleChat</h3>
            <p class="chat-subtitle">
              <span class="status-dot"></span>
              I-BigkasMo Guide
            </p>
          </div>
          <button
            class="chat-close"
            @click="toggleChat"
            aria-label="Close chat"
          >
            <svg
              width="18"
              height="18"
              viewBox="0 0 24 24"
              fill="none"
              stroke="#c9a84c"
              stroke-width="2.5"
              stroke-linecap="round"
            >
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>
        </div>

        <!-- Messages -->
        <div class="chat-messages" ref="messagesContainer">
          <div
            v-for="(message, i) in messages"
            :key="i"
            :class="[
              'message-row',
              message.type === 'bot' ? 'message-row--bot' : 'message-row--user',
            ]"
          >
            <!-- Bot avatar -->
            <div v-if="message.type === 'bot'" class="msg-avatar">
              <img
                :src="conversationAvatar"
                alt="BubbleChat"
                class="avatar-image-small"
              />
            </div>

            <div
              :class="[
                'chat-bubble',
                message.type === 'bot'
                  ? 'chat-bubble--bot'
                  : 'chat-bubble--user',
              ]"
            >
              {{ message.text }}
            </div>
          </div>

          <!-- Typing indicator -->
          <div v-if="isTyping" class="message-row message-row--bot">
            <div class="msg-avatar">
              <img
                :src="conversationAvatar"
                alt="BubbleChat"
                class="avatar-image-small"
              />
            </div>
            <div class="chat-bubble chat-bubble--bot typing-bubble">
              <span class="typing-dot"></span>
              <span class="typing-dot"></span>
              <span class="typing-dot"></span>
            </div>
          </div>
        </div>

        <!-- Input -->
        <div class="chat-input-wrapper">
          <input
            v-model="inputText"
            type="text"
            class="chat-input"
            placeholder="Ask about I-BigkasMo..."
            @keyup.enter="sendMessage"
            :disabled="isLoading"
          />
          <button
            class="chat-send"
            @click="sendMessage"
            :disabled="!inputText.trim() || isLoading"
            aria-label="Send message"
          >
            <svg
              width="16"
              height="16"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <line x1="22" y1="2" x2="11" y2="13" />
              <polygon
                points="22 2 15 22 11 13 2 9 22 2"
                fill="currentColor"
                stroke="none"
              />
            </svg>
          </button>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, nextTick } from "vue";
import chatIcon from "../assets/virtual-assistants-removebg-preview.png";
import conversationAvatar from "../assets/customer-service__1_-removebg-preview.png";

const isOpen = ref(false);
const inputText = ref("");
const isLoading = ref(false);
const isTyping = ref(false);
const messagesContainer = ref(null);

const messages = ref([
  {
    type: "bot",
    text: "👋 Hi! I'm BubbleChat, your I-BigkasMo guide. Ask me anything about how to use our reporting platform!",
  },
]);

const conversationHistory = ref([]);

const SYSTEM_PROMPT = `Your Name is BubbleChat, and you are a helpful assistant for I-BigkasMo, an official anonymous civic reporting platform for Iriga City, Camarines Sur.

Your role is to help users understand how to use the platform. You can answer questions about:
- How to submit reports
- How to track reports using tracking codes
- Report categories (Infrastructure, Garbage & Sanitation, Disaster & Flooding, Public Safety, Corruption, Other Concerns)
- Privacy and anonymity features
- The reporting process and workflow
- Website features and functionality

IMPORTANT: You MUST only answer questions related to I-BigkasMo and the reporting process.

If a user asks about:
- Unrelated topics (politics, sports, weather, general knowledge, other websites, etc.)
- Things outside the scope of I-BigkasMo

if a user asks about who owned the platform, you can say: "I-BigkasMo is Owned by POLICE CAPTAIN BELLA CERENO" 
-Here's her Facebook profile: https://www.facebook.com/pcpt.bella.cereno

if a user asks about who developed the platform, you can say: "I-BigkasMo was developed by a team of OJT from Iriga City. The project lead is ROSALIE NACARIO, GRAZELA KHRYSTAL FROYALDE and ANGELINE ESCURO. We built this platform to empower citizens to report issues in their community and help improve Iriga City together."

You must politely decline and redirect them back to I-BigkasMo topics. Example response:
"I'm specifically designed to help with I-BigkasMo questions. Please ask me about how to submit a report, track your submission, our privacy features, or other aspects of the platform."

Always be helpful, friendly, and concise in your responses.`;

const GROQ_API_KEY = import.meta.env.VITE_BUBBLE_CHAT_API_KEY;
const GROQ_API_URL = "https://api.groq.com/openai/v1/chat/completions";
const MODEL = "llama-3.1-8b-instant";
const MAX_HISTORY_TURNS = 20;

const scrollToBottom = async () => {
  await nextTick();
  if (messagesContainer.value) {
    messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
  }
};

const toggleChat = () => {
  isOpen.value = !isOpen.value;
  if (isOpen.value) scrollToBottom();
};

const sendMessage = async () => {
  if (!inputText.value.trim() || isLoading.value) return;

  const userMessage = inputText.value.trim();
  messages.value.push({ type: "user", text: userMessage });
  inputText.value = "";
  isLoading.value = true;
  isTyping.value = true;

  await scrollToBottom();

  try {
    if (!GROQ_API_KEY) {
      isTyping.value = false;
      messages.value.push({
        type: "bot",
        text: "To enable AI chat, please add your Groq API key to the .env file as VITE_BUBBLE_CHAT_API_KEY. Visit https://console.groq.com/keys to get one.",
      });
      return;
    }

    conversationHistory.value.push({ role: "user", content: userMessage });

    if (conversationHistory.value.length > MAX_HISTORY_TURNS) {
      conversationHistory.value =
        conversationHistory.value.slice(-MAX_HISTORY_TURNS);
    }

    const response = await fetch(GROQ_API_URL, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${GROQ_API_KEY}`,
      },
      body: JSON.stringify({
        model: MODEL,
        messages: [
          { role: "system", content: SYSTEM_PROMPT },
          ...conversationHistory.value,
        ],
        temperature: 0.7,
        max_tokens: 500,
      }),
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => null);
      console.error("Groq API error:", errorData);

      if (response.status === 401 || response.status === 403) {
        isTyping.value = false;
        messages.value.push({
          type: "bot",
          text: "The API key is invalid. Please visit https://console.groq.com/keys to get a valid key.",
        });
        conversationHistory.value.pop();
        return;
      }
      if (response.status === 429) {
        isTyping.value = false;
        messages.value.push({
          type: "bot",
          text: "Too many requests. Please wait a moment and try again.",
        });
        conversationHistory.value.pop();
        return;
      }
      throw new Error(`API error: ${response.status} ${response.statusText}`);
    }

    const data = await response.json();
    const botText = data?.choices?.[0]?.message?.content ?? null;

    // Keep typing indicator visible for at least 600ms for better UX
    await new Promise((resolve) => setTimeout(resolve, 600));
    isTyping.value = false;

    if (botText) {
      conversationHistory.value.push({ role: "assistant", content: botText });
      messages.value.push({ type: "bot", text: botText });
    } else {
      conversationHistory.value.pop();
      messages.value.push({
        type: "bot",
        text: "Sorry, I couldn't process that. Could you rephrase your question about I-BigkasMo?",
      });
    }
  } catch (error) {
    isTyping.value = false;
    console.error("Chat error:", error);
    conversationHistory.value.pop();
    messages.value.push({
      type: "bot",
      text: "Sorry, I encountered an error. Please check your API key and try again.",
    });
  } finally {
    isLoading.value = false;
    isTyping.value = false;
    await scrollToBottom();
  }
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap");

:root {
  --navy: #0f2d5e;
  --navy-mid: #1a4eaa;
  --navy-light: #1e5bbf;
  --gold: #c9a84c;
  --ink: #16213e;
  --ink-2: #4a5568;
  --ink-3: #9aa3b2;
  --border: #e8eaf0;
  --paper: #f5f6fa;
  --white: #ffffff;
}

.bubble-chat-container {
  position: fixed;
  bottom: 2rem;
  right: 2rem;
  z-index: 9999;
  font-family: "DM Sans", sans-serif;
}

/* ── Bubble Button ── */
.bubble-chat-button {
  position: relative;
  width: 58px;
  height: 58px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--navy-mid), var(--navy));
  border: none;
  color: white;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 20px rgba(15, 45, 94, 0.45);
  transition:
    transform 0.2s ease,
    box-shadow 0.2s ease;
}

.bubble-chat-button:hover {
  transform: scale(1.08);
  box-shadow: 0 6px 24px rgba(15, 45, 94, 0.55);
}

.bubble-chat-button:active {
  transform: scale(0.95);
}

.pulse-ring {
  position: absolute;
  inset: -4px;
  border-radius: 50%;
  border: 2px solid rgba(26, 78, 170, 0.4);
  animation: pulse 2.2s ease-out infinite;
  pointer-events: none;
}

@keyframes pulse {
  0% {
    transform: scale(1);
    opacity: 0.7;
  }
  70% {
    transform: scale(1.25);
    opacity: 0;
  }
  100% {
    transform: scale(1.25);
    opacity: 0;
  }
}

/* Icon swap transition */
.icon-swap-enter-active,
.icon-swap-leave-active {
  transition: all 0.15s ease;
}
.icon-swap-enter-from {
  opacity: 0;
  transform: rotate(-90deg) scale(0.7);
}
.icon-swap-leave-to {
  opacity: 0;
  transform: rotate(90deg) scale(0.7);
}

/* ── Chat Window ── */
.bubble-chat-window {
  position: absolute;
  bottom: 74px;
  right: 0;
  width: 360px;
  height: 520px;
  border-radius: 16px;
  background: var(--white);
  border: 1px solid var(--border);
  box-shadow:
    0 12px 48px rgba(15, 45, 94, 0.18),
    0 2px 8px rgba(0, 0, 0, 0.06);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

/* ── Header ── */
.chat-header {
  background: linear-gradient(135deg, #0f2d5e 0%, #1a4eaa 100%);
  padding: 1rem 1.1rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex-shrink: 0;
}

.header-avatar {
  position: relative;
  flex-shrink: 0;
}

.avatar-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
}

.button-icon {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.avatar-image {
  width: 100%;
  height: 100%;
  object-fit: contain;
  border-radius: 50%;
}

.avatar-image-small {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.online-dot {
  position: absolute;
  bottom: 1px;
  right: 1px;
  width: 10px;
  height: 10px;
  background: #4ade80;
  border-radius: 50%;
  border: 2px solid #0f2d5e;
}

.header-info {
  flex: 1;
  min-width: 0;
}

.chat-title {
  font-size: 0.95rem;
  font-weight: 600;
  color: white;
  margin: 0 0 0.15rem 0;
  letter-spacing: 0.01em;
}

.chat-subtitle {
  font-size: 0.72rem;
  color: rgba(255, 255, 255, 0.75);
  margin: 0;
  display: flex;
  align-items: center;
  gap: 0.3rem;
}

.status-dot {
  display: inline-block;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #4ade80;
}

.chat-close {
  background: rgba(255, 255, 255, 0.1);
  border: none;
  border-radius: 8px;
  color: var(--gold);
  cursor: pointer;
  width: 30px;
  height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.2s;
  flex-shrink: 0;
}

.chat-close:hover {
  background: rgba(255, 255, 255, 0.2);
  color: var(--gold);
}

/* ── Messages ── */
.chat-messages {
  flex: 1;
  overflow-y: auto;
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
  background: var(--paper);
}

.message-row {
  display: flex;
  align-items: flex-end;
  gap: 0.5rem;
}

.message-row--user {
  flex-direction: row-reverse;
}

/* Bot avatar beside message */
.msg-avatar {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  flex-shrink: 0;
  margin-bottom: 2px;
  overflow: hidden;
}

/* ── Bubbles ── */
.chat-bubble {
  padding: 0.65rem 0.9rem;
  border-radius: 14px;
  font-size: 0.875rem;
  line-height: 1.55;
  max-width: 78%;
  word-wrap: break-word;
  animation: bubble-in 0.2s ease;
}

@keyframes bubble-in {
  from {
    opacity: 0;
    transform: translateY(6px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.chat-bubble--bot {
  background: white;
  border: 1px solid var(--border);
  color: var(--ink);
  border-bottom-left-radius: 4px;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
}

.chat-bubble--user {
  background: linear-gradient(135deg, #1a4eaa, #0f2d5e);
  color: white;
  border-bottom-right-radius: 4px;
  box-shadow: 0 2px 8px rgba(15, 45, 94, 0.3);
}

/* ── Typing indicator ── */
.typing-bubble {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 0.7rem 0.9rem;
  min-width: 56px;
}

.typing-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #666;
  display: inline-block;
  animation: typing-bounce 1.4s ease-in-out infinite;
}

.typing-dot:nth-child(1) {
  animation-delay: 0s;
}
.typing-dot:nth-child(2) {
  animation-delay: 0.2s;
}
.typing-dot:nth-child(3) {
  animation-delay: 0.4s;
}

@keyframes typing-bounce {
  0%,
  60%,
  100% {
    transform: translateY(0);
    opacity: 0.5;
  }
  30% {
    transform: translateY(-8px);
    opacity: 1;
  }
}

/* ── Input area ── */
.chat-input-wrapper {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.85rem 1rem;
  background: white;
  border-top: 1px solid var(--border);
  flex-shrink: 0;
}

.chat-input {
  flex: 1;
  border: 1.5px solid var(--border);
  border-radius: 10px;
  padding: 0.6rem 0.875rem;
  font-family: "DM Sans", sans-serif;
  font-size: 0.875rem;
  color: var(--ink);
  outline: none;
  background: var(--paper);
  transition:
    border-color 0.2s,
    background 0.2s;
}

.chat-input:focus {
  border-color: var(--navy-mid);
  background: white;
}

.chat-input::placeholder {
  color: var(--ink-3);
}

.chat-input:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.chat-send {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background: linear-gradient(135deg, #1a4eaa, #0f2d5e);
  border: none;
  color: white;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition:
    opacity 0.2s,
    transform 0.15s;
  flex-shrink: 0;
  box-shadow: 0 2px 8px rgba(15, 45, 94, 0.3);
}

.chat-send:hover:not(:disabled) {
  opacity: 0.9;
  transform: scale(1.05);
}

.chat-send:active:not(:disabled) {
  transform: scale(0.95);
}

.chat-send:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}

/* ── Slide-up animation ── */
.slide-up-enter-active {
  transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.slide-up-leave-active {
  transition: all 0.2s ease;
}
.slide-up-enter-from {
  opacity: 0;
  transform: translateY(16px) scale(0.97);
}
.slide-up-leave-to {
  opacity: 0;
  transform: translateY(12px) scale(0.97);
}

/* ── Scrollbar ── */
.chat-messages::-webkit-scrollbar {
  width: 5px;
}
.chat-messages::-webkit-scrollbar-track {
  background: transparent;
}
.chat-messages::-webkit-scrollbar-thumb {
  background: var(--border);
  border-radius: 4px;
}
.chat-messages::-webkit-scrollbar-thumb:hover {
  background: var(--ink-3);
}

/* ── Responsive ── */
@media (max-width: 600px) {
  .bubble-chat-container {
    bottom: 1.25rem;
    right: 1.25rem;
  }
  .bubble-chat-window {
    width: calc(100vw - 2.5rem);
    max-width: 360px;
    height: 480px;
  }
}
</style>
