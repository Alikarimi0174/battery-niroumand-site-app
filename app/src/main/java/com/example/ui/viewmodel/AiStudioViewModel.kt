package com.example.ui.viewmodel

import android.util.Log
import androidx.lifecycle.ViewModel
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.viewModelScope
import androidx.lifecycle.viewmodel.initializer
import androidx.lifecycle.viewmodel.viewModelFactory
import com.example.data.repository.BatteryAiRepository
import com.google.firebase.ai.type.Content
import com.google.firebase.ai.type.content
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.TimeoutCancellationException
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

data class ChatMessageItem(
    val id: String,
    val isUser: Boolean,
    val text: String
)

sealed interface AiStreamState {
    data object Idle : AiStreamState
    data object Loading : AiStreamState
    data class Streaming(val text: String) : AiStreamState
    data class Success(val text: String) : AiStreamState
    data class Error(val message: String) : AiStreamState
}

class AiStudioViewModel(
    private val aiRepository: BatteryAiRepository
) : ViewModel() {

    private val _chatMessages = MutableStateFlow(
        listOf(
            ChatMessageItem(
                id = "welcome",
                isUser = false,
                text = "سلام! من «مشاور سریع» شرکت باتری نیرومند هستم. نام خودروی خود را بفرمایید تا مناسب‌ترین باتری سری L3 (۵۰، ۵۵، ۶۰، ۶۶، ۷۰ یا ۷۴ آمپر) را به شما پیشنهاد دهم."
            )
        )
    )
    val chatMessages: StateFlow<List<ChatMessageItem>> = _chatMessages.asStateFlow()
    private val chatHistory = mutableListOf<Content>()

    private val _chatStreamState = MutableStateFlow<AiStreamState>(AiStreamState.Idle)
    val chatStreamState: StateFlow<AiStreamState> = _chatStreamState.asStateFlow()

    fun askQuickCarRecommendation(carName: String) {
        sendChatMessage("برای خودروی «$carName» کدام یک از باتری‌های سری L3 شرکت باتری نیرومند (۵۰، ۵۵، ۶۰، ۶۶، ۷۰ یا ۷۴ آمپر) مناسب‌تر است؟")
    }

    fun sendChatMessage(message: String) {
        val clean = message.trim()
        if (clean.isEmpty()) return

        val userMsg = ChatMessageItem(id = "u_${System.currentTimeMillis()}", isUser = true, text = clean)
        _chatMessages.value = _chatMessages.value + userMsg
        _chatStreamState.value = AiStreamState.Loading

        viewModelScope.launch {
            try {
                var finalReply = ""
                aiRepository.streamChatReply(chatHistory.toList(), clean).collect { partial ->
                    finalReply = partial
                    _chatStreamState.value = AiStreamState.Streaming(partial)
                }
                if (finalReply.isNotBlank()) {
                    chatHistory.add(content("user") { text(clean) })
                    chatHistory.add(content("model") { text(finalReply) })
                    _chatMessages.value = _chatMessages.value + ChatMessageItem(
                        id = "m_${System.currentTimeMillis()}",
                        isUser = false,
                        text = finalReply
                    )
                    _chatStreamState.value = AiStreamState.Idle
                } else {
                    _chatStreamState.value = AiStreamState.Error("پاسخی دریافت نشد.")
                }
            } catch (e: TimeoutCancellationException) {
                Log.e(TAG, "Chat timed out", e)
                _chatStreamState.value = AiStreamState.Error("زمان انتظار پاسخ به پایان رسید. لطفاً دوباره تلاش کنید.")
            } catch (e: CancellationException) {
                throw e
            } catch (e: Exception) {
                Log.e(TAG, "Chat failed", e)
                _chatStreamState.value = AiStreamState.Error(e.localizedMessage ?: "خطا در ارتباط با مشاور سریع.")
            }
        }
    }

    companion object {
        private const val TAG = "QuickAdvisorVM"

        fun provideFactory(): ViewModelProvider.Factory = viewModelFactory {
            initializer {
                AiStudioViewModel(BatteryAiRepository())
            }
        }
    }
}
