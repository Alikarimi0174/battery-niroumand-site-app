package com.example.ui.screens

import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.Image
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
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
import androidx.compose.foundation.pager.HorizontalPager
import androidx.compose.foundation.pager.rememberPagerState
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.BatteryChargingFull
import androidx.compose.material.icons.filled.Bolt
import androidx.compose.material.icons.filled.Build
import androidx.compose.material.icons.filled.DarkMode
import androidx.compose.material.icons.filled.Dashboard
import androidx.compose.material.icons.filled.DirectionsCar
import androidx.compose.material.icons.filled.GridView
import androidx.compose.material.icons.filled.LightMode
import androidx.compose.material.icons.filled.LocalShipping
import androidx.compose.material.icons.filled.Notifications
import androidx.compose.material.icons.filled.Person
import androidx.compose.material.icons.filled.ShoppingBag
import androidx.compose.material.icons.filled.Star
import androidx.compose.material.icons.filled.Storefront
import androidx.compose.material.icons.filled.Verified
import androidx.compose.material3.Badge
import androidx.compose.material3.BadgedBox
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Surface
import androidx.compose.material3.Switch
import androidx.compose.material3.SwitchDefaults
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.graphics.Brush
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.vector.ImageVector
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.testTag
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import com.example.R
import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryCategory
import com.example.model.BatteryPricing
import com.example.model.BatteryProduct
import com.example.model.UserProfileDoc
import com.example.ui.components.FernlyCard
import com.example.ui.components.PhosphorLogoBadge
import com.example.ui.components.ProductCard
import com.example.ui.components.StaggeredCardEntrance
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText
import com.example.ui.theme.VazirCodeStyle

private data class QuickActionItem(
    val title: String,
    val subtitle: String,
    val icon: ImageVector,
    val onClick: () -> Unit
)

@Composable
fun HomeScreen(
    profile: UserProfileDoc?,
    favoriteIds: Set<String>,
    inventoryMap: Map<String, Int>,
    onToggleOnlineOrders: (Boolean) -> Unit,
    onOpenStore: () -> Unit,
    onOpenCategory: (BatteryCategory) -> Unit,
    onOpenQuickAdvisor: () -> Unit,
    onOpenDashboardTab: (Int) -> Unit,
    onOpenProductDetail: (BatteryProduct) -> Unit,
    onAddToCart: (BatteryProduct) -> Unit,
    onToggleFavorite: (String) -> Unit,
    onToggleTheme: () -> Unit,
    onOpenNotifications: () -> Unit,
    onOpenProfile: () -> Unit
) {
    val ext = LocalBatteryColors.current
    val onlineEnabled = profile?.onlineOrdersEnabled ?: true
    val featuredProducts = BatteryCatalogSeed.products.filter { it.featured }
    val bestSellers = BatteryCatalogSeed.products.filter { it.bestSeller }

    val quickActions = listOf(
        QuickActionItem("مشاور سریع", "پیشنهاد آمپر مناسب L3", Icons.Filled.Bolt, onOpenQuickAdvisor),
        QuickActionItem("ثبت سفارش", "کاتالوگ سری L3 نیرومند", Icons.Filled.ShoppingBag, onOpenStore),
        QuickActionItem("فروش اینترنتی", "تخفیف و ارسال فوری", Icons.Filled.LocalShipping) { onOpenDashboardTab(2) },
        QuickActionItem("خدمات پس از فروش", "گارانتی و فرسوده", Icons.Filled.Build) { onOpenDashboardTab(4) },
        QuickActionItem("داشبورد فروش", "موجودی گنبد و کلاله", Icons.Filled.Dashboard) { onOpenDashboardTab(0) },
        QuickActionItem("آدرس شعب", "گنبد و کلاله", Icons.Filled.Person, onOpenProfile)
    )

    LazyColumn(
        modifier = Modifier
            .fillMaxSize()
            .background(MaterialTheme.colorScheme.background),
        contentPadding = PaddingValues(horizontal = 16.dp, vertical = 12.dp),
        verticalArrangement = Arrangement.spacedBy(16.dp)
    ) {
        // 1. Top Header with Brand Logo, Theme Switch, Notifications, Profile
        item {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Row(
                    horizontalArrangement = Arrangement.spacedBy(12.dp),
                    verticalAlignment = Alignment.CenterVertically,
                    modifier = Modifier.weight(1f)
                ) {
                    PhosphorLogoBadge(size = 46.dp)
                    Column {
                        Text(
                            text = "باتری نیرومند",
                            style = MaterialTheme.typography.titleLarge,
                            fontWeight = FontWeight.Bold,
                            color = MaterialTheme.colorScheme.onBackground
                        )
                        Text(
                            text = profile?.selectedBranch ?: BatteryCatalogSeed.branches.first(),
                            style = MaterialTheme.typography.labelSmall,
                            color = ext.mutedText,
                            maxLines = 1,
                            overflow = TextOverflow.Ellipsis
                        )
                    }
                }

                Row(horizontalArrangement = Arrangement.spacedBy(2.dp)) {
                    IconButton(
                        onClick = onToggleTheme,
                        modifier = Modifier
                            .size(48.dp)
                            .testTag("home_theme_toggle_button")
                    ) {
                        Icon(
                            imageVector = if (ext.isDark) Icons.Filled.LightMode else Icons.Filled.DarkMode,
                            contentDescription = if (ext.isDark) "فعال‌سازی تم سفید" else "فعال‌سازی تم مشکی",
                            tint = ext.phosphorOnLight
                        )
                    }

                    IconButton(
                        onClick = onOpenNotifications,
                        modifier = Modifier
                            .size(48.dp)
                            .testTag("home_notifications_button")
                    ) {
                        BadgedBox(
                            badge = {
                                Badge(
                                    containerColor = PhosphorGreen,
                                    contentColor = PhosphorGreenDarkText
                                ) {
                                    Text(BatteryPricing.toPersianDigits(BatteryCatalogSeed.notifications.size.toString()))
                                }
                            }
                        ) {
                            Icon(
                                imageVector = Icons.Filled.Notifications,
                                contentDescription = "اعلان‌ها و کمپین‌ها",
                                tint = MaterialTheme.colorScheme.onBackground
                            )
                        }
                    }

                    IconButton(
                        onClick = onOpenProfile,
                        modifier = Modifier
                            .size(48.dp)
                            .testTag("home_profile_button")
                    ) {
                        Icon(
                            imageVector = Icons.Filled.Person,
                            contentDescription = "پروفایل و تنظیمات",
                            tint = MaterialTheme.colorScheme.onBackground
                        )
                    }
                }
            }
        }

        // 2. Online Orders Toggle Card
        item {
            StaggeredCardEntrance(index = 0) {
                FernlyCard(
                    modifier = Modifier.fillMaxWidth(),
                    contentPadding = PaddingValues(horizontal = 18.dp, vertical = 14.dp)
                ) {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween,
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        Row(
                            horizontalArrangement = Arrangement.spacedBy(12.dp),
                            verticalAlignment = Alignment.CenterVertically,
                            modifier = Modifier.weight(1f)
                        ) {
                            Box(
                                modifier = Modifier
                                    .size(42.dp)
                                    .clip(RoundedCornerShape(12.dp))
                                    .background(
                                        if (onlineEnabled) PhosphorGreen.copy(alpha = 0.16f)
                                        else ext.mutedSurface
                                    ),
                                contentAlignment = Alignment.Center
                            ) {
                                Icon(
                                    imageVector = Icons.Filled.Storefront,
                                    contentDescription = null,
                                    tint = if (onlineEnabled) ext.phosphorOnLight else ext.mutedText
                                )
                            }
                            Column {
                                Text(
                                    text = "دریافت سفارشات اینترنتی",
                                    style = MaterialTheme.typography.titleMedium,
                                    fontWeight = FontWeight.SemiBold,
                                    color = MaterialTheme.colorScheme.onSurface
                                )
                                Text(
                                    text = if (onlineEnabled) "آماده پذیرش سفارش فوری در شعب گنبد و کلاله" else "دریافت سفارش آنلاین غیرفعال است",
                                    style = MaterialTheme.typography.labelSmall,
                                    color = if (onlineEnabled) ext.phosphorOnLight else ext.mutedText
                                )
                            }
                        }

                        Switch(
                            checked = onlineEnabled,
                            onCheckedChange = onToggleOnlineOrders,
                            modifier = Modifier.testTag("online_orders_switch"),
                            colors = SwitchDefaults.colors(
                                checkedThumbColor = PhosphorGreenDarkText,
                                checkedTrackColor = PhosphorGreen
                            )
                        )
                    }
                }
            }
        }

        // 3. Hero Marketing Carousel
        item {
            StaggeredCardEntrance(index = 1) {
                val heroPagerState = rememberPagerState(pageCount = { 2 })

                Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    HorizontalPager(
                        state = heroPagerState,
                        modifier = Modifier.fillMaxWidth()
                    ) { page ->
                        Box(
                            modifier = Modifier
                                .fillMaxWidth()
                                .height(196.dp)
                                .clip(RoundedCornerShape(20.dp))
                                .clickable {
                                    when (page) {
                                        0 -> onOpenStore()
                                        else -> onOpenQuickAdvisor()
                                    }
                                }
                        ) {
                            when (page) {
                                0 -> Image(
                                    painter = painterResource(id = R.drawable.img_hero_efb),
                                    contentDescription = "بنر باتری‌های سری L3 شرکت باتری نیرومند",
                                    modifier = Modifier.fillMaxSize(),
                                    contentScale = ContentScale.Crop
                                )
                                else -> Image(
                                    painter = painterResource(id = R.drawable.img_hero_solar),
                                    contentDescription = "بنر مشاور سریع و نصب در محل شرکت باتری نیرومند",
                                    modifier = Modifier.fillMaxSize(),
                                    contentScale = ContentScale.Crop
                                )
                            }

                            Box(
                                modifier = Modifier
                                    .fillMaxSize()
                                    .background(
                                        Brush.verticalGradient(
                                            colors = listOf(
                                                Color.Black.copy(alpha = 0.15f),
                                                Color.Black.copy(alpha = 0.82f)
                                            )
                                        )
                                    )
                            )

                            Column(
                                modifier = Modifier
                                    .align(Alignment.BottomStart)
                                    .padding(18.dp),
                                verticalArrangement = Arrangement.spacedBy(6.dp)
                            ) {
                                Surface(
                                    shape = CircleShape,
                                    color = PhosphorGreen
                                ) {
                                    Text(
                                        text = when (page) {
                                            0 -> "سری L3 شرکت باتری نیرومند"
                                            else -> "مشاور سریع و ارسال فوری"
                                        },
                                        style = MaterialTheme.typography.labelSmall,
                                        fontWeight = FontWeight.Bold,
                                        color = PhosphorGreenDarkText,
                                        modifier = Modifier.padding(horizontal = 10.dp, vertical = 4.dp)
                                    )
                                }
                                Text(
                                    text = when (page) {
                                        0 -> "موجودی کامل L3 (۵۰ تا ۷۴ آمپر) با ۱۵٪ تخفیف کد NIROO15"
                                        else -> "انتخاب سریع باتری مناسب خودرو در شعب گنبد و کلاله"
                                    },
                                    style = MaterialTheme.typography.titleMedium,
                                    fontWeight = FontWeight.Bold,
                                    color = Color.White
                                )
                            }
                        }
                    }

                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.Center
                    ) {
                        repeat(2) { i ->
                            val selected = heroPagerState.currentPage == i
                            Box(
                                modifier = Modifier
                                    .padding(horizontal = 3.dp)
                                    .height(6.dp)
                                    .width(if (selected) 20.dp else 6.dp)
                                    .clip(CircleShape)
                                    .background(if (selected) PhosphorGreen else ext.cardBorder)
                            )
                        }
                    }
                }
            }
        }

        // 4. Quick Category Chips Row (L3 = 50, 55, 60, 66, 70, 74 Ah)
        item {
            StaggeredCardEntrance(index = 2) {
                Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween,
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        Text(
                            text = "دسته‌بندی سریع سری L3",
                            style = MaterialTheme.typography.titleLarge,
                            color = MaterialTheme.colorScheme.onBackground
                        )
                        Text(
                            text = "۵۰ تا ۷۴ آمپر",
                            style = VazirCodeStyle,
                            color = ext.phosphorOnLight
                        )
                    }

                    LazyRow(
                        horizontalArrangement = Arrangement.spacedBy(10.dp),
                        modifier = Modifier.testTag("home_quick_categories_row")
                    ) {
                        items(BatteryCategory.entries, key = { it.name }) { category ->
                            val icon = when (category) {
                                BatteryCategory.ALL -> Icons.Filled.GridView
                                BatteryCategory.L3_50,
                                BatteryCategory.L3_55,
                                BatteryCategory.L3_60 -> Icons.Filled.DirectionsCar
                                BatteryCategory.L3_66,
                                BatteryCategory.L3_70,
                                BatteryCategory.L3_74 -> Icons.Filled.BatteryChargingFull
                            }
                            val count = if (category == BatteryCategory.ALL) {
                                BatteryCatalogSeed.products.size
                            } else {
                                BatteryCatalogSeed.products.count { it.category == category }
                            }

                            Surface(
                                onClick = { onOpenCategory(category) },
                                shape = CircleShape,
                                color = if (category == BatteryCategory.ALL) {
                                    if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary
                                } else {
                                    MaterialTheme.colorScheme.surface
                                },
                                border = BorderStroke(
                                    1.dp,
                                    if (category == BatteryCategory.ALL) Color.Transparent else ext.cardBorder
                                ),
                                modifier = Modifier
                                    .defaultMinSize(minHeight = 48.dp)
                                    .testTag("home_category_chip_${category.name}")
                            ) {
                                Row(
                                    modifier = Modifier.padding(horizontal = 14.dp, vertical = 10.dp),
                                    verticalAlignment = Alignment.CenterVertically,
                                    horizontalArrangement = Arrangement.spacedBy(8.dp)
                                ) {
                                    val contentTint = if (category == BatteryCategory.ALL) {
                                        if (ext.isDark) PhosphorGreenDarkText else Color.White
                                    } else {
                                        ext.phosphorOnLight
                                    }
                                    val labelColor = if (category == BatteryCategory.ALL) {
                                        if (ext.isDark) PhosphorGreenDarkText else Color.White
                                    } else {
                                        MaterialTheme.colorScheme.onSurface
                                    }
                                    Icon(
                                        imageVector = icon,
                                        contentDescription = category.persianTitle,
                                        tint = contentTint,
                                        modifier = Modifier.size(18.dp)
                                    )
                                    Text(
                                        text = category.persianTitle,
                                        style = MaterialTheme.typography.labelLarge,
                                        color = labelColor
                                    )
                                    Surface(
                                        shape = CircleShape,
                                        color = if (category == BatteryCategory.ALL) {
                                            Color.Black.copy(alpha = 0.16f)
                                        } else {
                                            ext.mutedSurface
                                        }
                                    ) {
                                        Text(
                                            text = BatteryPricing.toPersianDigits(count.toString()),
                                            style = VazirCodeStyle.copy(fontWeight = FontWeight.Bold),
                                            color = labelColor,
                                            modifier = Modifier.padding(horizontal = 7.dp, vertical = 2.dp)
                                        )
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        // 5. Quick Services Grid (Banner Studio option removed)
        item {
            StaggeredCardEntrance(index = 3) {
                Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    Text(
                        text = "دسترسی سریع و خدمات",
                        style = MaterialTheme.typography.titleLarge,
                        color = MaterialTheme.colorScheme.onBackground
                    )

                    quickActions.chunked(2).forEach { rowItems ->
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.spacedBy(12.dp)
                        ) {
                            rowItems.forEach { action ->
                                FernlyCard(
                                    modifier = Modifier
                                        .weight(1f)
                                        .defaultMinSize(minHeight = 92.dp),
                                    onClick = action.onClick,
                                    contentPadding = PaddingValues(14.dp)
                                ) {
                                    Row(
                                        verticalAlignment = Alignment.CenterVertically,
                                        horizontalArrangement = Arrangement.spacedBy(10.dp)
                                    ) {
                                        Box(
                                            modifier = Modifier
                                                .size(40.dp)
                                                .clip(RoundedCornerShape(12.dp))
                                                .background(ext.mutedSurface),
                                            contentAlignment = Alignment.Center
                                        ) {
                                            Icon(
                                                imageVector = action.icon,
                                                contentDescription = action.title,
                                                tint = ext.phosphorOnLight,
                                                modifier = Modifier.size(20.dp)
                                            )
                                        }
                                        Column(modifier = Modifier.weight(1f)) {
                                            Text(
                                                text = action.title,
                                                style = MaterialTheme.typography.labelLarge,
                                                color = MaterialTheme.colorScheme.onSurface,
                                                maxLines = 1,
                                                overflow = TextOverflow.Ellipsis
                                            )
                                            Text(
                                                text = action.subtitle,
                                                style = MaterialTheme.typography.labelSmall,
                                                color = ext.mutedText,
                                                maxLines = 1,
                                                overflow = TextOverflow.Ellipsis
                                            )
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        // 6. Official Notice Pager
        item {
            StaggeredCardEntrance(index = 4) {
                val noticePager = rememberPagerState(pageCount = { BatteryCatalogSeed.notices.size })
                Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    HorizontalPager(
                        state = noticePager,
                        modifier = Modifier.fillMaxWidth()
                    ) { idx ->
                        val notice = BatteryCatalogSeed.notices[idx]
                        Surface(
                            modifier = Modifier.fillMaxWidth(),
                            shape = RoundedCornerShape(20.dp),
                            color = Color(0xFF0E120F),
                            border = BorderStroke(1.dp, PhosphorGreen.copy(alpha = 0.35f))
                        ) {
                            Column(
                                modifier = Modifier.padding(18.dp),
                                verticalArrangement = Arrangement.spacedBy(8.dp)
                            ) {
                                Row(
                                    modifier = Modifier.fillMaxWidth(),
                                    horizontalArrangement = Arrangement.SpaceBetween,
                                    verticalAlignment = Alignment.CenterVertically
                                ) {
                                    Row(
                                        horizontalArrangement = Arrangement.spacedBy(8.dp),
                                        verticalAlignment = Alignment.CenterVertically
                                    ) {
                                        Icon(
                                            imageVector = Icons.Filled.Verified,
                                            contentDescription = null,
                                            tint = PhosphorGreen,
                                            modifier = Modifier.size(20.dp)
                                        )
                                        Text(
                                            text = notice.title,
                                            style = MaterialTheme.typography.titleMedium,
                                            fontWeight = FontWeight.Bold,
                                            color = Color.White
                                        )
                                    }
                                    Surface(
                                        shape = CircleShape,
                                        color = PhosphorGreen.copy(alpha = 0.18f)
                                    ) {
                                        Text(
                                            text = notice.badge,
                                            style = MaterialTheme.typography.labelSmall,
                                            color = PhosphorGreen,
                                            modifier = Modifier.padding(horizontal = 10.dp, vertical = 3.dp)
                                        )
                                    }
                                }
                                Text(
                                    text = notice.body,
                                    style = MaterialTheme.typography.bodyMedium,
                                    color = Color(0xFFD5DFD7)
                                )
                            }
                        }
                    }
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.Center
                    ) {
                        repeat(BatteryCatalogSeed.notices.size) { i ->
                            val active = noticePager.currentPage == i
                            Box(
                                modifier = Modifier
                                    .padding(horizontal = 3.dp)
                                    .size(if (active) 8.dp else 6.dp)
                                    .clip(CircleShape)
                                    .background(if (active) PhosphorGreen else ext.cardBorder)
                            )
                        }
                    }
                }
            }
        }

        // 7. Featured Products Strip
        item {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Row(
                    verticalAlignment = Alignment.CenterVertically,
                    horizontalArrangement = Arrangement.spacedBy(8.dp)
                ) {
                    Surface(
                        shape = CircleShape,
                        color = PhosphorGreen.copy(alpha = 0.18f)
                    ) {
                        Icon(
                            imageVector = Icons.Filled.Star,
                            contentDescription = null,
                            tint = ext.phosphorOnLight,
                            modifier = Modifier
                                .padding(6.dp)
                                .size(18.dp)
                        )
                    }
                    Text(
                        text = "محصولات ویژه باتری نیرومند",
                        style = MaterialTheme.typography.titleLarge,
                        color = MaterialTheme.colorScheme.onBackground
                    )
                }
                Button(
                    onClick = onOpenStore,
                    shape = CircleShape,
                    colors = ButtonDefaults.buttonColors(
                        containerColor = ext.mutedSurface,
                        contentColor = MaterialTheme.colorScheme.onBackground
                    ),
                    contentPadding = PaddingValues(horizontal = 14.dp, vertical = 6.dp)
                ) {
                    Text("همه محصولات", style = MaterialTheme.typography.labelMedium)
                }
            }
        }

        item {
            LazyRow(
                horizontalArrangement = Arrangement.spacedBy(12.dp),
                contentPadding = PaddingValues(bottom = 4.dp),
                modifier = Modifier.testTag("home_featured_products_row")
            ) {
                items(featuredProducts, key = { "featured_${it.id}" }) { prod ->
                    val stock = inventoryMap[prod.id] ?: prod.defaultStock
                    Box(modifier = Modifier.width(310.dp)) {
                        ProductCard(
                            product = prod,
                            stockCount = stock,
                            isFavorite = prod.id in favoriteIds,
                            onOpenDetail = { onOpenProductDetail(prod) },
                            onAddToCart = { onAddToCart(prod) },
                            onToggleFavorite = { onToggleFavorite(prod.id) }
                        )
                    }
                }
            }
        }

        // 8. Best Sellers Strip
        item {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Text(
                    text = "پرفروش‌ترین سری L3",
                    style = MaterialTheme.typography.titleLarge,
                    color = MaterialTheme.colorScheme.onBackground
                )
                Button(
                    onClick = onOpenStore,
                    shape = CircleShape,
                    colors = ButtonDefaults.buttonColors(
                        containerColor = ext.mutedSurface,
                        contentColor = MaterialTheme.colorScheme.onBackground
                    ),
                    contentPadding = PaddingValues(horizontal = 14.dp, vertical = 6.dp)
                ) {
                    Text("مشاهده همه", style = MaterialTheme.typography.labelMedium)
                }
            }
        }

        item {
            LazyRow(
                horizontalArrangement = Arrangement.spacedBy(12.dp),
                contentPadding = PaddingValues(bottom = 12.dp),
                modifier = Modifier.testTag("home_bestsellers_row")
            ) {
                items(bestSellers, key = { it.id }) { prod ->
                    val stock = inventoryMap[prod.id] ?: prod.defaultStock
                    Box(modifier = Modifier.width(310.dp)) {
                        ProductCard(
                            product = prod,
                            stockCount = stock,
                            isFavorite = prod.id in favoriteIds,
                            onOpenDetail = { onOpenProductDetail(prod) },
                            onAddToCart = { onAddToCart(prod) },
                            onToggleFavorite = { onToggleFavorite(prod.id) }
                        )
                    }
                }
            }
        }
    }
}
