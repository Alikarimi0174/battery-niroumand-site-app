package com.example.model

enum class BatteryCategory(val persianTitle: String) {
    ALL("همه سری L3"),
    L3_50("۵۰ آمپر"),
    L3_55("۵۵ آمپر"),
    L3_60("۶۰ آمپر"),
    L3_66("۶۶ آمپر"),
    L3_70("۷۰ آمپر"),
    L3_74("۷۴ آمپر")
}

enum class ProductSortOption(val persianTitle: String) {
    POPULAR("پرفروش‌ترین"),
    PRICE_LOW("ارزان‌ترین"),
    PRICE_HIGH("گران‌ترین"),
    CAPACITY_HIGH("بیشترین آمپر")
}

enum class OrderStatus(val persianTitle: String) {
    SUBMITTED("ثبت شد"),
    PREPARING("در حال آماده‌سازی"),
    SHIPPED("ارسال شد"),
    DELIVERED("تحویل داده شد"),
    CANCELLED("لغو شده");

    companion object {
        fun safeValueOf(raw: String): OrderStatus =
            entries.firstOrNull { it.name == raw } ?: SUBMITTED
    }
}

enum class PaymentMethod(val persianTitle: String) {
    ONLINE_GATEWAY("پرداخت اینترنتی (آزمایشی)"),
    CASH_ON_DELIVERY("پرداخت در محل"),
    INSTALLMENT("فروش اقساطی");

    companion object {
        fun safeValueOf(raw: String): PaymentMethod =
            entries.firstOrNull { it.name == raw } ?: ONLINE_GATEWAY
    }
}

enum class DeliveryMethod(val persianTitle: String, val feeRial: Long) {
    EXPRESS_INSTALL("نصب سریع در محل (رایگان)", 0L),
    COURIER("ارسال با پیک نیرومند", 1_500_000L),
    BRANCH_PICKUP("تحویل حضوری در شعبه", 0L);

    companion object {
        fun safeValueOf(raw: String): DeliveryMethod =
            entries.firstOrNull { it.name == raw } ?: EXPRESS_INSTALL
    }
}

enum class CampaignType(val persianTitle: String) {
    BANNER("بنر صفحه اصلی"),
    DISCOUNT("کد تخفیف"),
    SMS("پیامک تبلیغاتی"),
    PUSH("اعلان هوشمند");

    companion object {
        fun safeValueOf(raw: String): CampaignType =
            entries.firstOrNull { it.name == raw } ?: BANNER
    }
}

enum class WarrantyClaimType(val persianTitle: String) {
    WARRANTY_CHECK("استعلام گارانتی"),
    REPLACEMENT_REQUEST("درخواست جایگزین گارانتی"),
    USED_TRADE_IN("معادل‌سازی باتری فرسوده"),
    PRE_INSTALL_RETURN("ثبت برگشتی قبل از نصب"),
    BATTERY_RETENTION("ثبت ماندگاری باتری");

    companion object {
        fun safeValueOf(raw: String): WarrantyClaimType =
            entries.firstOrNull { it.name == raw } ?: WARRANTY_CHECK
    }
}

enum class WarrantyStatus(val persianTitle: String) {
    PENDING("در حال بررسی"),
    APPROVED("تأیید شده"),
    COMPLETED("انجام شد");

    companion object {
        fun safeValueOf(raw: String): WarrantyStatus =
            entries.firstOrNull { it.name == raw } ?: PENDING
    }
}

enum class StockBucket(val persianTitle: String) {
    IN_STOCK("موجود"),
    LOW_STOCK("کمبود موجودی"),
    OUT_OF_STOCK("ناموجود")
}

enum class IdentityAuthMode(val persianTitle: String) {
    LOGIN("ورود"),
    REGISTER("ثبت‌نام")
}

data class PendingIdentityAuth(
    val mode: IdentityAuthMode,
    val fullName: String,
    val mobileNumber: String,
    val nationalId: String
)

object IranianIdentityValidator {
    fun normalizeDigits(raw: String): String {
        val sb = StringBuilder(raw.length)
        for (ch in raw) {
            when (ch) {
                in '۰'..'۹' -> sb.append(('0'.code + (ch - '۰')).toChar())
                in '٠'..'٩' -> sb.append(('0'.code + (ch - '٠')).toChar())
                in '0'..'9' -> sb.append(ch)
            }
        }
        return sb.toString()
    }

    fun isValidMobile(raw: String): Boolean {
        val clean = normalizeDigits(raw)
        return clean.matches(Regex("^09[0-9]{9}$"))
    }

    fun isValidNationalId(raw: String): Boolean {
        val code = normalizeDigits(raw)
        if (!code.matches(Regex("^[0-9]{10}$"))) return false
        if (code.all { it == code[0] }) return false
        val check = code[9] - '0'
        var sum = 0
        for (i in 0..8) {
            sum += (code[i] - '0') * (10 - i)
        }
        val remainder = sum % 11
        return if (remainder < 2) check == remainder else check == (11 - remainder)
    }
}

data class BatteryProduct(
    val id: String,
    val name: String,
    val brand: String,
    val category: BatteryCategory,
    val capacityAh: Int,
    val voltage: Int,
    val cca: Int,
    val priceRial: Long,
    val discountPercent: Int,
    val defaultStock: Int,
    val warrantyMonths: Int,
    val polarity: String,
    val terminalType: String,
    val rating: Double,
    val reviewsCount: Int,
    val featured: Boolean,
    val bestSeller: Boolean,
    val description: String,
    val specs: Map<String, String>
)

data class MarketingNotice(
    val id: String,
    val title: String,
    val body: String,
    val badge: String
)

data class AppNotificationItem(
    val id: String,
    val title: String,
    val body: String,
    val timeLabel: String,
    val promoCode: String? = null
)

// --- PERSISTED USER & STORE MODELS ---

data class UserProfileDoc(
    val id: String = "",
    val userId: String = "",
    val displayName: String = "",
    val email: String = "",
    val mobileNumber: String = "",
    val nationalId: String = "",
    val registrationCompleted: Boolean = false,
    val loyaltyPoints: Long = 0L,
    val walletBalance: Long = 0L,
    val onlineOrdersEnabled: Boolean = true,
    val selectedBranch: String = "گنبد – محور گنبد به آزادشهر، بلوار شهید اسودی، روبروی اداره راه و ترابری، سمت راست، شرکت باتری نیرومند",
    val createdAtMillis: Long = 0L,
    val updatedAtMillis: Long = 0L
)

data class AddressDoc(
    val id: String = "",
    val title: String = "",
    val city: String = "",
    val fullAddress: String = "",
    val phone: String = "",
    val postalCode: String = "",
    val defaultAddress: Boolean = false,
    val createdAtMillis: Long = 0L
)

data class CartItemDoc(
    val id: String = "",
    val productId: String = "",
    val productName: String = "",
    val brand: String = "",
    val capacityAh: Long = 45L,
    val qty: Long = 1L,
    val unitPrice: Long = 0L,
    val discountPercent: Long = 0L
)

data class OrderRecordDoc(
    val id: String = "",
    val orderNumber: String = "",
    val totalAmount: Long = 0L,
    val discountAmount: Long = 0L,
    val discountCode: String = "",
    val status: String = OrderStatus.SUBMITTED.name,
    val paymentMethod: String = PaymentMethod.ONLINE_GATEWAY.name,
    val deliveryMethod: String = DeliveryMethod.EXPRESS_INSTALL.name,
    val addressSummary: String = "",
    val itemsCount: Long = 1L,
    val itemsSummary: String = "",
    val jalaliDate: String = "۱۴۰۵/۰۹/۲۴",
    val createdAtMillis: Long = 0L
)

data class InventoryEntryDoc(
    val id: String = "",
    val productId: String = "",
    val productName: String = "",
    val warehouse: String = "انبار مرکزی",
    val quantity: Long = 0L,
    val reorderLevel: Long = 5L
) {
    fun bucket(): StockBucket = when {
        quantity <= 0L -> StockBucket.OUT_OF_STOCK
        quantity <= reorderLevel -> StockBucket.LOW_STOCK
        else -> StockBucket.IN_STOCK
    }
}

data class CampaignEntryDoc(
    val id: String = "",
    val title: String = "",
    val type: String = CampaignType.BANNER.name,
    val discountCode: String = "",
    val discountPercent: Long = 0L,
    val budget: Long = 0L,
    val impressions: Long = 0L,
    val clicks: Long = 0L,
    val conversions: Long = 0L,
    val active: Boolean = true,
    val createdAtMillis: Long = 0L
)

data class WarrantyClaimDoc(
    val id: String = "",
    val serialNumber: String = "",
    val claimType: String = WarrantyClaimType.WARRANTY_CHECK.name,
    val productName: String = "",
    val notes: String = "",
    val status: String = WarrantyStatus.PENDING.name,
    val createdAtMillis: Long = 0L
)

data class ProductReviewDoc(
    val id: String = "",
    val productId: String = "",
    val authorName: String = "",
    val rating: Long = 5L,
    val comment: String = "",
    val createdAtMillis: Long = 0L
)

data class CarBatteryProfile(
    val id: String,
    val brand: String,
    val modelName: String,
    val baseAh: Int,
    val polarity: String,
    val note: String
)

object BatteryAmperCalculator {
    val l3Tiers = listOf(50, 55, 60, 66, 70, 74)

    fun calculateRecommendedAh(
        baseAh: Int,
        hasHeavyAudio: Boolean,
        hasExtraOptions: Boolean,
        coldClimate: Boolean
    ): Int {
        var extraSteps = 0
        if (hasHeavyAudio) extraSteps += 1
        if (hasExtraOptions) extraSteps += 1
        if (coldClimate) extraSteps += 1

        val baseIndex = l3Tiers.indexOfFirst { it >= baseAh }.takeIf { it >= 0 } ?: (l3Tiers.lastIndex)
        val targetIndex = (baseIndex + extraSteps).coerceAtMost(l3Tiers.lastIndex)
        return l3Tiers[targetIndex]
    }
}
