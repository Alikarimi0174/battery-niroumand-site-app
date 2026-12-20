package com.example.ui.screens

import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.defaultMinSize
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.LazyRow
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.TrendingUp
import androidx.compose.material.icons.filled.Add
import androidx.compose.material.icons.filled.Build
import androidx.compose.material.icons.filled.Campaign
import androidx.compose.material.icons.filled.CheckCircle
import androidx.compose.material.icons.filled.Inventory
import androidx.compose.material.icons.filled.LocalShipping
import androidx.compose.material.icons.filled.Remove
import androidx.compose.material.icons.filled.RemoveShoppingCart
import androidx.compose.material.icons.filled.ShoppingBag
import androidx.compose.material.icons.filled.TrendingUp
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.LinearProgressIndicator
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedButton
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Surface
import androidx.compose.material3.Switch
import androidx.compose.material3.SwitchDefaults
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableIntStateOf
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
import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryPricing
import com.example.model.CampaignEntryDoc
import com.example.model.CampaignType
import com.example.model.InventoryEntryDoc
import com.example.model.OrderRecordDoc
import com.example.model.OrderStatus
import com.example.model.StockBucket
import com.example.model.WarrantyClaimDoc
import com.example.model.WarrantyClaimType
import com.example.model.WarrantyStatus
import com.example.ui.components.CategoryPillChip
import com.example.ui.components.FernlyCard
import com.example.ui.components.HatchStatusContainer
import com.example.ui.components.PillSegmentedControl
import com.example.ui.components.SalesChannelGauge
import com.example.ui.components.StaggeredCardEntrance
import com.example.ui.components.StatCard
import com.example.ui.components.WeeklySalesBarChart
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText

enum class DashboardSection(val persianTitle: String) {
    ANALYTICS("تحلیل فروش"),
    INVENTORY("انبار کانبان"),
    ORDERS("سفارش‌ها"),
    CAMPAIGNS("کمپین‌ها"),
    AFTER_SALES("پس از فروش")
}

@Composable
fun DashboardScreen(
    selectedTabIndex: Int,
    onSelectTabIndex: (Int) -> Unit,
    orders: List<OrderRecordDoc>,
    inventory: List<InventoryEntryDoc>,
    campaigns: List<CampaignEntryDoc>,
    warrantyClaims: List<WarrantyClaimDoc>,
    cartItemsCount: Int,
    onAdvanceOrderStatus: (OrderRecordDoc) -> Unit,
    onAdjustStock: (String, Long, String?) -> Unit,
    onCreateCampaign: (String, CampaignType, String, Int, Long) -> Unit,
    onToggleCampaignActive: (String, Boolean) -> Unit,
    onSubmitWarrantyClaim: (String, WarrantyClaimType, String, String) -> Unit
) {
    val ext = LocalBatteryColors.current
    val sections = DashboardSection.entries
    val currentSection = sections.getOrElse(selectedTabIndex) { DashboardSection.ANALYTICS }

    Column(
        modifier = Modifier
            .fillMaxSize()
            .background(MaterialTheme.colorScheme.background)
            .padding(horizontal = 16.dp, vertical = 12.dp),
        verticalArrangement = Arrangement.spacedBy(12.dp)
    ) {
        Text(
            text = "داشبورد مدیریت و عملیات",
            style = MaterialTheme.typography.headlineMedium,
            fontWeight = FontWeight.Bold,
            color = MaterialTheme.colorScheme.onBackground
        )

        LazyRow(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
            items(sections.indices.toList()) { idx ->
                val section = sections[idx]
                CategoryPillChip(
                    label = section.persianTitle,
                    selected = currentSection == section,
                    onClick = { onSelectTabIndex(idx) },
                    modifier = Modifier.testTag("dash_tab_${section.name}")
                )
            }
        }

        Box(modifier = Modifier.weight(1f)) {
            when (currentSection) {
                DashboardSection.ANALYTICS -> AnalyticsSection(orders, inventory, campaigns, cartItemsCount)
                DashboardSection.INVENTORY -> InventoryKanbanSection(inventory, onAdjustStock)
                DashboardSection.ORDERS -> OrdersSection(orders, onAdvanceOrderStatus)
                DashboardSection.CAMPAIGNS -> CampaignsSection(campaigns, onCreateCampaign, onToggleCampaignActive)
                DashboardSection.AFTER_SALES -> AfterSalesSection(warrantyClaims, onSubmitWarrantyClaim)
            }
        }
    }
}

@Composable
private fun AnalyticsSection(
    orders: List<OrderRecordDoc>,
    inventory: List<InventoryEntryDoc>,
    campaigns: List<CampaignEntryDoc>,
    cartItemsCount: Int
) {
    val ext = LocalBatteryColors.current
    val totalMillionToman = (orders.sumOf { it.totalAmount } / 10_000_000L).toInt().coerceAtLeast(1)
    val lowStockCount = inventory.count { it.bucket() != StockBucket.IN_STOCK }

    LazyColumn(
        verticalArrangement = Arrangement.spacedBy(12.dp),
        contentPadding = PaddingValues(bottom = 16.dp)
    ) {
        item {
            StaggeredCardEntrance(0) {
                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.spacedBy(12.dp)
                ) {
                    StatCard(
                        title = "فروش کل (میلیون تومان)",
                        targetValue = totalMillionToman,
                        suffix = "M",
                        trendLabel = "+۱۸٪ رشد هفتگی",
                        icon = Icons.AutoMirrored.Filled.TrendingUp,
                        modifier = Modifier.weight(1f)
                    )
                    StatCard(
                        title = "تعداد سفارش‌ها",
                        targetValue = orders.size,
                        suffix = "سفارش",
                        trendLabel = "${BatteryPricing.toPersianDigits(orders.count { it.status == OrderStatus.DELIVERED.name }.toString())} تحویل شده",
                        icon = Icons.Filled.ShoppingBag,
                        modifier = Modifier.weight(1f)
                    )
                }
            }
        }

        item {
            StaggeredCardEntrance(1) {
                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.spacedBy(12.dp)
                ) {
                    StatCard(
                        title = "کمپین‌های فعال",
                        targetValue = campaigns.count { it.active },
                        suffix = "کمپین",
                        trendLabel = "نرخ تبدیل ۴.۸٪",
                        icon = Icons.Filled.Campaign,
                        modifier = Modifier.weight(1f)
                    )
                    StatCard(
                        title = "هشدار کسری/ناموجود",
                        targetValue = lowStockCount,
                        suffix = "کالا",
                        trendLabel = "سبد فعال: ${BatteryPricing.toPersianDigits(cartItemsCount.toString())}",
                        icon = Icons.Filled.RemoveShoppingCart,
                        accentPositive = lowStockCount == 0,
                        modifier = Modifier.weight(1f)
                    )
                }
            }
        }

        item {
            StaggeredCardEntrance(2) {
                FernlyCard {
                    Column(verticalArrangement = Arrangement.spacedBy(12.dp)) {
                        Text("روند فروش هفتگی (تعداد باتری)", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold)
                        WeeklySalesBarChart(
                            values = listOf(14f, 19f, 16f, 25f, 31f, 22f, 28f),
                            labels = listOf("ش", "ی", "د", "س", "چ", "پ", "ج")
                        )
                    }
                }
            }
        }

        item {
            StaggeredCardEntrance(3) {
                FernlyCard {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.spacedBy(16.dp),
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        SalesChannelGauge(onlinePercent = 0.74f)
                        Column(
                            modifier = Modifier.weight(1f),
                            verticalArrangement = Arrangement.spacedBy(8.dp)
                        ) {
                            Text("قیف تبدیل فروش", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold)
                            FunnelRow("بازدید کاتالوگ", "۴,۸۲۰", 1f)
                            FunnelRow("افزودن به سبد", "۹۴۰", 0.56f)
                            FunnelRow("تکمیل خرید", "${BatteryPricing.toPersianDigits((orders.size * 34).toString())}", 0.34f)
                        }
                    }
                }
            }
        }
    }
}

@Composable
private fun FunnelRow(label: String, count: String, progress: Float) {
    val ext = LocalBatteryColors.current
    Column(verticalArrangement = Arrangement.spacedBy(4.dp)) {
        Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
            Text(label, style = MaterialTheme.typography.labelSmall, color = ext.mutedText)
            Text(count, style = MaterialTheme.typography.labelSmall, fontWeight = FontWeight.Bold)
        }
        LinearProgressIndicator(
            progress = { progress },
            modifier = Modifier
                .fillMaxWidth()
                .height(6.dp)
                .clip(CircleShape),
            color = PhosphorGreen,
            trackColor = ext.mutedSurface
        )
    }
}

@Composable
private fun InventoryKanbanSection(
    inventory: List<InventoryEntryDoc>,
    onAdjustStock: (String, Long, String?) -> Unit
) {
    val ext = LocalBatteryColors.current
    var selectedBucket by remember { mutableStateOf(StockBucket.IN_STOCK) }
    val filtered = inventory.filter { it.bucket() == selectedBucket }

    Column(verticalArrangement = Arrangement.spacedBy(12.dp)) {
        PillSegmentedControl(
            items = StockBucket.entries,
            selectedItem = selectedBucket,
            labelProvider = {
                val c = inventory.count { item -> item.bucket() == it }
                "${it.persianTitle} (${BatteryPricing.toPersianDigits(c.toString())})"
            },
            onSelect = { selectedBucket = it }
        )

        LazyColumn(
            verticalArrangement = Arrangement.spacedBy(10.dp),
            contentPadding = PaddingValues(bottom = 16.dp)
        ) {
            items(filtered, key = { it.productId }) { item ->
                val cardContent: @Composable () -> Unit = {
                    Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.SpaceBetween,
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Column(modifier = Modifier.weight(1f)) {
                                Text(item.productName, style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
                                Text(
                                    "${item.warehouse} • حد سفارش مجدد: ${BatteryPricing.toPersianDigits(item.reorderLevel.toString())}",
                                    style = MaterialTheme.typography.labelSmall,
                                    color = ext.mutedText
                                )
                            }
                            Surface(
                                shape = CircleShape,
                                color = when (item.bucket()) {
                                    StockBucket.IN_STOCK -> PhosphorGreen.copy(alpha = 0.16f)
                                    StockBucket.LOW_STOCK -> ext.warning.copy(alpha = 0.2f)
                                    StockBucket.OUT_OF_STOCK -> MaterialTheme.colorScheme.error.copy(alpha = 0.18f)
                                }
                            ) {
                                Text(
                                    text = "${BatteryPricing.toPersianDigits(item.quantity.toString())} عدد",
                                    style = MaterialTheme.typography.labelMedium,
                                    fontWeight = FontWeight.Bold,
                                    color = when (item.bucket()) {
                                        StockBucket.IN_STOCK -> ext.phosphorOnLight
                                        StockBucket.LOW_STOCK -> ext.warning
                                        StockBucket.OUT_OF_STOCK -> MaterialTheme.colorScheme.error
                                    },
                                    modifier = Modifier.padding(horizontal = 10.dp, vertical = 4.dp)
                                )
                            }
                        }

                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.spacedBy(8.dp),
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            OutlinedButton(
                                onClick = { onAdjustStock(item.productId, (item.quantity - 1).coerceAtLeast(0), null) },
                                shape = CircleShape,
                                modifier = Modifier.defaultMinSize(minHeight = 44.dp)
                            ) {
                                Icon(Icons.Filled.Remove, contentDescription = "کاهش موجودی", modifier = Modifier.size(16.dp))
                                Spacer(Modifier.width(4.dp))
                                Text("کاهش")
                            }
                            Button(
                                onClick = { onAdjustStock(item.productId, item.quantity + 5, null) },
                                shape = CircleShape,
                                colors = ButtonDefaults.buttonColors(
                                    containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                                    contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                                ),
                                modifier = Modifier.defaultMinSize(minHeight = 44.dp)
                            ) {
                                Icon(Icons.Filled.Add, contentDescription = "شارژ انبار", modifier = Modifier.size(16.dp))
                                Spacer(Modifier.width(4.dp))
                                Text("شارژ +۵")
                            }
                            Spacer(Modifier.weight(1f))
                            OutlinedButton(
                                onClick = {
                                    val nextWarehouse = if (item.warehouse == "شعبه گنبد کاووس") "شعبه کلاله" else "شعبه گنبد کاووس"
                                    onAdjustStock(item.productId, item.quantity, nextWarehouse)
                                },
                                shape = CircleShape,
                                modifier = Modifier.defaultMinSize(minHeight = 44.dp)
                            ) {
                                Text("انتقال شعبه", style = MaterialTheme.typography.labelSmall)
                            }
                        }
                    }
                }

                if (item.bucket() == StockBucket.OUT_OF_STOCK) {
                    HatchStatusContainer(modifier = Modifier.fillMaxWidth()) { cardContent() }
                } else {
                    FernlyCard(contentPadding = PaddingValues(14.dp)) { cardContent() }
                }
            }
        }
    }
}

@Composable
private fun OrdersSection(
    orders: List<OrderRecordDoc>,
    onAdvanceOrderStatus: (OrderRecordDoc) -> Unit
) {
    val ext = LocalBatteryColors.current
    if (orders.isEmpty()) {
        FernlyCard {
            Text("هنوز سفارشی ثبت نشده است.", style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)
        }
        return
    }

    LazyColumn(
        verticalArrangement = Arrangement.spacedBy(12.dp),
        contentPadding = PaddingValues(bottom = 16.dp)
    ) {
        items(orders, key = { it.id }) { order ->
            val status = OrderStatus.safeValueOf(order.status)
            val progress = when (status) {
                OrderStatus.SUBMITTED -> 0.25f
                OrderStatus.PREPARING -> 0.55f
                OrderStatus.SHIPPED -> 0.8f
                OrderStatus.DELIVERED -> 1f
                OrderStatus.CANCELLED -> 0f
            }

            FernlyCard(contentPadding = PaddingValues(16.dp)) {
                Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween,
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        Column {
                            Text(order.orderNumber, style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold)
                            Text(
                                "${order.jalaliDate} • ${BatteryPricing.toPersianDigits(order.itemsCount.toString())} کالا",
                                style = MaterialTheme.typography.labelSmall,
                                color = ext.mutedText
                            )
                        }
                        Surface(
                            shape = CircleShape,
                            color = if (status == OrderStatus.DELIVERED) PhosphorGreen.copy(alpha = 0.16f) else ext.mutedSurface
                        ) {
                            Text(
                                status.persianTitle,
                                style = MaterialTheme.typography.labelSmall,
                                fontWeight = FontWeight.Bold,
                                color = if (status == OrderStatus.DELIVERED) ext.phosphorOnLight else MaterialTheme.colorScheme.onSurface,
                                modifier = Modifier.padding(horizontal = 10.dp, vertical = 4.dp)
                            )
                        }
                    }

                    Text(order.itemsSummary, style = MaterialTheme.typography.bodyMedium, maxLines = 2, overflow = TextOverflow.Ellipsis)
                    Text(
                        "مبلغ: ${BatteryPricing.formatRial(order.totalAmount)} | ${order.addressSummary}",
                        style = MaterialTheme.typography.labelSmall,
                        color = ext.mutedText
                    )

                    LinearProgressIndicator(
                        progress = { progress },
                        modifier = Modifier
                            .fillMaxWidth()
                            .height(6.dp)
                            .clip(CircleShape),
                        color = PhosphorGreen,
                        trackColor = ext.mutedSurface
                    )

                    if (status != OrderStatus.DELIVERED && status != OrderStatus.CANCELLED) {
                        OutlinedButton(
                            onClick = { onAdvanceOrderStatus(order) },
                            shape = CircleShape,
                            modifier = Modifier.defaultMinSize(minHeight = 44.dp)
                        ) {
                            Icon(Icons.Filled.LocalShipping, contentDescription = null, modifier = Modifier.size(16.dp))
                            Spacer(Modifier.width(6.dp))
                            Text("ارتقای وضعیت به مرحله بعد")
                        }
                    }
                }
            }
        }
    }
}

@Composable
private fun CampaignsSection(
    campaigns: List<CampaignEntryDoc>,
    onCreateCampaign: (String, CampaignType, String, Int, Long) -> Unit,
    onToggleCampaignActive: (String, Boolean) -> Unit
) {
    val ext = LocalBatteryColors.current
    var title by remember { mutableStateOf("") }
    var code by remember { mutableStateOf("") }
    var percent by remember { mutableStateOf("15") }
    var selectedType by remember { mutableStateOf(CampaignType.DISCOUNT) }

    LazyColumn(
        verticalArrangement = Arrangement.spacedBy(12.dp),
        contentPadding = PaddingValues(bottom = 16.dp)
    ) {
        item {
            FernlyCard {
                Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    Text("ساخت کمپین و کد تخفیف جدید", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold)
                    OutlinedTextField(
                        value = title,
                        onValueChange = { title = it },
                        label = { Text("عنوان کمپین") },
                        singleLine = true,
                        modifier = Modifier.fillMaxWidth(),
                        shape = RoundedCornerShape(12.dp)
                    )
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(
                            value = code,
                            onValueChange = { code = it },
                            label = { Text("کد تخفیف (مثلاً WINTER20)") },
                            singleLine = true,
                            modifier = Modifier.weight(1f),
                            shape = RoundedCornerShape(12.dp)
                        )
                        OutlinedTextField(
                            value = percent,
                            onValueChange = { percent = it.filter { ch -> ch.isDigit() } },
                            label = { Text("درصد ٪") },
                            singleLine = true,
                            modifier = Modifier.width(100.dp),
                            shape = RoundedCornerShape(12.dp)
                        )
                    }
                    LazyRow(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        items(CampaignType.entries) { cType ->
                            CategoryPillChip(
                                label = cType.persianTitle,
                                selected = selectedType == cType,
                                onClick = { selectedType = cType }
                            )
                        }
                    }
                    Button(
                        onClick = {
                            if (title.isNotBlank()) {
                                onCreateCampaign(
                                    title,
                                    selectedType,
                                    code,
                                    percent.toIntOrNull() ?: 10,
                                    30_000_000L
                                )
                                title = ""
                                code = ""
                            }
                        },
                        shape = CircleShape,
                        colors = ButtonDefaults.buttonColors(
                            containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                            contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                        ),
                        modifier = Modifier
                            .fillMaxWidth()
                            .defaultMinSize(minHeight = 48.dp)
                    ) {
                        Text("انتشار کمپین بازاریابی", fontWeight = FontWeight.Bold)
                    }
                }
            }
        }

        items(campaigns, key = { it.id }) { camp ->
            FernlyCard(contentPadding = PaddingValues(16.dp)) {
                Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween,
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        Column(modifier = Modifier.weight(1f)) {
                            Text(camp.title, style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
                            Text(
                                "${CampaignType.safeValueOf(camp.type).persianTitle} • کد: ${camp.discountCode.ifEmpty { "—" }} (${BatteryPricing.toPersianDigits(camp.discountPercent.toString())}٪)",
                                style = MaterialTheme.typography.labelSmall,
                                color = ext.phosphorOnLight
                            )
                        }
                        Switch(
                            checked = camp.active,
                            onCheckedChange = { onToggleCampaignActive(camp.id, it) },
                            colors = SwitchDefaults.colors(
                                checkedThumbColor = PhosphorGreenDarkText,
                                checkedTrackColor = PhosphorGreen
                            )
                        )
                    }
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween
                    ) {
                        Text("نمایش: ${BatteryPricing.toPersianDigits(camp.impressions.toString())}", style = MaterialTheme.typography.labelSmall, color = ext.mutedText)
                        Text("کلیک: ${BatteryPricing.toPersianDigits(camp.clicks.toString())}", style = MaterialTheme.typography.labelSmall, color = ext.mutedText)
                        Text("تبدیل: ${BatteryPricing.toPersianDigits(camp.conversions.toString())}", style = MaterialTheme.typography.labelSmall, color = ext.phosphorOnLight)
                    }
                }
            }
        }
    }
}

@Composable
private fun AfterSalesSection(
    claims: List<WarrantyClaimDoc>,
    onSubmitWarrantyClaim: (String, WarrantyClaimType, String, String) -> Unit
) {
    val ext = LocalBatteryColors.current
    var selectedType by remember { mutableStateOf(WarrantyClaimType.WARRANTY_CHECK) }
    var serial by remember { mutableStateOf("") }
    var productName by remember { mutableStateOf(BatteryCatalogSeed.products.first().name) }
    var notes by remember { mutableStateOf("") }

    LazyColumn(
        verticalArrangement = Arrangement.spacedBy(12.dp),
        contentPadding = PaddingValues(bottom = 16.dp)
    ) {
        item {
            FernlyCard {
                Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    Row(
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(8.dp)
                    ) {
                        Icon(Icons.Filled.Build, contentDescription = null, tint = ext.phosphorOnLight)
                        Text("خدمات پس از فروش و گارانتی (الهام‌گرفته از پرتال نمایندگان)", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold)
                    }
                    LazyRow(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        items(WarrantyClaimType.entries) { cType ->
                            CategoryPillChip(
                                label = cType.persianTitle,
                                selected = selectedType == cType,
                                onClick = { selectedType = cType }
                            )
                        }
                    }
                    OutlinedTextField(
                        value = serial,
                        onValueChange = { serial = it },
                        label = { Text("شماره سریال حک‌شده روی باتری") },
                        placeholder = { Text("مثلاً NB-L3-66-98211") },
                        singleLine = true,
                        modifier = Modifier.fillMaxWidth(),
                        shape = RoundedCornerShape(12.dp)
                    )
                    OutlinedTextField(
                        value = productName,
                        onValueChange = { productName = it },
                        label = { Text("مدل باتری") },
                        singleLine = true,
                        modifier = Modifier.fillMaxWidth(),
                        shape = RoundedCornerShape(12.dp)
                    )
                    OutlinedTextField(
                        value = notes,
                        onValueChange = { notes = it },
                        label = { Text("توضیحات فنی یا ولتاژ اندازه‌گیری‌شده") },
                        modifier = Modifier.fillMaxWidth(),
                        shape = RoundedCornerShape(12.dp)
                    )
                    Button(
                        onClick = {
                            if (serial.trim().length >= 3) {
                                onSubmitWarrantyClaim(serial, selectedType, productName, notes)
                                serial = ""
                                notes = ""
                            }
                        },
                        shape = CircleShape,
                        colors = ButtonDefaults.buttonColors(
                            containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                            contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                        ),
                        modifier = Modifier
                            .fillMaxWidth()
                            .defaultMinSize(minHeight = 48.dp)
                    ) {
                        Text("ثبت درخواست خدمات پس از فروش", fontWeight = FontWeight.Bold)
                    }
                }
            }
        }

        items(claims, key = { it.id }) { claim ->
            FernlyCard(contentPadding = PaddingValues(14.dp)) {
                Column(verticalArrangement = Arrangement.spacedBy(6.dp)) {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween,
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        Text(
                            WarrantyClaimType.safeValueOf(claim.claimType).persianTitle,
                            style = MaterialTheme.typography.titleMedium,
                            fontWeight = FontWeight.SemiBold
                        )
                        Surface(
                            shape = CircleShape,
                            color = PhosphorGreen.copy(alpha = 0.16f)
                        ) {
                            Text(
                                WarrantyStatus.safeValueOf(claim.status).persianTitle,
                                style = MaterialTheme.typography.labelSmall,
                                color = ext.phosphorOnLight,
                                fontWeight = FontWeight.Bold,
                                modifier = Modifier.padding(horizontal = 10.dp, vertical = 4.dp)
                            )
                        }
                    }
                    Text("سریال: ${claim.serialNumber} • ${claim.productName}", style = MaterialTheme.typography.bodyMedium)
                    if (claim.notes.isNotBlank()) {
                        Text(claim.notes, style = MaterialTheme.typography.labelSmall, color = ext.mutedText)
                    }
                }
            }
        }
    }
}
