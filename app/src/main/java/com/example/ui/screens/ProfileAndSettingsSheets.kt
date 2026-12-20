package com.example.ui.screens

import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.defaultMinSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.Logout
import androidx.compose.material.icons.filled.AccountBalanceWallet
import androidx.compose.material.icons.filled.Badge
import androidx.compose.material.icons.filled.Campaign
import androidx.compose.material.icons.filled.CardGiftcard
import androidx.compose.material.icons.filled.Favorite
import androidx.compose.material.icons.filled.LocationOn
import androidx.compose.material.icons.filled.PhoneAndroid
import androidx.compose.material.icons.filled.VerifiedUser
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.HorizontalDivider
import androidx.compose.material3.Icon
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.ModalBottomSheet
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
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.testTag
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.unit.dp
import com.example.model.AddressDoc
import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryPricing
import com.example.model.BatteryProduct
import com.example.model.IranianIdentityValidator
import com.example.model.UserProfileDoc
import com.example.ui.components.FernlyCard
import com.example.ui.components.PillSegmentedControl
import com.example.ui.components.ProductCard
import com.example.ui.theme.AppThemeMode
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun ProfileAndSettingsSheet(
    profile: UserProfileDoc?,
    themeMode: AppThemeMode,
    addresses: List<AddressDoc>,
    favoriteProducts: List<BatteryProduct>,
    inventoryMap: Map<String, Int>,
    onSelectThemeMode: (AppThemeMode) -> Unit,
    onSaveIdentity: (String, String, String) -> Unit,
    onAddAddress: (String, String, String, String, String) -> Unit,
    onAddToCart: (BatteryProduct) -> Unit,
    onToggleFavorite: (String) -> Unit,
    onSignOut: () -> Unit,
    onDismiss: () -> Unit
) {
    val ext = LocalBatteryColors.current
    var showAddAddress by remember { mutableStateOf(false) }
    var addrTitle by remember { mutableStateOf("") }
    var addrCity by remember { mutableStateOf("") }
    var addrFull by remember { mutableStateOf("") }
    var addrPhone by remember { mutableStateOf("") }

    var editingIdentity by remember { mutableStateOf(false) }
    var editName by remember(profile?.displayName) { mutableStateOf(profile?.displayName.orEmpty()) }
    var editMobile by remember(profile?.mobileNumber) { mutableStateOf(profile?.mobileNumber.orEmpty()) }
    var editNationalId by remember(profile?.nationalId) { mutableStateOf(profile?.nationalId.orEmpty()) }
    var identityError by remember { mutableStateOf<String?>(null) }

    ModalBottomSheet(onDismissRequest = onDismiss) {
        Column(
            modifier = Modifier
                .fillMaxWidth()
                .verticalScroll(rememberScrollState())
                .padding(horizontal = 20.dp, vertical = 12.dp),
            verticalArrangement = Arrangement.spacedBy(14.dp)
        ) {
            Text("پروفایل، باشگاه مشتریان و تنظیمات", style = MaterialTheme.typography.headlineMedium, fontWeight = FontWeight.Bold)

            // Loyalty & Wallet Card + Identity Info
            FernlyCard(contentPadding = PaddingValues(16.dp)) {
                Column(verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween,
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        Column(modifier = Modifier.weight(1f)) {
                            Text(
                                profile?.displayName ?: "کاربر باتری نیرومند",
                                style = MaterialTheme.typography.titleLarge,
                                fontWeight = FontWeight.Bold
                            )
                            profile?.email?.takeIf { it.isNotBlank() }?.let { email ->
                                Text(email, style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)
                            }
                        }
                        OutlinedButton(
                            onClick = { editingIdentity = !editingIdentity },
                            shape = CircleShape
                        ) {
                            Text(if (editingIdentity) "بستن" else "ویرایش هویت")
                        }
                    }

                    if (!profile?.mobileNumber.isNullOrBlank() || !profile?.nationalId.isNullOrBlank()) {
                        Surface(
                            modifier = Modifier.fillMaxWidth(),
                            shape = RoundedCornerShape(14.dp),
                            color = ext.mutedSurface
                        ) {
                            Column(
                                modifier = Modifier.padding(12.dp),
                                verticalArrangement = Arrangement.spacedBy(4.dp)
                            ) {
                                Row(
                                    verticalAlignment = Alignment.CenterVertically,
                                    horizontalArrangement = Arrangement.spacedBy(6.dp)
                                ) {
                                    Icon(Icons.Filled.VerifiedUser, contentDescription = null, tint = ext.phosphorOnLight)
                                    Text(
                                        "اطلاعات هویتی ذخیره‌شده",
                                        style = MaterialTheme.typography.labelMedium,
                                        fontWeight = FontWeight.Bold,
                                        color = ext.phosphorOnLight
                                    )
                                }
                                Text(
                                    "شماره موبایل: ${BatteryPricing.toPersianDigits(profile.mobileNumber.ifBlank { "ثبت‌نشده" })}",
                                    style = MaterialTheme.typography.bodyMedium
                                )
                                Text(
                                    "کد ملی: ${BatteryPricing.toPersianDigits(profile.nationalId.ifBlank { "ثبت‌نشده" })}",
                                    style = MaterialTheme.typography.bodyMedium
                                )
                            }
                        }
                    }

                    if (editingIdentity) {
                        OutlinedTextField(
                            value = editName,
                            onValueChange = { editName = it },
                            label = { Text("نام و نام خانوادگی") },
                            singleLine = true,
                            modifier = Modifier.fillMaxWidth(),
                            shape = RoundedCornerShape(12.dp)
                        )
                        OutlinedTextField(
                            value = editMobile,
                            onValueChange = {
                                editMobile = IranianIdentityValidator.normalizeDigits(it).take(11)
                                identityError = null
                            },
                            label = { Text("شماره موبایل") },
                            leadingIcon = { Icon(Icons.Filled.PhoneAndroid, contentDescription = null) },
                            keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Phone),
                            singleLine = true,
                            modifier = Modifier.fillMaxWidth(),
                            shape = RoundedCornerShape(12.dp)
                        )
                        OutlinedTextField(
                            value = editNationalId,
                            onValueChange = {
                                editNationalId = IranianIdentityValidator.normalizeDigits(it).take(10)
                                identityError = null
                            },
                            label = { Text("کد ملی") },
                            leadingIcon = { Icon(Icons.Filled.Badge, contentDescription = null) },
                            keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Number),
                            singleLine = true,
                            modifier = Modifier.fillMaxWidth(),
                            shape = RoundedCornerShape(12.dp)
                        )
                        if (identityError != null) {
                            Text(
                                identityError.orEmpty(),
                                style = MaterialTheme.typography.bodySmall,
                                color = MaterialTheme.colorScheme.error
                            )
                        }
                        Button(
                            onClick = {
                                val cleanMobile = IranianIdentityValidator.normalizeDigits(editMobile)
                                val cleanNid = IranianIdentityValidator.normalizeDigits(editNationalId)
                                when {
                                    !IranianIdentityValidator.isValidMobile(cleanMobile) ->
                                        identityError = "شماره موبایل معتبر نیست."
                                    !IranianIdentityValidator.isValidNationalId(cleanNid) ->
                                        identityError = "کد ملی ۱۰ رقمی معتبر نیست."
                                    else -> {
                                        onSaveIdentity(editName.trim(), cleanMobile, cleanNid)
                                        editingIdentity = false
                                    }
                                }
                            },
                            shape = CircleShape,
                            colors = ButtonDefaults.buttonColors(
                                containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                                contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                            ),
                            modifier = Modifier.fillMaxWidth()
                        ) {
                            Text("ذخیره در دیتابیس")
                        }
                    }
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.spacedBy(12.dp)
                    ) {
                        Surface(
                            modifier = Modifier.weight(1f),
                            shape = RoundedCornerShape(14.dp),
                            color = ext.mutedSurface
                        ) {
                            Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(4.dp)) {
                                Icon(Icons.Filled.CardGiftcard, contentDescription = null, tint = ext.phosphorOnLight)
                                Text("امتیاز باشگاه", style = MaterialTheme.typography.labelSmall, color = ext.mutedText)
                                Text(
                                    BatteryPricing.toPersianDigits((profile?.loyaltyPoints ?: 0L).toString()),
                                    style = MaterialTheme.typography.titleMedium,
                                    fontWeight = FontWeight.Bold
                                )
                            }
                        }
                        Surface(
                            modifier = Modifier.weight(1f),
                            shape = RoundedCornerShape(14.dp),
                            color = ext.mutedSurface
                        ) {
                            Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(4.dp)) {
                                Icon(Icons.Filled.AccountBalanceWallet, contentDescription = null, tint = ext.phosphorOnLight)
                                Text("کیف پول", style = MaterialTheme.typography.labelSmall, color = ext.mutedText)
                                Text(
                                    BatteryPricing.formatRial(profile?.walletBalance ?: 0L),
                                    style = MaterialTheme.typography.labelLarge,
                                    fontWeight = FontWeight.Bold
                                )
                            }
                        }
                    }
                }
            }

            // Theme Toggle
            Text("پوسته نمایش", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
            PillSegmentedControl(
                items = AppThemeMode.entries,
                selectedItem = themeMode,
                labelProvider = { it.persianLabel },
                onSelect = onSelectThemeMode
            )

            // Addresses
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Text("آدرس‌های ذخیره‌شده", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
                OutlinedButton(onClick = { showAddAddress = !showAddAddress }, shape = CircleShape) {
                    Text(if (showAddAddress) "بستن" else "افزودن آدرس")
                }
            }

            if (showAddAddress) {
                FernlyCard(contentPadding = PaddingValues(14.dp)) {
                    Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = addrTitle, onValueChange = { addrTitle = it }, label = { Text("عنوان (مثلاً تعمیرگاه مرکزی)") }, singleLine = true, modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp))
                        OutlinedTextField(value = addrCity, onValueChange = { addrCity = it }, label = { Text("شهر") }, singleLine = true, modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp))
                        OutlinedTextField(value = addrFull, onValueChange = { addrFull = it }, label = { Text("نشانی کامل") }, modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp))
                        OutlinedTextField(value = addrPhone, onValueChange = { addrPhone = it }, label = { Text("شماره تماس") }, singleLine = true, modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp))
                        Button(
                            onClick = {
                                if (addrTitle.isNotBlank() && addrCity.isNotBlank() && addrFull.length >= 3 && addrPhone.length >= 5) {
                                    onAddAddress(addrTitle, addrCity, addrFull, addrPhone, "")
                                    addrTitle = ""; addrCity = ""; addrFull = ""; addrPhone = ""
                                    showAddAddress = false
                                }
                            },
                            shape = CircleShape,
                            modifier = Modifier.fillMaxWidth()
                        ) {
                            Text("ذخیره آدرس")
                        }
                    }
                }
            }

            addresses.forEach { addr ->
                FernlyCard(contentPadding = PaddingValues(12.dp)) {
                    Row(verticalAlignment = Alignment.CenterVertically, horizontalArrangement = Arrangement.spacedBy(10.dp)) {
                        Icon(Icons.Filled.LocationOn, contentDescription = null, tint = ext.phosphorOnLight)
                        Column {
                            Text("${addr.title} (${addr.city})", style = MaterialTheme.typography.labelLarge)
                            Text("${addr.fullAddress} • ${addr.phone}", style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)
                        }
                    }
                }
            }

            // Favorites Section
            Row(verticalAlignment = Alignment.CenterVertically, horizontalArrangement = Arrangement.spacedBy(6.dp)) {
                Icon(Icons.Filled.Favorite, contentDescription = null, tint = ext.phosphorOnLight)
                Text("علاقه‌مندی‌های شما (${BatteryPricing.toPersianDigits(favoriteProducts.size.toString())})", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
            }
            if (favoriteProducts.isEmpty()) {
                Text("محصولی در لیست علاقه‌مندی‌ها نیست.", style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)
            } else {
                favoriteProducts.forEach { prod ->
                    ProductCard(
                        product = prod,
                        stockCount = inventoryMap[prod.id] ?: prod.defaultStock,
                        isFavorite = true,
                        onOpenDetail = {},
                        onAddToCart = { onAddToCart(prod) },
                        onToggleFavorite = { onToggleFavorite(prod.id) }
                    )
                }
            }

            HorizontalDivider()

            OutlinedButton(
                onClick = {
                    onDismiss()
                    onSignOut()
                },
                shape = CircleShape,
                modifier = Modifier
                    .fillMaxWidth()
                    .defaultMinSize(minHeight = 50.dp)
                    .testTag("sign_out_button")
            ) {
                Icon(Icons.AutoMirrored.Filled.Logout, contentDescription = null)
                Spacer(Modifier.width(8.dp))
                Text("خروج از حساب کاربری")
            }
            Spacer(Modifier.height(24.dp))
        }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun NotificationsSheet(
    onApplyPromoCode: (String) -> Unit,
    onDismiss: () -> Unit
) {
    val ext = LocalBatteryColors.current
    ModalBottomSheet(onDismissRequest = onDismiss) {
        Column(
            modifier = Modifier
                .fillMaxWidth()
                .verticalScroll(rememberScrollState())
                .padding(horizontal = 20.dp, vertical = 12.dp),
            verticalArrangement = Arrangement.spacedBy(12.dp)
        ) {
            Text("اعلان‌ها و کمپین‌های بازاریابی", style = MaterialTheme.typography.headlineMedium, fontWeight = FontWeight.Bold)
            BatteryCatalogSeed.notifications.forEach { notif ->
                FernlyCard(contentPadding = PaddingValues(14.dp)) {
                    Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.SpaceBetween,
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Row(horizontalArrangement = Arrangement.spacedBy(8.dp), verticalAlignment = Alignment.CenterVertically) {
                                Icon(Icons.Filled.Campaign, contentDescription = null, tint = ext.phosphorOnLight)
                                Text(notif.title, style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.SemiBold)
                            }
                            Text(notif.timeLabel, style = MaterialTheme.typography.labelSmall, color = ext.mutedText)
                        }
                        Text(notif.body, style = MaterialTheme.typography.bodyMedium, color = ext.mutedText)
                        if (!notif.promoCode.isNullOrBlank()) {
                            Button(
                                onClick = {
                                    onApplyPromoCode(notif.promoCode)
                                    onDismiss()
                                },
                                shape = CircleShape,
                                colors = ButtonDefaults.buttonColors(
                                    containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                                    contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                                )
                            ) {
                                Text("اعمال کد ${notif.promoCode}")
                            }
                        }
                    }
                }
            }
            Spacer(Modifier.height(24.dp))
        }
    }
}
