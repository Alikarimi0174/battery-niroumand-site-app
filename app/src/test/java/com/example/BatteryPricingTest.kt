package com.example

import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryPricing
import com.example.model.CartItemDoc
import com.example.model.DeliveryMethod
import com.example.model.InventoryEntryDoc
import com.example.model.IranianIdentityValidator
import com.example.model.OrderStatus
import com.example.model.StockBucket
import org.junit.Assert.assertEquals
import org.junit.Assert.assertFalse
import org.junit.Assert.assertTrue
import org.junit.Test

class BatteryPricingTest {

    @Test
    fun discountedUnitPrice_appliesClampedDiscountCorrectly() {
        assertEquals(85_000_000L, BatteryPricing.discountedUnitPrice(100_000_000L, 15))
        assertEquals(100_000_000L, BatteryPricing.discountedUnitPrice(100_000_000L, -5))
        assertEquals(10_000_000L, BatteryPricing.discountedUnitPrice(100_000_000L, 95))
    }

    @Test
    fun calculateCartTotals_computesSubtotalPromoAndDelivery() {
        val items = listOf(
            CartItemDoc(
                productId = "bat_orb_45_b24",
                productName = "باتری ۴۵ سیلد",
                brand = "اوربیتال",
                capacityAh = 45L,
                qty = 2L,
                unitPrice = 50_000_000L,
                discountPercent = 10L // 45M each -> 90M subtotal
            )
        )
        val totals = BatteryPricing.calculateCartTotals(
            items = items,
            promoPercent = 20, // 20% of 90M = 18M
            deliveryFeeRial = DeliveryMethod.COURIER.feeRial // 1.5M
        )
        assertEquals(90_000_000L, totals.subtotalRial)
        assertEquals(18_000_000L, totals.promoDiscountRial)
        assertEquals(1_500_000L, totals.deliveryFeeRial)
        assertEquals(73_500_000L, totals.finalTotalRial)
    }

    @Test
    fun toPersianDigits_convertsLatinDigits() {
        assertEquals("۱۴۰۵/۰۹/۲۴ - ۷۵,۷۵۵,۵۱۹ ریال", BatteryPricing.toPersianDigits("1405/09/24 - 75,755,519 ریال"))
    }

    @Test
    fun inventoryBucket_classifiesStockLevels() {
        assertEquals(StockBucket.OUT_OF_STOCK, InventoryEntryDoc(quantity = 0L, reorderLevel = 5L).bucket())
        assertEquals(StockBucket.LOW_STOCK, InventoryEntryDoc(quantity = 4L, reorderLevel = 5L).bucket())
        assertEquals(StockBucket.IN_STOCK, InventoryEntryDoc(quantity = 12L, reorderLevel = 5L).bucket())
    }

    @Test
    fun catalogIds_matchFirestoreRuleIdPattern() {
        val idRegex = Regex("^[a-zA-Z0-9_\\-]+$")
        assertTrue(BatteryCatalogSeed.products.isNotEmpty())
        BatteryCatalogSeed.products.forEach { product ->
            assertTrue("Invalid product id: ${product.id}", idRegex.matches(product.id))
        }
    }

    @Test
    fun catalog_containsOnlyPowerfulBatteryL3CapacitiesAndBranches() {
        assertEquals(listOf(50, 55, 60, 66, 70, 74), BatteryCatalogSeed.products.map { it.capacityAh })
        assertTrue(BatteryCatalogSeed.products.all { it.brand == "باتری نیرومند" })
        assertEquals(2, BatteryCatalogSeed.branches.size)
        assertTrue(BatteryCatalogSeed.branches[0].contains("بلوار شهید اسودی"))
        assertTrue(BatteryCatalogSeed.branches[1].contains("میدان بسیج"))
    }

    @Test
    fun batteryAmperCalculator_recommendsExpectedL3Tier() {
        assertEquals(50, com.example.model.BatteryAmperCalculator.calculateRecommendedAh(50, false, false, false))
        assertEquals(55, com.example.model.BatteryAmperCalculator.calculateRecommendedAh(50, true, false, false))
        assertEquals(66, com.example.model.BatteryAmperCalculator.calculateRecommendedAh(50, true, true, true))
        assertEquals(74, com.example.model.BatteryAmperCalculator.calculateRecommendedAh(70, true, true, false))
        assertEquals(66, BatteryCatalogSeed.findProductByCapacityAh(66).capacityAh)
        assertTrue(BatteryCatalogSeed.carProfiles.isNotEmpty())
    }

    @Test
    fun orderStatusSafeValueOf_fallsBackToSubmitted() {
        assertEquals(OrderStatus.DELIVERED, OrderStatus.safeValueOf("DELIVERED"))
        assertEquals(OrderStatus.SUBMITTED, OrderStatus.safeValueOf("UNKNOWN_STATUS"))
    }

    @Test
    fun iranianIdentityValidator_validatesMobileAndNationalIdWithPersianDigits() {
        assertEquals("09123456789", IranianIdentityValidator.normalizeDigits("۰۹۱۲-۳۴۵-۶۷۸۹"))
        assertTrue(IranianIdentityValidator.isValidMobile("۰۹۱۲۳۴۵۶۷۸۹"))
        assertFalse(IranianIdentityValidator.isValidMobile("08123456789"))
        assertFalse(IranianIdentityValidator.isValidMobile("0912345"))

        // Valid Mod-11 Iranian National IDs: 0012345679, 0499370899
        assertTrue(IranianIdentityValidator.isValidNationalId("۰۰۱۲۳۴۵۶۷۹"))
        assertTrue(IranianIdentityValidator.isValidNationalId("0499370899"))
        // Invalid check digit or all-same digits
        assertFalse(IranianIdentityValidator.isValidNationalId("0012345678"))
        assertFalse(IranianIdentityValidator.isValidNationalId("1111111111"))
        assertFalse(IranianIdentityValidator.isValidNationalId("12345"))
    }
}
