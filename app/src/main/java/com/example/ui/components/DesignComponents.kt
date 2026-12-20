package com.example.ui.components

import androidx.compose.animation.AnimatedVisibility
import androidx.compose.animation.animateColorAsState
import androidx.compose.animation.core.Animatable
import androidx.compose.animation.core.CubicBezierEasing
import androidx.compose.animation.core.Spring
import androidx.compose.animation.core.animateDpAsState
import androidx.compose.animation.core.spring
import androidx.compose.animation.core.tween
import androidx.compose.animation.fadeIn
import androidx.compose.animation.slideInVertically
import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.Canvas
import androidx.compose.foundation.Image
import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.BoxWithConstraints
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.defaultMinSize
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.offset
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.BatteryChargingFull
import androidx.compose.material.icons.filled.Bolt
import androidx.compose.material.icons.filled.Favorite
import androidx.compose.material.icons.filled.FavoriteBorder
import androidx.compose.material.icons.filled.Star
import androidx.compose.material.icons.outlined.AddShoppingCart
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Surface
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.draw.drawBehind
import androidx.compose.ui.geometry.CornerRadius
import androidx.compose.ui.geometry.Offset
import androidx.compose.ui.geometry.Size
import androidx.compose.ui.graphics.Brush
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.StrokeCap
import androidx.compose.ui.graphics.drawscope.Stroke
import androidx.compose.ui.graphics.vector.ImageVector
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.testTag
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextDecoration
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.Dp
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.example.R
import com.example.model.BatteryPricing
import com.example.model.BatteryProduct
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText
import com.example.ui.theme.TabularNumericStyle
import com.example.ui.theme.VazirCodeStyle
import kotlinx.coroutines.delay

val FernlyEasing = CubicBezierEasing(0.22f, 1f, 0.36f, 1f)

@Composable
fun StaggeredCardEntrance(
    index: Int,
    modifier: Modifier = Modifier,
    content: @Composable () -> Unit
) {
    var visible by remember { mutableStateOf(false) }
    LaunchedEffect(index) {
        delay((index * 70L).coerceAtMost(420L))
        visible = true
    }
    AnimatedVisibility(
        visible = visible,
        modifier = modifier,
        enter = fadeIn(animationSpec = tween(550, easing = FernlyEasing)) +
            slideInVertically(
                initialOffsetY = { 36 },
                animationSpec = tween(600, easing = FernlyEasing)
            )
    ) {
        content()
    }
}

@Composable
fun PhosphorLogoBadge(
    modifier: Modifier = Modifier,
    size: Dp = 44.dp
) {
    val ext = LocalBatteryColors.current
    Box(
        modifier = modifier
            .size(size)
            .drawBehind {
                drawCircle(
                    brush = Brush.radialGradient(
                        colors = listOf(
                            PhosphorGreen.copy(alpha = if (ext.isDark) 0.34f else 0.24f),
                            Color.Transparent
                        )
                    ),
                    radius = this.size.maxDimension * 0.72f
                )
            }
            .clip(RoundedCornerShape(14.dp))
            .background(Color(0xFF050705))
            .border(1.dp, PhosphorGreen.copy(alpha = 0.45f), RoundedCornerShape(14.dp))
            .padding(4.dp),
        contentAlignment = Alignment.Center
    ) {
        Image(
            painter = painterResource(id = R.drawable.img_brand_logo),
            contentDescription = "لوگوی باتری نیرومند",
            modifier = Modifier.fillMaxSize(),
            contentScale = ContentScale.Fit
        )
    }
}

@Composable
fun FernlyCard(
    modifier: Modifier = Modifier,
    onClick: (() -> Unit)? = null,
    contentPadding: PaddingValues = PaddingValues(18.dp),
    content: @Composable () -> Unit
) {
    val ext = LocalBatteryColors.current
    Surface(
        modifier = modifier.then(
            if (onClick != null) Modifier.clickable(onClick = onClick) else Modifier
        ),
        shape = RoundedCornerShape(20.dp),
        color = MaterialTheme.colorScheme.surface,
        tonalElevation = if (ext.isDark) 2.dp else 0.dp,
        shadowElevation = if (ext.isDark) 0.dp else 2.dp,
        border = BorderStroke(1.dp, ext.cardBorder)
    ) {
        Box(modifier = Modifier.padding(contentPadding)) {
            content()
        }
    }
}

@Composable
fun StatCard(
    title: String,
    targetValue: Int,
    suffix: String,
    trendLabel: String,
    icon: ImageVector,
    modifier: Modifier = Modifier,
    accentPositive: Boolean = true
) {
    val ext = LocalBatteryColors.current
    val animatedNum = remember { Animatable(0f) }
    LaunchedEffect(targetValue) {
        animatedNum.animateTo(
            targetValue = targetValue.toFloat(),
            animationSpec = tween(durationMillis = 1100, easing = FernlyEasing)
        )
    }

    FernlyCard(modifier = modifier, contentPadding = PaddingValues(16.dp)) {
        Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Text(
                    text = title,
                    style = MaterialTheme.typography.bodyMedium,
                    color = ext.mutedText,
                    maxLines = 1,
                    overflow = TextOverflow.Ellipsis,
                    modifier = Modifier.weight(1f)
                )
                Box(
                    modifier = Modifier
                        .size(34.dp)
                        .clip(CircleShape)
                        .background(
                            if (accentPositive) PhosphorGreen.copy(alpha = if (ext.isDark) 0.16f else 0.2f)
                            else ext.warning.copy(alpha = 0.2f)
                        ),
                    contentAlignment = Alignment.Center
                ) {
                    Icon(
                        imageVector = icon,
                        contentDescription = title,
                        tint = if (accentPositive) ext.phosphorOnLight else ext.warning,
                        modifier = Modifier.size(18.dp)
                    )
                }
            }

            Row(
                verticalAlignment = Alignment.Bottom,
                horizontalArrangement = Arrangement.spacedBy(6.dp)
            ) {
                Text(
                    text = BatteryPricing.toPersianDigits(animatedNum.value.toInt().toString()),
                    style = TabularNumericStyle.copy(
                        fontSize = 28.sp,
                        fontWeight = FontWeight.Bold
                    ),
                    color = MaterialTheme.colorScheme.onSurface
                )
                if (suffix.isNotEmpty()) {
                    Text(
                        text = suffix,
                        style = MaterialTheme.typography.labelMedium,
                        color = ext.mutedText,
                        modifier = Modifier.padding(bottom = 4.dp)
                    )
                }
            }

            Surface(
                shape = CircleShape,
                color = if (accentPositive) {
                    PhosphorGreen.copy(alpha = if (ext.isDark) 0.14f else 0.18f)
                } else {
                    ext.warning.copy(alpha = 0.18f)
                }
            ) {
                Text(
                    text = trendLabel,
                    style = MaterialTheme.typography.labelSmall,
                    color = if (accentPositive) ext.phosphorOnLight else ext.warning,
                    modifier = Modifier.padding(horizontal = 10.dp, vertical = 4.dp)
                )
            }
        }
    }
}

@Composable
fun <T> PillSegmentedControl(
    items: List<T>,
    selectedItem: T,
    labelProvider: (T) -> String,
    onSelect: (T) -> Unit,
    modifier: Modifier = Modifier
) {
    val ext = LocalBatteryColors.current
    Surface(
        modifier = modifier.fillMaxWidth(),
        shape = CircleShape,
        color = ext.mutedSurface,
        border = BorderStroke(1.dp, ext.cardBorder)
    ) {
        BoxWithConstraints(modifier = Modifier.padding(4.dp)) {
            val count = items.size.coerceAtLeast(1)
            val segmentWidth = maxWidth / count
            val selectedIndex = items.indexOf(selectedItem).coerceAtLeast(0)
            val indicatorOffset by animateDpAsState(
                targetValue = segmentWidth * selectedIndex,
                animationSpec = spring(
                    dampingRatio = Spring.DampingRatioNoBouncy,
                    stiffness = Spring.StiffnessMediumLow
                ),
                label = "pillOffset"
            )

            Box(
                modifier = Modifier
                    .offset(x = indicatorOffset)
                    .width(segmentWidth)
                    .height(38.dp)
                    .clip(CircleShape)
                    .background(if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary)
            )

            Row(modifier = Modifier.fillMaxWidth()) {
                items.forEach { item ->
                    val isSelected = item == selectedItem
                    val textColor by animateColorAsState(
                        targetValue = if (isSelected) {
                            if (ext.isDark) PhosphorGreenDarkText else Color.White
                        } else {
                            ext.mutedText
                        },
                        label = "segText"
                    )
                    Box(
                        modifier = Modifier
                            .weight(1f)
                            .height(38.dp)
                            .clip(CircleShape)
                            .clickable { onSelect(item) }
                            .testTag("segment_${labelProvider(item)}"),
                        contentAlignment = Alignment.Center
                    ) {
                        Text(
                            text = labelProvider(item),
                            style = MaterialTheme.typography.labelMedium,
                            fontWeight = if (isSelected) FontWeight.Bold else FontWeight.Medium,
                            color = textColor,
                            maxLines = 1,
                            overflow = TextOverflow.Ellipsis
                        )
                    }
                }
            }
        }
    }
}

@Composable
fun CategoryPillChip(
    label: String,
    selected: Boolean,
    onClick: () -> Unit,
    modifier: Modifier = Modifier
) {
    val ext = LocalBatteryColors.current
    Surface(
        modifier = modifier
            .defaultMinSize(minHeight = 40.dp)
            .clip(CircleShape)
            .clickable(onClick = onClick),
        shape = CircleShape,
        color = if (selected) {
            if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary
        } else {
            MaterialTheme.colorScheme.surface
        },
        border = BorderStroke(
            1.dp,
            if (selected) Color.Transparent else ext.cardBorder
        )
    ) {
        Box(
            modifier = Modifier.padding(horizontal = 16.dp, vertical = 9.dp),
            contentAlignment = Alignment.Center
        ) {
            Text(
                text = label,
                style = MaterialTheme.typography.labelMedium,
                fontWeight = if (selected) FontWeight.Bold else FontWeight.Medium,
                color = if (selected) {
                    if (ext.isDark) PhosphorGreenDarkText else Color.White
                } else {
                    MaterialTheme.colorScheme.onSurface
                }
            )
        }
    }
}

@Composable
fun ProductCard(
    product: BatteryProduct,
    stockCount: Int,
    isFavorite: Boolean,
    onOpenDetail: () -> Unit,
    onAddToCart: () -> Unit,
    onToggleFavorite: () -> Unit,
    modifier: Modifier = Modifier
) {
    val ext = LocalBatteryColors.current
    val finalPrice = BatteryPricing.discountedUnitPrice(product.priceRial, product.discountPercent)

    FernlyCard(
        modifier = modifier
            .fillMaxWidth()
            .testTag("product_card_${product.id}"),
        onClick = onOpenDetail,
        contentPadding = PaddingValues(16.dp)
    ) {
        Column(verticalArrangement = Arrangement.spacedBy(12.dp)) {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.Top
            ) {
                Row(
                    horizontalArrangement = Arrangement.spacedBy(10.dp),
                    verticalAlignment = Alignment.CenterVertically,
                    modifier = Modifier.weight(1f)
                ) {
                    // Brand + Battery Emblem
                    Box(
                        modifier = Modifier
                            .size(54.dp)
                            .clip(RoundedCornerShape(14.dp))
                            .background(Color(0xFF0B0F0C))
                            .border(1.dp, PhosphorGreen.copy(alpha = 0.4f), RoundedCornerShape(14.dp)),
                        contentAlignment = Alignment.Center
                    ) {
                        Column(horizontalAlignment = Alignment.CenterHorizontally) {
                            Icon(
                                imageVector = Icons.Filled.BatteryChargingFull,
                                contentDescription = product.brand,
                                tint = PhosphorGreen,
                                modifier = Modifier.size(22.dp)
                            )
                            Text(
                                text = "${BatteryPricing.toPersianDigits(product.capacityAh.toString())}Ah",
                                style = VazirCodeStyle.copy(fontSize = 11.sp, fontWeight = FontWeight.Bold),
                                color = Color.White
                            )
                        }
                    }

                    Column(verticalArrangement = Arrangement.spacedBy(4.dp)) {
                        Row(
                            horizontalArrangement = Arrangement.spacedBy(6.dp),
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Surface(
                                shape = CircleShape,
                                color = ext.mutedSurface
                            ) {
                                Text(
                                    text = product.brand,
                                    style = MaterialTheme.typography.labelSmall,
                                    color = MaterialTheme.colorScheme.onSurface,
                                    modifier = Modifier.padding(horizontal = 8.dp, vertical = 2.dp)
                                )
                            }
                            if (product.discountPercent > 0) {
                                Surface(
                                    shape = CircleShape,
                                    color = PhosphorGreen
                                ) {
                                    Text(
                                        text = "${BatteryPricing.toPersianDigits(product.discountPercent.toString())}٪ تخفیف",
                                        style = MaterialTheme.typography.labelSmall,
                                        color = PhosphorGreenDarkText,
                                        fontWeight = FontWeight.Bold,
                                        modifier = Modifier.padding(horizontal = 8.dp, vertical = 2.dp)
                                    )
                                }
                            }
                        }

                        Text(
                            text = product.name,
                            style = MaterialTheme.typography.titleMedium,
                            fontWeight = FontWeight.SemiBold,
                            color = MaterialTheme.colorScheme.onSurface,
                            maxLines = 2,
                            overflow = TextOverflow.Ellipsis
                        )
                    }
                }

                IconButton(
                    onClick = onToggleFavorite,
                    modifier = Modifier
                        .size(48.dp)
                        .testTag("favorite_btn_${product.id}")
                ) {
                    Icon(
                        imageVector = if (isFavorite) Icons.Filled.Favorite else Icons.Filled.FavoriteBorder,
                        contentDescription = if (isFavorite) "حذف از علاقه‌مندی‌ها" else "افزودن به علاقه‌مندی‌ها",
                        tint = if (isFavorite) PhosphorGreen else ext.mutedText
                    )
                }
            }

            // Specs Strip
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.spacedBy(8.dp),
                verticalAlignment = Alignment.CenterVertically
            ) {
                SpecTag("${BatteryPricing.toPersianDigits(product.voltage.toString())} ولت")
                SpecTag("گارانتی ${BatteryPricing.toPersianDigits(product.warrantyMonths.toString())} ماه")
                Row(verticalAlignment = Alignment.CenterVertically, horizontalArrangement = Arrangement.spacedBy(2.dp)) {
                    Icon(Icons.Filled.Star, contentDescription = null, tint = Color(0xFFF0B45A), modifier = Modifier.size(14.dp))
                    Text(
                        text = BatteryPricing.toPersianDigits(product.rating.toString()),
                        style = MaterialTheme.typography.labelSmall,
                        color = ext.mutedText
                    )
                }
                Spacer(Modifier.weight(1f))
                Text(
                    text = if (stockCount > 0) "موجود (${BatteryPricing.toPersianDigits(stockCount.toString())})" else "ناموجود",
                    style = MaterialTheme.typography.labelSmall,
                    color = if (stockCount > 0) ext.phosphorOnLight else MaterialTheme.colorScheme.error,
                    fontWeight = FontWeight.SemiBold
                )
            }

            // Price & Add to Cart Row (ref5-inspired)
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Column {
                    if (product.discountPercent > 0) {
                        Text(
                            text = BatteryPricing.formatRial(product.priceRial),
                            style = TabularNumericStyle.copy(
                                fontSize = 11.sp,
                                textDecoration = TextDecoration.LineThrough
                            ),
                            color = ext.mutedText
                        )
                    }
                    Text(
                        text = BatteryPricing.formatRial(finalPrice),
                        style = TabularNumericStyle.copy(
                            fontSize = 15.sp,
                            fontWeight = FontWeight.Bold
                        ),
                        color = MaterialTheme.colorScheme.onSurface
                    )
                }

                Button(
                    onClick = onAddToCart,
                    enabled = stockCount > 0,
                    shape = CircleShape,
                    colors = ButtonDefaults.buttonColors(
                        containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                        contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                    ),
                    contentPadding = PaddingValues(horizontal = 16.dp, vertical = 10.dp),
                    modifier = Modifier
                        .defaultMinSize(minHeight = 48.dp)
                        .testTag("add_cart_btn_${product.id}")
                ) {
                    Icon(
                        imageVector = Icons.Outlined.AddShoppingCart,
                        contentDescription = null,
                        modifier = Modifier.size(18.dp)
                    )
                    Spacer(Modifier.width(6.dp))
                    Text(
                        text = if (stockCount > 0) "افزودن به سبد" else "ناموجود",
                        style = MaterialTheme.typography.labelLarge
                    )
                }
            }
        }
    }
}

@Composable
private fun SpecTag(text: String) {
    val ext = LocalBatteryColors.current
    Surface(
        shape = RoundedCornerShape(8.dp),
        color = ext.mutedSurface
    ) {
        Text(
            text = text,
            style = VazirCodeStyle.copy(fontSize = 11.sp),
            color = ext.mutedText,
            modifier = Modifier.padding(horizontal = 8.dp, vertical = 4.dp)
        )
    }
}

@Composable
fun HatchStatusContainer(
    modifier: Modifier = Modifier,
    content: @Composable () -> Unit
) {
    val ext = LocalBatteryColors.current
    val lineColor = ext.cardBorder
    Box(
        modifier = modifier
            .clip(RoundedCornerShape(14.dp))
            .drawBehind {
                val step = 12.dp.toPx()
                var x = -size.height
                while (x < size.width + size.height) {
                    drawLine(
                        color = lineColor.copy(alpha = 0.65f),
                        start = Offset(x, size.height),
                        end = Offset(x + size.height, 0f),
                        strokeWidth = 1.dp.toPx()
                    )
                    x += step
                }
            }
            .border(1.dp, ext.cardBorder, RoundedCornerShape(14.dp))
            .padding(12.dp)
    ) {
        content()
    }
}

@Composable
fun WeeklySalesBarChart(
    values: List<Float>,
    labels: List<String>,
    modifier: Modifier = Modifier
) {
    val ext = LocalBatteryColors.current
    val maxVal = (values.maxOrNull() ?: 1f).coerceAtLeast(1f)

    Column(modifier = modifier.fillMaxWidth(), verticalArrangement = Arrangement.spacedBy(8.dp)) {
        Canvas(
            modifier = Modifier
                .fillMaxWidth()
                .height(130.dp)
        ) {
            val barCount = values.size.coerceAtLeast(1)
            val totalSpacing = size.width * 0.35f
            val barWidth = (size.width - totalSpacing) / barCount
            val gap = totalSpacing / (barCount + 1)

            values.forEachIndexed { idx, value ->
                val ratio = (value / maxVal).coerceIn(0.08f, 1f)
                val barHeight = size.height * ratio
                val left = gap + idx * (barWidth + gap)
                val top = size.height - barHeight
                val isPeak = value == maxVal

                drawRoundRect(
                    color = if (isPeak) PhosphorGreen else ext.phosphorOnLight.copy(alpha = 0.35f),
                    topLeft = Offset(left, top),
                    size = Size(barWidth, barHeight),
                    cornerRadius = CornerRadius(8.dp.toPx(), 8.dp.toPx())
                )
            }
        }
        Row(
            modifier = Modifier.fillMaxWidth(),
            horizontalArrangement = Arrangement.SpaceEvenly
        ) {
            labels.forEach { day ->
                Text(
                    text = day,
                    style = MaterialTheme.typography.labelSmall,
                    color = ext.mutedText
                )
            }
        }
    }
}

@Composable
fun SalesChannelGauge(
    onlinePercent: Float,
    modifier: Modifier = Modifier
) {
    val ext = LocalBatteryColors.current
    val trackColor = ext.mutedSurface
    val pctText = BatteryPricing.toPersianDigits((onlinePercent * 100).toInt().toString())

    Box(modifier = modifier.size(132.dp), contentAlignment = Alignment.Center) {
        Canvas(modifier = Modifier.fillMaxSize()) {
            val strokeWidth = 14.dp.toPx()
            val inset = strokeWidth / 2f
            val arcSize = Size(size.width - strokeWidth, size.height - strokeWidth)
            drawArc(
                color = trackColor,
                startAngle = 140f,
                sweepAngle = 260f,
                useCenter = false,
                topLeft = Offset(inset, inset),
                size = arcSize,
                style = Stroke(width = strokeWidth, cap = StrokeCap.Round)
            )
            drawArc(
                color = PhosphorGreen,
                startAngle = 140f,
                sweepAngle = 260f * onlinePercent.coerceIn(0f, 1f),
                useCenter = false,
                topLeft = Offset(inset, inset),
                size = arcSize,
                style = Stroke(width = strokeWidth, cap = StrokeCap.Round)
            )
        }
        Column(horizontalAlignment = Alignment.CenterHorizontally) {
            Icon(Icons.Filled.Bolt, contentDescription = null, tint = ext.phosphorOnLight, modifier = Modifier.size(18.dp))
            Text(
                text = "$pctText٪",
                style = TabularNumericStyle.copy(fontSize = 22.sp, fontWeight = FontWeight.Bold),
                color = MaterialTheme.colorScheme.onSurface
            )
            Text(
                text = "فروش آنلاین",
                style = MaterialTheme.typography.labelSmall,
                color = ext.mutedText
            )
        }
    }
}
