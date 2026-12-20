package com.example.ui.screens

import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.LazyRow
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.Send
import androidx.compose.material.icons.filled.Bolt
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Surface
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.testTag
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import com.example.model.BatteryProduct
import com.example.ui.components.BatteryAmperCalculatorCard
import com.example.ui.components.CategoryPillChip
import com.example.ui.components.FernlyCard
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText
import com.example.ui.viewmodel.AiStreamState
import com.example.ui.viewmodel.AiStudioViewModel

@Composable
fun AiStudioScreen(
    viewModel: AiStudioViewModel,
    onAddToCart: (BatteryProduct) -> Unit
) {
    val ext = LocalBatteryColors.current
    val messages by viewModel.chatMessages.collectAsStateWithLifecycle()
    val streamState by viewModel.chatStreamState.collectAsStateWithLifecycle()
    var input by remember { mutableStateOf("") }

    val quickCars = listOf(
        "پژو ۲۰۶ تیپ ۵",
        "پژو ۴۰۵ و سمند",
        "دنا پلاس توربو",
        "پارس TU5",
        "هایما و خودروهای سنگین"
    )

    Column(
        modifier = Modifier
            .fillMaxSize()
            .background(MaterialTheme.colorScheme.background)
            .padding(horizontal = 16.dp, vertical = 12.dp),
        verticalArrangement = Arrangement.spacedBy(12.dp)
    ) {
        // Header (Quick Advisor Only)
        Row(
            modifier = Modifier.fillMaxWidth(),
            horizontalArrangement = Arrangement.SpaceBetween,
            verticalAlignment = Alignment.CenterVertically
        ) {
            Column(modifier = Modifier.weight(1f)) {
                Text(
                    text = "مشاور سریع باتری نیرومند",
                    style = MaterialTheme.typography.headlineMedium,
                    fontWeight = FontWeight.Bold,
                    color = MaterialTheme.colorScheme.onBackground
                )
                Text(
                    text = "پیشنهاد سریع آمپراژ مناسب سری L3 (۵۰ تا ۷۴ آمپر)",
                    style = MaterialTheme.typography.labelSmall,
                    color = ext.mutedText
                )
            }
            Box(
                modifier = Modifier
                    .size(44.dp)
                    .clip(CircleShape)
                    .background(PhosphorGreen.copy(alpha = 0.16f)),
                contentAlignment = Alignment.Center
            ) {
                Icon(Icons.Filled.Bolt, contentDescription = "مشاور سریع", tint = ext.phosphorOnLight)
            }
        }

        LazyRow(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
            items(quickCars) { car ->
                CategoryPillChip(
                    label = car,
                    selected = false,
                    onClick = { viewModel.askQuickCarRecommendation(car) }
                )
            }
        }

        LazyColumn(
            modifier = Modifier.weight(1f),
            verticalArrangement = Arrangement.spacedBy(10.dp),
            contentPadding = PaddingValues(vertical = 4.dp)
        ) {
            item(key = "advisor_amper_calculator") {
                BatteryAmperCalculatorCard(
                    initiallyExpanded = true,
                    onAddRecommendedToCart = onAddToCart,
                    onAskAdvisor = { car, prod ->
                        viewModel.sendChatMessage(
                            "برای خودروی «${car.modelName}» (${car.brand}) محاسبه‌گر مدل «${prod.name}» با قطب ${car.polarity} را پیشنهاد داد. لطفاً تایید و نکات نصب را توضیح بده."
                        )
                    }
                )
            }
            items(messages, key = { it.id }) { msg ->
                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = if (msg.isUser) Arrangement.Start else Arrangement.End
                ) {
                    Surface(
                        shape = RoundedCornerShape(18.dp),
                        color = if (msg.isUser) {
                            if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary
                        } else {
                            MaterialTheme.colorScheme.surface
                        },
                        border = if (msg.isUser) null else BorderStroke(1.dp, ext.cardBorder),
                        modifier = Modifier.fillMaxWidth(0.88f)
                    ) {
                        Text(
                            text = msg.text,
                            style = MaterialTheme.typography.bodyMedium,
                            color = if (msg.isUser) {
                                if (ext.isDark) PhosphorGreenDarkText else Color.White
                            } else {
                                MaterialTheme.colorScheme.onSurface
                            },
                            modifier = Modifier.padding(14.dp)
                        )
                    }
                }
            }

            if (streamState is AiStreamState.Loading) {
                item {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.End
                    ) {
                        FernlyCard(contentPadding = PaddingValues(14.dp)) {
                            Row(
                                horizontalArrangement = Arrangement.spacedBy(10.dp),
                                verticalAlignment = Alignment.CenterVertically
                            ) {
                                CircularProgressIndicator(modifier = Modifier.size(18.dp), strokeWidth = 2.dp)
                                Text("در حال پاسخ‌گویی...", style = MaterialTheme.typography.bodyMedium)
                            }
                        }
                    }
                }
            } else if (streamState is AiStreamState.Streaming) {
                item {
                    val partial = (streamState as AiStreamState.Streaming).text
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.End
                    ) {
                        FernlyCard(
                            modifier = Modifier.fillMaxWidth(0.88f),
                            contentPadding = PaddingValues(14.dp)
                        ) {
                            Text(partial, style = MaterialTheme.typography.bodyMedium)
                        }
                    }
                }
            } else if (streamState is AiStreamState.Error) {
                item {
                    val err = (streamState as AiStreamState.Error).message
                    Surface(
                        shape = RoundedCornerShape(14.dp),
                        color = MaterialTheme.colorScheme.error.copy(alpha = 0.14f)
                    ) {
                        Text(
                            text = err,
                            style = MaterialTheme.typography.bodyMedium,
                            color = MaterialTheme.colorScheme.error,
                            modifier = Modifier.padding(12.dp)
                        )
                    }
                }
            }
        }

        Row(
            modifier = Modifier.fillMaxWidth(),
            horizontalArrangement = Arrangement.spacedBy(8.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            OutlinedTextField(
                value = input,
                onValueChange = { input = it },
                placeholder = { Text("نام خودرو یا آمپر مورد نظر را بنویسید...") },
                modifier = Modifier
                    .weight(1f)
                    .testTag("ai_chat_input"),
                shape = CircleShape,
                singleLine = true
            )
            IconButton(
                onClick = {
                    if (input.isNotBlank()) {
                        viewModel.sendChatMessage(input)
                        input = ""
                    }
                },
                modifier = Modifier
                    .size(48.dp)
                    .clip(CircleShape)
                    .background(if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary)
                    .testTag("ai_chat_send")
            ) {
                Icon(
                    imageVector = Icons.AutoMirrored.Filled.Send,
                    contentDescription = "ارسال پیام",
                    tint = if (ext.isDark) PhosphorGreenDarkText else Color.White
                )
            }
        }
    }
}
