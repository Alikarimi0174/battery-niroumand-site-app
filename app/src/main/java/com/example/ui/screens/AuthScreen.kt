package com.example.ui.screens

import androidx.compose.animation.AnimatedVisibility
import androidx.compose.animation.core.RepeatMode
import androidx.compose.animation.core.animateFloat
import androidx.compose.animation.core.infiniteRepeatable
import androidx.compose.animation.core.rememberInfiniteTransition
import androidx.compose.animation.core.tween
import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.Image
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
import androidx.compose.foundation.layout.navigationBarsPadding
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.statusBarsPadding
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.pager.HorizontalPager
import androidx.compose.foundation.pager.rememberPagerState
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.AutoAwesome
import androidx.compose.material.icons.filled.Badge
import androidx.compose.material.icons.filled.BatteryChargingFull
import androidx.compose.material.icons.filled.Bolt
import androidx.compose.material.icons.filled.DarkMode
import androidx.compose.material.icons.filled.Dashboard
import androidx.compose.material.icons.filled.LightMode
import androidx.compose.material.icons.filled.Person
import androidx.compose.material.icons.filled.PhoneAndroid
import androidx.compose.material.icons.filled.VerifiedUser
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.Icon
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Surface
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.draw.drawBehind
import androidx.compose.ui.graphics.Brush
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.vector.ImageVector
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.platform.testTag
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.text.style.TextAlign
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.example.R
import com.example.data.local.BatteryDatabase
import com.example.data.repository.BatteryLocalRepository
import com.example.model.IdentityAuthMode
import com.example.model.IranianIdentityValidator
import com.example.ui.components.FernlyCard
import com.example.ui.components.PillSegmentedControl
import com.example.ui.theme.AppThemeMode
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText
import kotlinx.coroutines.launch

private data class OnboardingSlide(
    val title: String,
    val subtitle: String,
    val badge: String,
    val icon: ImageVector
)

private val onboardingSlides = listOf(
    OnboardingSlide(
        title = "باتری‌های سری L3 شرکت باتری نیرومند",
        subtitle = "موجودی کامل ظرفیت‌های ۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر با گارانتی معتبر و نصب در شعب گنبد و کلاله.",
        badge = "فروشگاه تخصصی",
        icon = Icons.Filled.BatteryChargingFull
    ),
    OnboardingSlide(
        title = "مشاور سریع انتخاب باتری",
        subtitle = "مدل خودروی خود را وارد کنید تا دستیار مشاوره سریع مناسب‌ترین ظرفیت سری L3 را پیشنهاد دهد.",
        badge = "مشاور سریع",
        icon = Icons.Filled.AutoAwesome
    ),
    OnboardingSlide(
        title = "داشبورد فروش و موجودی شعب",
        subtitle = "پایش لحظه‌ای موجودی گنبد و کلاله، پیگیری سفارش‌ها، کمپین‌های تخفیف و خدمات پس از فروش.",
        badge = "پنل مدیریت",
        icon = Icons.Filled.Dashboard
    )
)

@Composable
fun AuthScreen(
    themeMode: AppThemeMode,
    onSelectThemeMode: (AppThemeMode) -> Unit,
    onAuthSuccess: (userId: String) -> Unit
) {
    val context = LocalContext.current
    val scope = rememberCoroutineScope()
    val repository = remember(context) {
        BatteryLocalRepository(BatteryDatabase.getInstance(context))
    }
    val ext = LocalBatteryColors.current

    var authMode by remember { mutableStateOf(IdentityAuthMode.REGISTER) }
    var fullName by remember { mutableStateOf("") }
    var mobileNumber by remember { mutableStateOf("") }
    var nationalId by remember { mutableStateOf("") }
    var isLoading by remember { mutableStateOf(false) }
    var errorMessage by remember { mutableStateOf<String?>(null) }

    val pagerState = rememberPagerState(pageCount = { onboardingSlides.size })
    val pulseTransition = rememberInfiniteTransition(label = "glow")
    val glowAlpha by pulseTransition.animateFloat(
        initialValue = 0.25f,
        targetValue = 0.55f,
        animationSpec = infiniteRepeatable(
            animation = tween(1600),
            repeatMode = RepeatMode.Reverse
        ),
        label = "glowAlpha"
    )

    Box(
        modifier = Modifier
            .fillMaxSize()
            .background(MaterialTheme.colorScheme.background)
            .statusBarsPadding()
            .navigationBarsPadding()
    ) {
        Column(
            modifier = Modifier
                .fillMaxSize()
                .verticalScroll(rememberScrollState())
                .padding(horizontal = 20.dp, vertical = 14.dp),
            horizontalAlignment = Alignment.CenterHorizontally,
            verticalArrangement = Arrangement.spacedBy(16.dp)
        ) {
            // Top Bar: White/Black Theme Switcher
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.End,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Surface(
                    onClick = {
                        val nextMode = if (ext.isDark) AppThemeMode.LIGHT else AppThemeMode.DARK
                        onSelectThemeMode(nextMode)
                    },
                    shape = CircleShape,
                    color = MaterialTheme.colorScheme.surface,
                    border = BorderStroke(1.dp, ext.cardBorder),
                    modifier = Modifier
                        .defaultMinSize(minHeight = 44.dp)
                        .testTag("auth_theme_toggle_button")
                ) {
                    Row(
                        modifier = Modifier.padding(horizontal = 14.dp, vertical = 8.dp),
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(6.dp)
                    ) {
                        Icon(
                            imageVector = if (ext.isDark) Icons.Filled.LightMode else Icons.Filled.DarkMode,
                            contentDescription = "تغییر تم سفید و مشکی",
                            tint = ext.phosphorOnLight,
                            modifier = Modifier.size(18.dp)
                        )
                        Text(
                            text = if (ext.isDark) "تم سفید" else "تم مشکی",
                            style = MaterialTheme.typography.labelMedium,
                            fontWeight = FontWeight.SemiBold,
                            color = MaterialTheme.colorScheme.onSurface
                        )
                    }
                }
            }

            // Brand Splash Header
            Column(
                horizontalAlignment = Alignment.CenterHorizontally,
                verticalArrangement = Arrangement.spacedBy(10.dp)
            ) {
                Box(
                    modifier = Modifier
                        .size(104.dp)
                        .drawBehind {
                            drawCircle(
                                brush = Brush.radialGradient(
                                    colors = listOf(
                                        PhosphorGreen.copy(alpha = glowAlpha),
                                        Color.Transparent
                                    )
                                ),
                                radius = size.maxDimension * 0.78f
                            )
                        }
                        .clip(RoundedCornerShape(24.dp))
                        .background(Color(0xFF0E120F))
                        .padding(12.dp),
                    contentAlignment = Alignment.Center
                ) {
                    Image(
                        painter = painterResource(id = R.drawable.img_brand_logo),
                        contentDescription = "لوگوی باتری نیرومند",
                        modifier = Modifier.fillMaxSize(),
                        contentScale = ContentScale.Fit
                    )
                }

                Text(
                    text = "باتری نیرومند",
                    style = MaterialTheme.typography.headlineLarge,
                    color = MaterialTheme.colorScheme.onBackground,
                    fontWeight = FontWeight.Black
                )
                Surface(
                    shape = CircleShape,
                    color = PhosphorGreen.copy(alpha = if (ext.isDark) 0.16f else 0.22f),
                    border = BorderStroke(1.2.dp, ext.phosphorOnLight.copy(alpha = 0.5f))
                ) {
                    Row(
                        modifier = Modifier.padding(horizontal = 18.dp, vertical = 8.dp),
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(6.dp)
                    ) {
                        Icon(
                            imageVector = Icons.Filled.Bolt,
                            contentDescription = null,
                            tint = ext.phosphorOnLight,
                            modifier = Modifier.size(19.dp)
                        )
                        Text(
                            text = "اعتماد، قدرت، حرکت",
                            style = MaterialTheme.typography.titleLarge.copy(
                                fontWeight = FontWeight.Black,
                                fontSize = 19.sp
                            ),
                            color = ext.phosphorOnLight,
                            modifier = Modifier.testTag("auth_slogan_text")
                        )
                    }
                }
            }

            // Compact Onboarding Carousel
            Column(
                horizontalAlignment = Alignment.CenterHorizontally,
                verticalArrangement = Arrangement.spacedBy(10.dp)
            ) {
                HorizontalPager(
                    state = pagerState,
                    modifier = Modifier.fillMaxWidth()
                ) { page ->
                    val slide = onboardingSlides[page]
                    FernlyCard(
                        modifier = Modifier
                            .fillMaxWidth()
                            .padding(horizontal = 2.dp),
                        contentPadding = PaddingValues(16.dp)
                    ) {
                        Row(
                            verticalAlignment = Alignment.CenterVertically,
                            horizontalArrangement = Arrangement.spacedBy(12.dp)
                        ) {
                            Box(
                                modifier = Modifier
                                    .size(46.dp)
                                    .clip(CircleShape)
                                    .background(PhosphorGreen.copy(alpha = 0.18f)),
                                contentAlignment = Alignment.Center
                            ) {
                                Icon(
                                    imageVector = slide.icon,
                                    contentDescription = slide.title,
                                    tint = ext.phosphorOnLight,
                                    modifier = Modifier.size(24.dp)
                                )
                            }
                            Column(
                                modifier = Modifier.weight(1f),
                                verticalArrangement = Arrangement.spacedBy(4.dp)
                            ) {
                                Text(
                                    text = slide.title,
                                    style = MaterialTheme.typography.titleMedium,
                                    fontWeight = FontWeight.Bold,
                                    color = MaterialTheme.colorScheme.onSurface
                                )
                                Text(
                                    text = slide.subtitle,
                                    style = MaterialTheme.typography.bodySmall,
                                    color = ext.mutedText
                                )
                            }
                        }
                    }
                }

                Row(
                    horizontalArrangement = Arrangement.spacedBy(6.dp),
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    repeat(onboardingSlides.size) { index ->
                        val active = pagerState.currentPage == index
                        Box(
                            modifier = Modifier
                                .height(7.dp)
                                .width(if (active) 22.dp else 7.dp)
                                .clip(CircleShape)
                                .background(if (active) ext.phosphorOnLight else ext.cardBorder)
                        )
                    }
                }
            }

            // Mobile Number + National ID Login / Registration Card (NO Google popup)
            FernlyCard(
                modifier = Modifier.fillMaxWidth(),
                contentPadding = PaddingValues(18.dp)
            ) {
                Column(
                    verticalArrangement = Arrangement.spacedBy(12.dp),
                    horizontalAlignment = Alignment.CenterHorizontally
                ) {
                    Text(
                        text = "ورود و ثبت‌نام با شماره موبایل و کد ملی",
                        style = MaterialTheme.typography.titleMedium,
                        fontWeight = FontWeight.Bold,
                        color = MaterialTheme.colorScheme.onSurface,
                        textAlign = TextAlign.Center
                    )

                    PillSegmentedControl(
                        items = IdentityAuthMode.entries,
                        selectedItem = authMode,
                        labelProvider = { it.persianTitle },
                        onSelect = {
                            authMode = it
                            errorMessage = null
                        }
                    )

                    AnimatedVisibility(visible = authMode == IdentityAuthMode.REGISTER) {
                        OutlinedTextField(
                            value = fullName,
                            onValueChange = {
                                fullName = it
                                errorMessage = null
                            },
                            label = { Text("نام و نام خانوادگی") },
                            placeholder = { Text("مثلاً علی کریمی") },
                            leadingIcon = { Icon(Icons.Filled.Person, contentDescription = null) },
                            singleLine = true,
                            shape = RoundedCornerShape(12.dp),
                            modifier = Modifier
                                .fillMaxWidth()
                                .testTag("auth_full_name_input")
                        )
                    }

                    OutlinedTextField(
                        value = mobileNumber,
                        onValueChange = { input ->
                            mobileNumber = IranianIdentityValidator.normalizeDigits(input).take(11)
                            errorMessage = null
                        },
                        label = { Text("شماره موبایل") },
                        placeholder = { Text("09123456789") },
                        leadingIcon = { Icon(Icons.Filled.PhoneAndroid, contentDescription = null) },
                        keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Phone),
                        singleLine = true,
                        shape = RoundedCornerShape(12.dp),
                        modifier = Modifier
                            .fillMaxWidth()
                            .testTag("auth_mobile_input")
                    )

                    OutlinedTextField(
                        value = nationalId,
                        onValueChange = { input ->
                            nationalId = IranianIdentityValidator.normalizeDigits(input).take(10)
                            errorMessage = null
                        },
                        label = { Text("کد ملی (۱۰ رقمی)") },
                        placeholder = { Text("0012345679") },
                        leadingIcon = { Icon(Icons.Filled.Badge, contentDescription = null) },
                        keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Number),
                        singleLine = true,
                        shape = RoundedCornerShape(12.dp),
                        modifier = Modifier
                            .fillMaxWidth()
                            .testTag("auth_national_id_input")
                    )

                    if (errorMessage != null) {
                        Surface(
                            modifier = Modifier.fillMaxWidth(),
                            shape = RoundedCornerShape(12.dp),
                            color = MaterialTheme.colorScheme.error.copy(alpha = 0.14f),
                            border = BorderStroke(1.dp, MaterialTheme.colorScheme.error.copy(alpha = 0.5f))
                        ) {
                            Text(
                                text = errorMessage.orEmpty(),
                                style = MaterialTheme.typography.bodySmall,
                                color = MaterialTheme.colorScheme.error,
                                modifier = Modifier.padding(12.dp),
                                textAlign = TextAlign.Center
                            )
                        }
                    }

                    Button(
                        onClick = {
                            val cleanMobile = IranianIdentityValidator.normalizeDigits(mobileNumber)
                            val cleanNationalId = IranianIdentityValidator.normalizeDigits(nationalId)
                            val cleanName = fullName.trim()

                            when {
                                authMode == IdentityAuthMode.REGISTER && cleanName.length < 2 -> {
                                    errorMessage = "لطفاً نام و نام خانوادگی خود را وارد کنید."
                                }
                                !IranianIdentityValidator.isValidMobile(cleanMobile) -> {
                                    errorMessage = "شماره موبایل باید ۱۱ رقم و با ۰۹ شروع شود (مثلاً 09123456789)."
                                }
                                !IranianIdentityValidator.isValidNationalId(cleanNationalId) -> {
                                    errorMessage = "کد ملی ۱۰ رقمی واردشده معتبر نیست."
                                }
                                else -> {
                                    errorMessage = null
                                    isLoading = true
                                    scope.launch {
                                        val result = if (authMode == IdentityAuthMode.REGISTER) {
                                            repository.registerWithMobileAndNationalId(
                                                fullName = cleanName,
                                                mobileNumber = cleanMobile,
                                                nationalId = cleanNationalId
                                            )
                                        } else {
                                            repository.loginWithMobileAndNationalId(
                                                mobileNumber = cleanMobile,
                                                nationalId = cleanNationalId
                                            )
                                        }
                                        isLoading = false
                                        result.onSuccess { profile ->
                                            onAuthSuccess(profile.userId)
                                        }.onFailure { err ->
                                            errorMessage = err.localizedMessage ?: "خطا در ورود به حساب"
                                        }
                                    }
                                }
                            }
                        },
                        enabled = !isLoading,
                        shape = CircleShape,
                        colors = ButtonDefaults.buttonColors(
                            containerColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                            contentColor = if (ext.isDark) PhosphorGreenDarkText else Color.White
                        ),
                        contentPadding = PaddingValues(vertical = 15.dp, horizontal = 20.dp),
                        modifier = Modifier
                            .fillMaxWidth()
                            .defaultMinSize(minHeight = 54.dp)
                            .testTag("mobile_auth_submit_button")
                    ) {
                        if (isLoading) {
                            CircularProgressIndicator(
                                modifier = Modifier.size(20.dp),
                                color = if (ext.isDark) PhosphorGreenDarkText else Color.White,
                                strokeWidth = 2.5.dp
                            )
                            Spacer(Modifier.width(10.dp))
                            Text(
                                text = "در حال بررسی و ذخیره در دیتابیس...",
                                style = MaterialTheme.typography.titleSmall,
                                fontWeight = FontWeight.Bold
                            )
                        } else {
                            Icon(
                                imageVector = Icons.Filled.VerifiedUser,
                                contentDescription = null,
                                modifier = Modifier.size(20.dp)
                            )
                            Spacer(Modifier.width(8.dp))
                            Text(
                                text = if (authMode == IdentityAuthMode.REGISTER) {
                                    "ثبت‌نام و ذخیره در دیتابیس"
                                } else {
                                    "ورود با شماره موبایل و کد ملی"
                                },
                                style = MaterialTheme.typography.titleSmall,
                                fontWeight = FontWeight.Bold
                            )
                        }
                    }

                    Text(
                        text = "اطلاعات شماره موبایل، کد ملی، سفارش‌ها و انبار شما مستقیماً در پایگاه داده داخلی ذخیره می‌شود.",
                        style = MaterialTheme.typography.labelSmall,
                        color = ext.mutedText,
                        textAlign = TextAlign.Center
                    )
                }
            }
        }
    }
}
