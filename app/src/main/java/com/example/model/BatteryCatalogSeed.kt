package com.example.model

import java.text.NumberFormat
import java.util.Locale

object BatteryPricing {
    fun discountedUnitPrice(unitPriceRial: Long, discountPercent: Int): Long {
        val clamped = discountPercent.coerceIn(0, 90)
        return (unitPriceRial * (100 - clamped)) / 100
    }

    fun calculateCartTotals(
        items: List<CartItemDoc>,
        promoPercent: Int,
        deliveryFeeRial: Long
    ): CartTotals {
        val subtotal = items.sumOf { item ->
            discountedUnitPrice(item.unitPrice, item.discountPercent.toInt()) * item.qty
        }
        val promoDiscount = if (promoPercent in 1..90) {
            (subtotal * promoPercent) / 100
        } else {
            0L
        }
        val total = (subtotal - promoDiscount + deliveryFeeRial).coerceAtLeast(0L)
        return CartTotals(
            subtotalRial = subtotal,
            promoDiscountRial = promoDiscount,
            deliveryFeeRial = deliveryFeeRial,
            finalTotalRial = total
        )
    }

    fun formatRial(amount: Long): String {
        val formatter = NumberFormat.getIntegerInstance(Locale.US)
        return "${toPersianDigits(formatter.format(amount))} ریال"
    }

    fun toPersianDigits(input: String): String {
        val persianDigits = charArrayOf('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹')
        val sb = StringBuilder(input.length)
        for (ch in input) {
            if (ch in '0'..'9') {
                sb.append(persianDigits[ch - '0'])
            } else {
                sb.append(ch)
            }
        }
        return sb.toString()
    }
}

data class CartTotals(
    val subtotalRial: Long,
    val promoDiscountRial: Long,
    val deliveryFeeRial: Long,
    val finalTotalRial: Long
)

object BatteryCatalogSeed {
    val branches = listOf(
        "گنبد – محور گنبد به آزادشهر، بلوار شهید اسودی، روبروی اداره راه و ترابری، سمت راست، شرکت باتری نیرومند",
        "کلاله: میدان بسیج، خیابان شعرای یکم"
    )

    val brands = listOf("همه", "باتری نیرومند")

    val notices = listOf(
        MarketingNotice(
            id = "notice_1",
            title = "اطلاعیه اصالت و گارانتی شرکت باتری نیرومند",
            body = "مشتری گرامی؛ تمامی باتری‌های سری L3 شرکت باتری نیرومند (۵۰ تا ۷۴ آمپر) با گارانتی معتبر، تست دینام و استارت رایگان و استعلام سریال عرضه می‌شوند.",
            badge = "مهم"
        ),
        MarketingNotice(
            id = "notice_2",
            title = "طرح تعویض و معادل‌سازی باتری فرسوده",
            body = "تحویل باتری فرسوده در شعب گنبد و کلاله یا هنگام نصب در محل، تخفیف فوری روی فاکتور خرید باتری جدید اعمال می‌کند.",
            badge = "تخفیف"
        ),
        MarketingNotice(
            id = "notice_3",
            title = "سرویس سریع در گنبد و کلاله",
            body = "ارسال و نصب اکسپرس باتری‌های L3 شرکت باتری نیرومند در محدوده گنبد کاووس و کلاله با پشتیبانی کامل.",
            badge = "سرویس ویژه"
        )
    )

    val notifications = listOf(
        AppNotificationItem(
            id = "notif_1",
            title = "جشنواره باتری‌های L3 شرکت باتری نیرومند",
            body = "۱۵٪ تخفیف ویژه برای خرید اینترنتی باتری‌های L3 با کد NIROO15 در شعب گنبد و کلاله.",
            timeLabel = "۱۰ دقیقه پیش",
            promoCode = "NIROO15"
        ),
        AppNotificationItem(
            id = "notif_2",
            title = "تخفیف باشگاه مشتریان باتری نیرومند",
            body = "با ثبت کد L3PRO20 روی باتری‌های ۶۶، ۷۰ و ۷۴ آمپر تخفیف ویژه دریافت کنید.",
            timeLabel = "۲ ساعت پیش",
            promoCode = "L3PRO20"
        ),
        AppNotificationItem(
            id = "notif_3",
            title = "شارژ موجودی انبار گنبد و کلاله",
            body = "موجودی کامل سری L3 شامل ۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر شرکت باتری نیرومند آماده تحویل است.",
            timeLabel = "دیروز"
        )
    )

    val builtInPromoCodes = mapOf(
        "NIROO15" to 15,
        "L3PRO20" to 20,
        "EFB20" to 20
    )

    val products: List<BatteryProduct> = listOf(
        BatteryProduct(
            id = "bat_nir_l3_50",
            name = "باتری ۵۰ آمپر L3 شرکت باتری نیرومند",
            brand = "باتری نیرومند",
            category = BatteryCategory.L3_50,
            capacityAh = 50,
            voltage = 12,
            cca = 460,
            priceRial = 58_500_000L,
            discountPercent = 5,
            defaultStock = 14,
            warrantyMonths = 18,
            polarity = "چپ / راست",
            terminalType = "قطب استاندارد",
            rating = 4.7,
            reviewsCount = 112,
            featured = true,
            bestSeller = true,
            description = "باتری سیلد کلسیمی سری L3 شرکت باتری نیرومند با ظرفیت ۵۰ آمپر ساعت، مناسب خودروهای شهری کم‌مصرف با استارت مطمئن در تمام فصول.",
            specs = mapOf(
                "برند تولیدکننده" to "شرکت باتری نیرومند",
                "قالب بدنه" to "L3",
                "ولتاژ" to "۱۲ ولت",
                "ظرفیت" to "۵۰ آمپر ساعت",
                "قدرت استارت (CCA)" to "۴۶۰ آمپر",
                "گارانتی" to "۱۸ ماه معتبر"
            )
        ),
        BatteryProduct(
            id = "bat_nir_l3_55",
            name = "باتری ۵۵ آمپر L3 شرکت باتری نیرومند",
            brand = "باتری نیرومند",
            category = BatteryCategory.L3_55,
            capacityAh = 55,
            voltage = 12,
            cca = 500,
            priceRial = 64_900_000L,
            discountPercent = 6,
            defaultStock = 16,
            warrantyMonths = 18,
            polarity = "چپ / راست",
            terminalType = "قطب استاندارد",
            rating = 4.8,
            reviewsCount = 128,
            featured = false,
            bestSeller = true,
            description = "باتری ۵۵ آمپر سری L3 شرکت باتری نیرومند با صفحات پرچگالی مقاوم در برابر گرمای تابستان و شارژپذیری سریع دینام.",
            specs = mapOf(
                "برند تولیدکننده" to "شرکت باتری نیرومند",
                "قالب بدنه" to "L3",
                "ولتاژ" to "۱۲ ولت",
                "ظرفیت" to "۵۵ آمپر ساعت",
                "قدرت استارت (CCA)" to "۵۰۰ آمپر",
                "گارانتی" to "۱۸ ماه معتبر"
            )
        ),
        BatteryProduct(
            id = "bat_nir_l3_60",
            name = "باتری ۶۰ آمپر L3 شرکت باتری نیرومند",
            brand = "باتری نیرومند",
            category = BatteryCategory.L3_60,
            capacityAh = 60,
            voltage = 12,
            cca = 550,
            priceRial = 73_200_000L,
            discountPercent = 8,
            defaultStock = 20,
            warrantyMonths = 18,
            polarity = "چپ / راست",
            terminalType = "قطب استاندارد",
            rating = 4.8,
            reviewsCount = 194,
            featured = true,
            bestSeller = true,
            description = "پرفروش‌ترین باتری ۶۰ آمپر سری L3 شرکت باتری نیرومند، انتخاب ایده‌آل برای پژو ۴۰۵، پارس، سمند، تندر ۹۰ و خودروهای هم‌رده.",
            specs = mapOf(
                "برند تولیدکننده" to "شرکت باتری نیرومند",
                "قالب بدنه" to "L3",
                "ولتاژ" to "۱۲ ولت",
                "ظرفیت" to "۶۰ آمپر ساعت",
                "قدرت استارت (CCA)" to "۵۵۰ آمپر",
                "گارانتی" to "۱۸ ماه معتبر"
            )
        ),
        BatteryProduct(
            id = "bat_nir_l3_66",
            name = "باتری ۶۶ آمپر L3 شرکت باتری نیرومند",
            brand = "باتری نیرومند",
            category = BatteryCategory.L3_66,
            capacityAh = 66,
            voltage = 12,
            cca = 620,
            priceRial = 84_500_000L,
            discountPercent = 10,
            defaultStock = 12,
            warrantyMonths = 24,
            polarity = "چپ / راست",
            terminalType = "قطب استاندارد DIN",
            rating = 4.9,
            reviewsCount = 215,
            featured = true,
            bestSeller = true,
            description = "باتری ۶۶ آمپر پرقدرت سری L3 شرکت باتری نیرومند با ۲۴ ماه گارانتی، مناسب دنا پلاس، سورن توربو، شاهین و خودروهای مجهز به آپشن برقی.",
            specs = mapOf(
                "برند تولیدکننده" to "شرکت باتری نیرومند",
                "قالب بدنه" to "L3",
                "ولتاژ" to "۱۲ ولت",
                "ظرفیت" to "۶۶ آمپر ساعت",
                "قدرت استارت (CCA)" to "۶۲۰ آمپر",
                "گارانتی" to "۲۴ ماه تعویض"
            )
        ),
        BatteryProduct(
            id = "bat_nir_l3_70",
            name = "باتری ۷۰ آمپر L3 شرکت باتری نیرومند",
            brand = "باتری نیرومند",
            category = BatteryCategory.L3_70,
            capacityAh = 70,
            voltage = 12,
            cca = 660,
            priceRial = 92_000_000L,
            discountPercent = 8,
            defaultStock = 5,
            warrantyMonths = 24,
            polarity = "چپ / راست",
            terminalType = "قطب استاندارد DIN",
            rating = 4.9,
            reviewsCount = 96,
            featured = true,
            bestSeller = false,
            description = "باتری ۷۰ آمپر سری L3 شرکت باتری نیرومند با توان استارت سنگین و پایداری ولتاژ عالی برای کراس‌اوورها و خودروهای با سیستم صوتی تقویت‌شده.",
            specs = mapOf(
                "برند تولیدکننده" to "شرکت باتری نیرومند",
                "قالب بدنه" to "L3",
                "ولتاژ" to "۱۲ ولت",
                "ظرفیت" to "۷۰ آمپر ساعت",
                "قدرت استارت (CCA)" to "۶۶۰ آمپر",
                "گارانتی" to "۲۴ ماه تعویض"
            )
        ),
        BatteryProduct(
            id = "bat_nir_l3_74",
            name = "باتری ۷۴ آمپر L3 شرکت باتری نیرومند",
            brand = "باتری نیرومند",
            category = BatteryCategory.L3_74,
            capacityAh = 74,
            voltage = 12,
            cca = 710,
            priceRial = 99_500_000L,
            discountPercent = 12,
            defaultStock = 9,
            warrantyMonths = 24,
            polarity = "چپ / راست",
            terminalType = "قطب استاندارد DIN",
            rating = 5.0,
            reviewsCount = 164,
            featured = true,
            bestSeller = true,
            description = "قوی‌ترین مدل سری L3 شرکت باتری نیرومند با ظرفیت ۷۴ آمپر ساعت و قدرت استارت ۷۱۰ CCA برای خودروهای توربو، شاسی‌بلند و کاربری سنگین.",
            specs = mapOf(
                "برند تولیدکننده" to "شرکت باتری نیرومند",
                "قالب بدنه" to "L3",
                "ولتاژ" to "۱۲ ولت",
                "ظرفیت" to "۷۴ آمپر ساعت",
                "قدرت استارت (CCA)" to "۷۱۰ آمپر",
                "گارانتی" to "۲۴ ماه تعویض"
            )
        )
    )

    val carProfiles: List<CarBatteryProfile> = listOf(
        CarBatteryProfile("pride", "سایپا", "پراید ۱۱۱ / ۱۳۱ / ۱۳۲ / صبا", 50, "موافق (راست)", "قالب استاندارد، گزینه اقتصادی با استارت مطمئن"),
        CarBatteryProfile("tiba", "سایپا", "تیبا / تیبا ۲ / ساینا / کوییک", 50, "موافق (راست)", "برای استفاده شهری ۵۰ آمپر و با آپشن ۵۵ آمپر پیشنهاد می‌شود"),
        CarBatteryProfile("peugeot_206", "ایران‌خودرو", "پژو ۲۰۶ / ۲۰۷ / رانا", 55, "موافق (راست)", "برای مدل‌های فول‌آپشن یا سیستم صوتی، ۶۰ آمپر توصیه می‌شود"),
        CarBatteryProfile("l90", "رنو", "تندر ۹۰ / ساندرو / پارس تندر", 60, "مخالف (چپ)", "تناسب کامل با دینام و فضای جای باتری"),
        CarBatteryProfile("peugeot_405", "ایران‌خودرو", "پژو ۴۰۵ / پارس / سمند", 66, "موافق (راست)", "برای موتور XU7 و TU5 در شهرهای گرم یا سرد بسیار پایدار است"),
        CarBatteryProfile("dena", "ایران‌خودرو", "دنا / دنا پلاس / سورن توربو", 66, "موافق (راست)", "برای نسخه توربو و اتوماتیک، ۶۶ یا ۷۰ آمپر ایده‌آل است"),
        CarBatteryProfile("shahin", "سایپا", "شاهین G / اتوماتیک", 66, "موافق (راست)", "سازگار با مصرف برق تجهیزات الکترونیکی شاهین"),
        CarBatteryProfile("tara", "ایران‌خودرو", "تارا دستی / اتوماتیک", 66, "موافق (راست)", "ظرفیت مطمئن برای سیستم‌های کمکی و آپشن‌های کارخانه"),
        CarBatteryProfile("jack_s5", "کرمان موتور", "جک S5 / KMC T8 / هایما S7", 70, "موافق (راست)", "توان استارت بالا برای پیشرانه‌های توربوشارژ"),
        CarBatteryProfile("tiggo", "مدیران خودرو", "فونیکس تیگو ۷ / تیگو ۸ / آریزو ۶", 70, "موافق (راست)", "پشتیبانی مناسب از سنسورها و سیستم‌های الکترونیک"),
        CarBatteryProfile("mazda3", "بهمن موتور", "مزدا ۳ / بسترن B30 / فیدلیتی", 66, "مخالف (چپ)", "مناسب با جای باتری و آمپراژ استاندارد"),
        CarBatteryProfile("nissan_pickup", "زامیاد", "وانت نیسان / آریسان ۲", 74, "موافق (راست)", "حداکثر توان استارت ۷۱۰ CCA برای کاربری سنگین و باربری")
    )

    fun findProduct(id: String): BatteryProduct? = products.firstOrNull { it.id == id }

    fun findProductByCapacityAh(capacityAh: Int): BatteryProduct =
        products.firstOrNull { it.capacityAh == capacityAh } ?: products.last()
}
