package com.example.ui.components

import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.defaultMinSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.lazy.LazyRow
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.BatteryChargingFull
import androidx.compose.material.icons.filled.Bolt
import androidx.compose.material.icons.filled.Calculate
import androidx.compose.material.icons.filled.Close
import androidx.compose.material.icons.filled.DirectionsCar
import androidx.compose.material.icons.filled.ExpandLess
import androidx.compose.material.icons.filled.ExpandMore
import androidx.compose.material.icons.filled.Search
import androidx.compose.material.icons.outlined.AddShoppingCart
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedButton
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
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.example.model.BatteryAmperCalculator
import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryPricing
import com.example.model.BatteryProduct
import com.example.model.CarBatteryProfile
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText
import com.example.ui.theme.TabularNumericStyle
import com.example.ui.theme.VazirCodeStyle

@Composable
fun BatteryAmperCalculatorCard(
    modifier: Modifier = Modifier,
    initiallyExpanded: Boolean = true,
    onAddRecommendedToCart: (BatteryProduct) -> Unit,
    onAskAdvisor: ((CarBatteryProfile, BatteryProduct) -> Unit)? = null
) {
    val ext = LocalBatteryColors.current
    var expanded by remember { mutableStateOf(initiallyExpanded) }
    var searchQuery by remember { mutableStateOf("") }
    var selectedCar by remember { mutableStateOf(BatteryCatalogSeed.carProfiles.first { it.id == "peugeot_405" }) }
    var hasHeavyAudio by remember { mutableStateOf(false) }
    var hasExtraOptions by remember { mutableStateOf(false) }
    var coldClimate by remember { mutableStateOf(false) }

    val filteredCars = remember(searchQuery) {
        val q = searchQuery.trim()
        if (q.isEmpty()) BatteryCatalogSeed.carProfiles
        else BatteryCatalogSeed.carProfiles.filter {
            it.modelName.contains(q, ignoreCase = true) ||
                it.brand.contains(q, ignoreCase = true)
        }
    }

    val recommendedAh = BatteryAmperCalculator.calculateRecommendedAh(
        baseAh = selectedCar.baseAh,
        hasHeavyAudio = hasHeavyAudio,
        hasExtraOptions = hasExtraOptions,
        coldClimate = coldClimate
    )
    val recommendedProduct = remember(recommendedAh) {
        BatteryCatalogSeed.findProductByCapacityAh(recommendedAh)
    }
    val finalPrice = BatteryPricing.discountedUnitPrice(
        recommendedProduct.priceRial,
        recommendedProduct.discountPercent
    )

    FernlyCard(
        modifier = modifier
            .fillMaxWidth()
            .testTag("battery_amper_calculator_card"),
        contentPadding = PaddingValues(16.dp)
    ) {
        Column(verticalArrangement = Arrangement.spacedBy(12.dp)) {
            Row(
                modifier = Modifier
                    .fillMaxWidth()
                    .clickable { expanded = !expanded },
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Row(
                    verticalAlignment = Alignment.CenterVertically,
                    horizontalArrangement = Arrangement.spacedBy(10.dp),
                    modifier = Modifier.weight(1f)
                ) {
                    Box(
                        modifier = Modifier
                            .size(40.dp)
                            .clip(RoundedCornerShape(12.dp))
                            .background(PhosphorGreen.copy(alpha = 0.16f)),
                        contentAlignment = Alignment.Center
                    ) {
                        Icon(
                            imageVector = Icons.Filled.Calculate,
                            contentDescription = "محاسبه‌گر آمپر باتری",
                            tint = ext.phosphorOnLight,
                            modifier = Modifier.size(22.dp)
                        )
                    }
                    Column {
                        Text(
                            text = "محاسبه‌گر آمپر باتری بر اساس خودرو",
                            style = MaterialTheme.typography.titleMedium,
                            fontWeight = FontWeight.Bold,
                            color = MaterialTheme.colorScheme.onSurface
                        )
                        Text(
                            text = "پیشنهاد هوشمند از سری L3 شرکت باتری نیرومند",
                            style = MaterialTheme.typography.labelSmall,
                            color = ext.mutedText
                        )
                    }
                }
                IconButton(
                    onClick = { expanded = !expanded },
                    modifier = Modifier.size(48.dp)
                ) {
                    Icon(
                        imageVector = if (expanded) Icons.Filled.ExpandLess else Icons.Filled.ExpandMore,
                        contentDescription = if (expanded) "بستن محاسبه‌گر" else "باز کردن محاسبه‌گر",
                        tint = ext.mutedText
                    )
                }
            }

            if (expanded) {
                OutlinedTextField(
                    value = searchQuery,
                    onValueChange = { searchQuery = it },
                    placeholder = { Text("جستجوی نام خودرو (مثلاً ۲۰۶، دنا، سمند، پراید)...") },
                    leadingIcon = { Icon(Icons.Filled.Search, contentDescription = null) },
                    trailingIcon = {
                        if (searchQuery.isNotEmpty()) {
                            IconButton(onClick = { searchQuery = "" }) {
                                Icon(Icons.Filled.Close, contentDescription = "پاک کردن")
                            }
                        }
                    },
                    singleLine = true,
                    shape = RoundedCornerShape(12.dp),
                    modifier = Modifier
                        .fillMaxWidth()
                        .testTag("calculator_car_search_input")
                )

                LazyRow(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                    items(filteredCars, key = { it.id }) { car ->
                        CategoryPillChip(
                            label = car.modelName,
                            selected = selectedCar.id == car.id,
                            onClick = { selectedCar = car },
                            modifier = Modifier.testTag("calc_car_${car.id}")
                        )
                    }
                }

                // Usage / electrical load modifiers
                Text(
                    text = "تجهیزات و شرایط مصرف (اختیاری):",
                    style = MaterialTheme.typography.labelMedium,
                    color = ext.mutedText
                )
                LazyRow(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                    item {
                        CategoryPillChip(
                            label = "سیستم صوتی سنگین",
                            selected = hasHeavyAudio,
                            onClick = { hasHeavyAudio = !hasHeavyAudio },
                            modifier = Modifier.testTag("calc_opt_audio")
                        )
                    }
                    item {
                        CategoryPillChip(
                            label = "آپشن و مصرف برق بالا",
                            selected = hasExtraOptions,
                            onClick = { hasExtraOptions = !hasExtraOptions },
                            modifier = Modifier.testTag("calc_opt_extra")
                        )
                    }
                    item {
                        CategoryPillChip(
                            label = "آب‌و‌هوای سرد",
                            selected = coldClimate,
                            onClick = { coldClimate = !coldClimate },
                            modifier = Modifier.testTag("calc_opt_cold")
                        )
                    }
                }

                // Recommendation Result Box
                Surface(
                    shape = RoundedCornerShape(16.dp),
                    color = PhosphorGreen.copy(alpha = if (ext.isDark) 0.12f else 0.14f),
                    border = BorderStroke(1.dp, ext.phosphorOnLight.copy(alpha = 0.45f)),
                    modifier = Modifier.fillMaxWidth()
                ) {
                    Column(
                        modifier = Modifier.padding(14.dp),
                        verticalArrangement = Arrangement.spacedBy(10.dp)
                    ) {
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.SpaceBetween,
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Row(
                                verticalAlignment = Alignment.CenterVertically,
                                horizontalArrangement = Arrangement.spacedBy(8.dp),
                                modifier = Modifier.weight(1f)
                            ) {
                                Icon(
                                    imageVector = Icons.Filled.BatteryChargingFull,
                                    contentDescription = null,
                                    tint = ext.phosphorOnLight,
                                    modifier = Modifier.size(24.dp)
                                )
                                Column {
                                    Text(
                                        text = recommendedProduct.name,
                                        style = MaterialTheme.typography.titleSmall,
                                        fontWeight = FontWeight.Bold,
                                        color = MaterialTheme.colorScheme.onSurface,
                                        maxLines = 2,
                                        overflow = TextOverflow.Ellipsis
                                    )
                                    Text(
                                        text = "${selectedCar.brand} • قطب ${selectedCar.polarity} • گارانتی ${BatteryPricing.toPersianDigits(recommendedProduct.warrantyMonths.toString())} ماه",
                                        style = MaterialTheme.typography.labelSmall,
                                        color = ext.mutedText
                                    )
                                }
                            }
                            Surface(
                                shape = CircleShape,
                                color = PhosphorGreen
                            ) {
                                Text(
                                    text = "${BatteryPricing.toPersianDigits(recommendedAh.toString())}Ah",
                                    style = VazirCodeStyle.copy(
                                        fontSize = 13.sp,
                                        fontWeight = FontWeight.Bold
                                    ),
                                    color = PhosphorGreenDarkText,
                                    modifier = Modifier.padding(horizontal = 10.dp, vertical = 4.dp)
                                )
                            }
                        }

                        Row(
                            verticalAlignment = Alignment.CenterVertically,
                            horizontalArrangement = Arrangement.spacedBy(6.dp)
                        ) {
                            Icon(
                                imageVector = Icons.Filled.DirectionsCar,
                                contentDescription = null,
                                tint = ext.mutedText,
                                modifier = Modifier.size(16.dp)
                            )
                            Text(
                                text = selectedCar.note,
                                style = MaterialTheme.typography.bodySmall,
                                color = MaterialTheme.colorScheme.onSurface
                            )
                        }

                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.SpaceBetween,
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Text(
                                text = BatteryPricing.formatRial(finalPrice),
                                style = TabularNumericStyle.copy(
                                    fontSize = 15.sp,
                                    fontWeight = FontWeight.Bold
                                ),
                                color = ext.phosphorOnLight
                            )

                            Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                                if (onAskAdvisor != null) {
                                    OutlinedButton(
                                        onClick = { onAskAdvisor(selectedCar, recommendedProduct) },
                                        shape = CircleShape,
                                        contentPadding = PaddingValues(horizontal = 12.dp, vertical = 8.dp),
                                        modifier = Modifier.defaultMinSize(minHeight = 48.dp)
                                    ) {
                                        Icon(Icons.Filled.Bolt, contentDescription = null, modifier = Modifier.size(16.dp))
                                        Spacer(Modifier.width(4.dp))
                                        Text("مشاوره", style = MaterialTheme.typography.labelMedium)
                                    }
                                }
                                Button(
                                    onClick = { onAddRecommendedToCart(recommendedProduct) },
                                    shape = CircleShape,
                                    colors = ButtonDefaults.buttonColors(
                                        containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                                        contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                                    ),
                                    contentPadding = PaddingValues(horizontal = 14.dp, vertical = 8.dp),
                                    modifier = Modifier
                                        .defaultMinSize(minHeight = 48.dp)
                                        .testTag("calculator_add_to_cart_button")
                                ) {
                                    Icon(Icons.Outlined.AddShoppingCart, contentDescription = null, modifier = Modifier.size(16.dp))
                                    Spacer(Modifier.width(6.dp))
                                    Text("خرید این باتری", style = MaterialTheme.typography.labelMedium, fontWeight = FontWeight.Bold)
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
