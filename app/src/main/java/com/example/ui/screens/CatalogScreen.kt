package com.example.ui.screens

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
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.LazyRow
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.CompareArrows
import androidx.compose.material.icons.automirrored.filled.Sort
import androidx.compose.material.icons.filled.Add
import androidx.compose.material.icons.filled.Bolt
import androidx.compose.material.icons.filled.Close
import androidx.compose.material.icons.filled.CompareArrows
import androidx.compose.material.icons.filled.LocationOn
import androidx.compose.material.icons.filled.Remove
import androidx.compose.material.icons.filled.Search
import androidx.compose.material.icons.filled.ShoppingCart
import androidx.compose.material.icons.filled.Sort
import androidx.compose.material.icons.filled.Star
import androidx.compose.material3.Badge
import androidx.compose.material3.BadgedBox
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.DropdownMenu
import androidx.compose.material3.DropdownMenuItem
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.HorizontalDivider
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.ModalBottomSheet
import androidx.compose.material3.OutlinedButton
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Surface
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
import com.example.model.AddressDoc
import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryCategory
import com.example.model.BatteryPricing
import com.example.model.BatteryProduct
import com.example.model.CartItemDoc
import com.example.model.DeliveryMethod
import com.example.model.PaymentMethod
import com.example.model.ProductReviewDoc
import com.example.model.ProductSortOption
import com.example.ui.components.BatteryAmperCalculatorCard
import com.example.ui.components.CategoryPillChip
import com.example.ui.components.FernlyCard
import com.example.ui.components.ProductCard
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText
import com.example.ui.viewmodel.CatalogFilterState

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun CatalogScreen(
    selectedBranch: String,
    filterState: CatalogFilterState,
    products: List<BatteryProduct>,
    favoriteIds: Set<String>,
    inventoryMap: Map<String, Int>,
    cartItems: List<CartItemDoc>,
    appliedPromoCode: String,
    appliedPromoPercent: Int,
    addresses: List<AddressDoc>,
    reviews: List<ProductReviewDoc>,
    onSelectBranch: (String) -> Unit,
    onSearchChange: (String) -> Unit,
    onSelectCategory: (BatteryCategory) -> Unit,
    onSelectBrand: (String) -> Unit,
    onSelectSort: (ProductSortOption) -> Unit,
    onToggleInStockOnly: () -> Unit,
    onAddToCart: (BatteryProduct) -> Unit,
    onUpdateCartQty: (String, Int) -> Unit,
    onToggleFavorite: (String) -> Unit,
    onApplyPromoCode: (String) -> Unit,
    onPlaceOrder: (PaymentMethod, DeliveryMethod, String, (String) -> Unit) -> Unit,
    onAddReview: (String, Int, String) -> Unit,
    onOpenAiBatteryAdvisor: () -> Unit
) {
    val ext = LocalBatteryColors.current
    var branchMenuOpen by remember { mutableStateOf(false) }
    var sortMenuOpen by remember { mutableStateOf(false) }
    var selectedProduct by remember { mutableStateOf<BatteryProduct?>(null) }
    var compareProduct by remember { mutableStateOf<BatteryProduct?>(null) }
    var showCartSheet by remember { mutableStateOf(false) }

    val cartTotalCount = cartItems.sumOf { it.qty.toInt() }

    Column(
        modifier = Modifier
            .fillMaxSize()
            .background(MaterialTheme.colorScheme.background)
    ) {
        // Top Branch Selector + Cart Header (ref5 inspired)
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(horizontal = 16.dp, vertical = 12.dp),
            horizontalArrangement = Arrangement.SpaceBetween,
            verticalAlignment = Alignment.CenterVertically
        ) {
            Box(modifier = Modifier.weight(1f)) {
                Surface(
                    shape = CircleShape,
                    color = MaterialTheme.colorScheme.surface,
                    border = BorderStroke(1.dp, ext.cardBorder),
                    modifier = Modifier
                        .defaultMinSize(minHeight = 48.dp)
                        .clickable { branchMenuOpen = true }
                ) {
                    Row(
                        modifier = Modifier.padding(horizontal = 14.dp, vertical = 10.dp),
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(8.dp)
                    ) {
                        Icon(
                            imageVector = Icons.Filled.LocationOn,
                            contentDescription = "انتخاب شعبه",
                            tint = ext.phosphorOnLight,
                            modifier = Modifier.size(18.dp)
                        )
                        Text(
                            text = selectedBranch,
                            style = MaterialTheme.typography.labelLarge,
                            color = MaterialTheme.colorScheme.onSurface,
                            maxLines = 1,
                            overflow = TextOverflow.Ellipsis
                        )
                    }
                }
                DropdownMenu(
                    expanded = branchMenuOpen,
                    onDismissRequest = { branchMenuOpen = false }
                ) {
                    BatteryCatalogSeed.branches.forEach { branch ->
                        DropdownMenuItem(
                            text = { Text(branch) },
                            onClick = {
                                onSelectBranch(branch)
                                branchMenuOpen = false
                            }
                        )
                    }
                }
            }

            Spacer(Modifier.width(10.dp))

            IconButton(
                onClick = { showCartSheet = true },
                modifier = Modifier
                    .size(48.dp)
                    .clip(CircleShape)
                    .background(if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary)
                    .testTag("open_cart_button")
            ) {
                BadgedBox(
                    badge = {
                        if (cartTotalCount > 0) {
                            Badge(
                                containerColor = if (ext.isDark) Color.Black else PhosphorGreen,
                                contentColor = if (ext.isDark) PhosphorGreen else PhosphorGreenDarkText
                            ) {
                                Text(BatteryPricing.toPersianDigits(cartTotalCount.toString()))
                            }
                        }
                    }
                ) {
                    Icon(
                        imageVector = Icons.Filled.ShoppingCart,
                        contentDescription = "سبد خرید",
                        tint = if (ext.isDark) PhosphorGreenDarkText else Color.White
                    )
                }
            }
        }

        // Action Bar: Sort, In-Stock, and AI Battery Advisor (ref5 inspired)
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(horizontal = 16.dp),
            horizontalArrangement = Arrangement.spacedBy(8.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            Box {
                OutlinedButton(
                    onClick = { sortMenuOpen = true },
                    shape = CircleShape,
                    contentPadding = PaddingValues(horizontal = 14.dp, vertical = 8.dp),
                    modifier = Modifier.defaultMinSize(minHeight = 44.dp)
                ) {
                    Icon(Icons.AutoMirrored.Filled.Sort, contentDescription = null, modifier = Modifier.size(16.dp))
                    Spacer(Modifier.width(6.dp))
                    Text(filterState.sortOption.persianTitle, style = MaterialTheme.typography.labelMedium)
                }
                DropdownMenu(expanded = sortMenuOpen, onDismissRequest = { sortMenuOpen = false }) {
                    ProductSortOption.entries.forEach { option ->
                        DropdownMenuItem(
                            text = { Text(option.persianTitle) },
                            onClick = {
                                onSelectSort(option)
                                sortMenuOpen = false
                            }
                        )
                    }
                }
            }

            CategoryPillChip(
                label = "فقط موجود",
                selected = filterState.inStockOnly,
                onClick = onToggleInStockOnly
            )

            Spacer(Modifier.weight(1f))

            Button(
                onClick = onOpenAiBatteryAdvisor,
                shape = CircleShape,
                colors = ButtonDefaults.buttonColors(
                    containerColor = PhosphorGreen.copy(alpha = 0.18f),
                    contentColor = ext.phosphorOnLight
                ),
                contentPadding = PaddingValues(horizontal = 12.dp, vertical = 8.dp),
                modifier = Modifier
                    .defaultMinSize(minHeight = 44.dp)
                    .testTag("ai_battery_guide_button")
            ) {
                Icon(Icons.Filled.Bolt, contentDescription = null, modifier = Modifier.size(16.dp))
                Spacer(Modifier.width(4.dp))
                Text("مشاور سریع", style = MaterialTheme.typography.labelMedium, fontWeight = FontWeight.Bold)
            }
        }

        Spacer(Modifier.height(10.dp))

        // Search Bar
        OutlinedTextField(
            value = filterState.searchQuery,
            onValueChange = onSearchChange,
            placeholder = { Text("جستجوی باتری L3 شرکت باتری نیرومند (مثلاً ۶۶ آمپر)...") },
            leadingIcon = { Icon(Icons.Filled.Search, contentDescription = null) },
            trailingIcon = {
                if (filterState.searchQuery.isNotEmpty()) {
                    IconButton(onClick = { onSearchChange("") }) {
                        Icon(Icons.Filled.Close, contentDescription = "پاک کردن جستجو")
                    }
                }
            },
            singleLine = true,
            shape = RoundedCornerShape(14.dp),
            modifier = Modifier
                .fillMaxWidth()
                .padding(horizontal = 16.dp)
                .testTag("catalog_search_input")
        )

        Spacer(Modifier.height(10.dp))

        // L3 Capacity Filter Row
        LazyRow(
            contentPadding = PaddingValues(horizontal = 16.dp),
            horizontalArrangement = Arrangement.spacedBy(8.dp)
        ) {
            items(BatteryCategory.entries) { category ->
                CategoryPillChip(
                    label = category.persianTitle,
                    selected = filterState.selectedCategory == category,
                    onClick = { onSelectCategory(category) }
                )
            }
        }

        Spacer(Modifier.height(10.dp))

        // Product List
        if (products.isEmpty()) {
            Box(
                modifier = Modifier
                    .fillMaxSize()
                    .padding(32.dp),
                contentAlignment = Alignment.Center
            ) {
                FernlyCard {
                    Column(
                        horizontalAlignment = Alignment.CenterHorizontally,
                        verticalArrangement = Arrangement.spacedBy(8.dp),
                        modifier = Modifier.fillMaxWidth()
                    ) {
                        Text("محصولی با این فیلتر یافت نشد", style = MaterialTheme.typography.titleMedium)
                        Text(
                            "فیلتر برند یا دسته‌بندی را تغییر دهید یا از راهنمای هوشمند باتری استفاده کنید.",
                            style = MaterialTheme.typography.bodyMedium,
                            color = ext.mutedText
                        )
                    }
                }
            }
        } else {
            LazyColumn(
                contentPadding = PaddingValues(horizontal = 16.dp, vertical = 8.dp),
                verticalArrangement = Arrangement.spacedBy(12.dp),
                modifier = Modifier.fillMaxSize()
            ) {
                item(key = "catalog_amper_calculator") {
                    BatteryAmperCalculatorCard(
                        initiallyExpanded = false,
                        onAddRecommendedToCart = onAddToCart,
                        onAskAdvisor = { _, _ -> onOpenAiBatteryAdvisor() }
                    )
                }
                items(products, key = { it.id }) { prod ->
                    val stock = inventoryMap[prod.id] ?: prod.defaultStock
                    ProductCard(
                        product = prod,
                        stockCount = stock,
                        isFavorite = prod.id in favoriteIds,
                        onOpenDetail = { selectedProduct = prod },
                        onAddToCart = { onAddToCart(prod) },
                        onToggleFavorite = { onToggleFavorite(prod.id) }
                    )
                }
            }
        }
    }

    // Product Detail Sheet
    selectedProduct?.let { product ->
        val prodReviews = reviews.filter { it.productId == product.id }
        val stock = inventoryMap[product.id] ?: product.defaultStock
        ProductDetailSheet(
            product = product,
            stockCount = stock,
            compareProduct = compareProduct,
            reviews = prodReviews,
            onDismiss = { selectedProduct = null },
            onAddToCart = { onAddToCart(product) },
            onSelectForCompare = {
                compareProduct = if (compareProduct?.id == product.id) null else product
            },
            onAddReview = { rating, comment -> onAddReview(product.id, rating, comment) }
        )
    }

    // Cart & Checkout Sheet
    if (showCartSheet) {
        CartCheckoutSheet(
            cartItems = cartItems,
            appliedPromoCode = appliedPromoCode,
            appliedPromoPercent = appliedPromoPercent,
            addresses = addresses,
            defaultBranch = selectedBranch,
            onDismiss = { showCartSheet = false },
            onUpdateQty = onUpdateCartQty,
            onApplyPromo = onApplyPromoCode,
            onPlaceOrder = { payment, delivery, addr ->
                onPlaceOrder(payment, delivery, addr) {
                    showCartSheet = false
                }
            }
        )
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
private fun ProductDetailSheet(
    product: BatteryProduct,
    stockCount: Int,
    compareProduct: BatteryProduct?,
    reviews: List<ProductReviewDoc>,
    onDismiss: () -> Unit,
    onAddToCart: () -> Unit,
    onSelectForCompare: () -> Unit,
    onAddReview: (Int, String) -> Unit
) {
    val ext = LocalBatteryColors.current
    var newComment by remember { mutableStateOf("") }
    var newRating by remember { mutableIntStateOf(5) }
    val finalPrice = BatteryPricing.discountedUnitPrice(product.priceRial, product.discountPercent)

    ModalBottomSheet(onDismissRequest = onDismiss) {
        Column(
            modifier = Modifier
                .fillMaxWidth()
                .verticalScroll(rememberScrollState())
                .padding(horizontal = 20.dp, vertical = 12.dp),
            verticalArrangement = Arrangement.spacedBy(14.dp)
        ) {
            Text(product.name, style = MaterialTheme.typography.headlineMedium, fontWeight = FontWeight.Bold)
            Text(product.description, style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)

            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Column {
                    Text("قیمت نهایی", style = MaterialTheme.typography.labelSmall, color = ext.mutedText)
                    Text(
                        BatteryPricing.formatRial(finalPrice),
                        style = MaterialTheme.typography.titleLarge,
                        fontWeight = FontWeight.Bold,
                        color = ext.phosphorOnLight
                    )
                }
                OutlinedButton(onClick = onSelectForCompare, shape = CircleShape) {
                    Icon(Icons.AutoMirrored.Filled.CompareArrows, contentDescription = null, modifier = Modifier.size(18.dp))
                    Spacer(Modifier.width(6.dp))
                    Text(if (compareProduct?.id == product.id) "حذف از مقایسه" else "انتخاب برای مقایسه")
                }
            }

            if (compareProduct != null && compareProduct.id != product.id) {
                FernlyCard(contentPadding = PaddingValues(14.dp)) {
                    Column(verticalArrangement = Arrangement.spacedBy(6.dp)) {
                        Text("مقایسه سریع با ${compareProduct.name}", style = MaterialTheme.typography.labelLarge, color = ext.phosphorOnLight)
                        Text(
                            "ظرفیت: ${BatteryPricing.toPersianDigits(product.capacityAh.toString())}Ah در برابر ${BatteryPricing.toPersianDigits(compareProduct.capacityAh.toString())}Ah | گارانتی: ${BatteryPricing.toPersianDigits(product.warrantyMonths.toString())} در برابر ${BatteryPricing.toPersianDigits(compareProduct.warrantyMonths.toString())} ماه",
                            style = MaterialTheme.typography.bodyMedium
                        )
                    }
                }
            }

            // Technical Specs
            FernlyCard(contentPadding = PaddingValues(14.dp)) {
                Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("مشخصات فنی", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
                    product.specs.forEach { (k, v) ->
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.SpaceBetween
                        ) {
                            Text(k, style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)
                            Text(v, style = MaterialTheme.typography.bodyMedium, fontWeight = FontWeight.Medium)
                        }
                    }
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween
                    ) {
                        Text("قطب‌گذاری", style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)
                        Text(product.polarity, style = MaterialTheme.typography.bodyMedium, fontWeight = FontWeight.Medium)
                    }
                }
            }

            Button(
                onClick = {
                    onAddToCart()
                    onDismiss()
                },
                enabled = stockCount > 0,
                shape = CircleShape,
                colors = ButtonDefaults.buttonColors(
                    containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                    contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                ),
                modifier = Modifier
                    .fillMaxWidth()
                    .defaultMinSize(minHeight = 52.dp)
            ) {
                Text(if (stockCount > 0) "افزودن به سبد خرید" else "اتمام موجودی")
            }

            HorizontalDivider()

            // Customer Reviews
            Text(
                "دیدگاه خریداران (${BatteryPricing.toPersianDigits((product.reviewsCount + reviews.size).toString())})",
                style = MaterialTheme.typography.titleMedium,
                fontWeight = FontWeight.Bold
            )

            Row(horizontalArrangement = Arrangement.spacedBy(6.dp), verticalAlignment = Alignment.CenterVertically) {
                (1..5).forEach { star ->
                    IconButton(onClick = { newRating = star }, modifier = Modifier.size(36.dp)) {
                        Icon(
                            imageVector = Icons.Filled.Star,
                            contentDescription = "$star ستاره",
                            tint = if (star <= newRating) Color(0xFFF0B45A) else ext.cardBorder
                        )
                    }
                }
            }

            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.spacedBy(8.dp),
                verticalAlignment = Alignment.CenterVertically
            ) {
                OutlinedTextField(
                    value = newComment,
                    onValueChange = { newComment = it },
                    placeholder = { Text("تجربه خود از این باتری را بنویسید...") },
                    modifier = Modifier.weight(1f),
                    shape = RoundedCornerShape(12.dp)
                )
                Button(
                    onClick = {
                        if (newComment.isNotBlank()) {
                            onAddReview(newRating, newComment)
                            newComment = ""
                        }
                    },
                    shape = CircleShape
                ) {
                    Text("ثبت")
                }
            }

            reviews.forEach { rev ->
                FernlyCard(contentPadding = PaddingValues(12.dp)) {
                    Column(verticalArrangement = Arrangement.spacedBy(4.dp)) {
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.SpaceBetween
                        ) {
                            Text(rev.authorName, style = MaterialTheme.typography.labelLarge)
                            Text("★ ${BatteryPricing.toPersianDigits(rev.rating.toString())}", color = Color(0xFFF0B45A))
                        }
                        Text(rev.comment, style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)
                    }
                }
            }
            Spacer(Modifier.height(24.dp))
        }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
private fun CartCheckoutSheet(
    cartItems: List<CartItemDoc>,
    appliedPromoCode: String,
    appliedPromoPercent: Int,
    addresses: List<AddressDoc>,
    defaultBranch: String,
    onDismiss: () -> Unit,
    onUpdateQty: (String, Int) -> Unit,
    onApplyPromo: (String) -> Unit,
    onPlaceOrder: (PaymentMethod, DeliveryMethod, String) -> Unit
) {
    val ext = LocalBatteryColors.current
    var promoInput by remember { mutableStateOf(appliedPromoCode) }
    var selectedDelivery by remember { mutableStateOf(DeliveryMethod.EXPRESS_INSTALL) }
    var selectedPayment by remember { mutableStateOf(PaymentMethod.ONLINE_GATEWAY) }
    var selectedAddress by remember {
        mutableStateOf(addresses.firstOrNull()?.fullAddress ?: defaultBranch)
    }

    val totals = BatteryPricing.calculateCartTotals(
        items = cartItems,
        promoPercent = appliedPromoPercent,
        deliveryFeeRial = selectedDelivery.feeRial
    )

    ModalBottomSheet(onDismissRequest = onDismiss) {
        Column(
            modifier = Modifier
                .fillMaxWidth()
                .verticalScroll(rememberScrollState())
                .padding(horizontal = 20.dp, vertical = 12.dp),
            verticalArrangement = Arrangement.spacedBy(14.dp)
        ) {
            Text("سبد خرید و تسویه حساب", style = MaterialTheme.typography.headlineMedium, fontWeight = FontWeight.Bold)

            if (cartItems.isEmpty()) {
                FernlyCard {
                    Text(
                        "سبد خرید شما در حال حاضر خالی است. از فروشگاه باتری مورد نظر خود را اضافه کنید.",
                        style = MaterialTheme.typography.bodyMedium,
                        color = ext.mutedText
                    )
                }
            } else {
                cartItems.forEach { item ->
                    val unitAfterDiscount = BatteryPricing.discountedUnitPrice(
                        item.unitPrice,
                        item.discountPercent.toInt()
                    )
                    FernlyCard(contentPadding = PaddingValues(14.dp)) {
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.SpaceBetween,
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Column(modifier = Modifier.weight(1f)) {
                                Text(item.productName, style = MaterialTheme.typography.labelLarge, maxLines = 2)
                                Text(
                                    BatteryPricing.formatRial(unitAfterDiscount * item.qty),
                                    style = MaterialTheme.typography.bodyMedium,
                                    color = ext.phosphorOnLight,
                                    fontWeight = FontWeight.Bold
                                )
                            }
                            Row(verticalAlignment = Alignment.CenterVertically) {
                                IconButton(
                                    onClick = { onUpdateQty(item.productId, item.qty.toInt() - 1) },
                                    modifier = Modifier.size(40.dp)
                                ) {
                                    Icon(Icons.Filled.Remove, contentDescription = "کاهش تعداد")
                                }
                                Text(
                                    BatteryPricing.toPersianDigits(item.qty.toString()),
                                    style = MaterialTheme.typography.titleMedium,
                                    modifier = Modifier.padding(horizontal = 6.dp)
                                )
                                IconButton(
                                    onClick = { onUpdateQty(item.productId, item.qty.toInt() + 1) },
                                    modifier = Modifier.size(40.dp)
                                ) {
                                    Icon(Icons.Filled.Add, contentDescription = "افزایش تعداد")
                                }
                            }
                        }
                    }
                }

                // Promo Code
                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.spacedBy(8.dp),
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    OutlinedTextField(
                        value = promoInput,
                        onValueChange = { promoInput = it },
                        label = { Text("کد تخفیف (مثلاً NIROO15 یا L3PRO20)") },
                        singleLine = true,
                        modifier = Modifier.weight(1f),
                        shape = RoundedCornerShape(12.dp)
                    )
                    Button(
                        onClick = { onApplyPromo(promoInput) },
                        shape = CircleShape,
                        modifier = Modifier.defaultMinSize(minHeight = 48.dp)
                    ) {
                        Text("اعمال")
                    }
                }

                // Delivery Method
                Text("روش تحویل و نصب", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
                DeliveryMethod.entries.forEach { method ->
                    CategoryPillChip(
                        label = method.persianTitle,
                        selected = selectedDelivery == method,
                        onClick = { selectedDelivery = method },
                        modifier = Modifier.fillMaxWidth()
                    )
                }

                // Payment Method
                Text("روش پرداخت", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
                PaymentMethod.entries.forEach { method ->
                    CategoryPillChip(
                        label = method.persianTitle,
                        selected = selectedPayment == method,
                        onClick = { selectedPayment = method },
                        modifier = Modifier.fillMaxWidth()
                    )
                }

                // Address Input
                OutlinedTextField(
                    value = selectedAddress,
                    onValueChange = { selectedAddress = it },
                    label = { Text("آدرس دقیق تحویل / نصب") },
                    modifier = Modifier.fillMaxWidth(),
                    shape = RoundedCornerShape(12.dp)
                )

                // Order Totals Summary
                FernlyCard(contentPadding = PaddingValues(16.dp)) {
                    Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                        SummaryRow("جمع کالاها", BatteryPricing.formatRial(totals.subtotalRial))
                        if (totals.promoDiscountRial > 0) {
                            SummaryRow("تخفیف کد (${appliedPromoCode})", "- ${BatteryPricing.formatRial(totals.promoDiscountRial)}")
                        }
                        SummaryRow("هزینه ارسال و نصب", if (totals.deliveryFeeRial == 0L) "رایگان" else BatteryPricing.formatRial(totals.deliveryFeeRial))
                        HorizontalDivider()
                        SummaryRow("مبلغ قابل پرداخت", BatteryPricing.formatRial(totals.finalTotalRial), highlight = true)
                    }
                }

                Button(
                    onClick = { onPlaceOrder(selectedPayment, selectedDelivery, selectedAddress) },
                    shape = CircleShape,
                    colors = ButtonDefaults.buttonColors(
                        containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                        contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                    ),
                    modifier = Modifier
                        .fillMaxWidth()
                        .defaultMinSize(minHeight = 54.dp)
                        .testTag("confirm_order_button")
                ) {
                    Text("تأیید و ثبت نهایی سفارش", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold)
                }
            }
            Spacer(Modifier.height(24.dp))
        }
    }
}

@Composable
private fun SummaryRow(label: String, value: String, highlight: Boolean = false) {
    val ext = LocalBatteryColors.current
    Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
        Text(label, style = MaterialTheme.typography.bodyMedium, color = if (highlight) MaterialTheme.colorScheme.onSurface else ext.mutedText)
        Text(
            value,
            style = if (highlight) MaterialTheme.typography.titleMedium else MaterialTheme.typography.bodyMedium,
            fontWeight = if (highlight) FontWeight.Bold else FontWeight.Medium,
            color = if (highlight) ext.phosphorOnLight else MaterialTheme.colorScheme.onSurface
        )
    }
}
