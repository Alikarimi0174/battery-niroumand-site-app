package com.example

import android.content.Context
import androidx.room.Room
import androidx.test.core.app.ApplicationProvider
import com.example.data.local.BatteryDatabase
import com.example.data.repository.BatteryLocalRepository
import com.example.model.BatteryCatalogSeed
import com.example.model.DeliveryMethod
import com.example.model.PaymentMethod
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.test.runTest
import org.junit.After
import org.junit.Assert.assertEquals
import org.junit.Assert.assertTrue
import org.junit.Before
import org.junit.Test
import org.junit.runner.RunWith
import org.robolectric.RobolectricTestRunner
import org.robolectric.annotation.Config

@RunWith(RobolectricTestRunner::class)
@Config(sdk = [36])
class BatteryLocalRepositoryTest {

    private lateinit var db: BatteryDatabase
    private lateinit var repository: BatteryLocalRepository

    @Before
    fun setup() {
        val context = ApplicationProvider.getApplicationContext<Context>()
        db = Room.inMemoryDatabaseBuilder(context, BatteryDatabase::class.java)
            .allowMainThreadQueries()
            .build()
        repository = BatteryLocalRepository(db)
    }

    @After
    fun teardown() {
        db.close()
    }

    @Test
    fun registerAndLoginWithMobileAndNationalId_persistsAndVerifies() = runTest {
        val regResult = repository.registerWithMobileAndNationalId(
            fullName = "علی کریمی",
            mobileNumber = "۰۹۱۲۳۴۵۶۷۸۹",
            nationalId = "۰۰۱۲۳۴۵۶۷۹"
        )
        assertTrue(regResult.isSuccess)
        val profile = regResult.getOrThrow()
        assertEquals("09123456789", profile.mobileNumber)
        assertEquals("0012345679", profile.nationalId)

        // Duplicate mobile rejected
        val dupResult = repository.registerWithMobileAndNationalId(
            fullName = "کاربر دوم",
            mobileNumber = "09123456789",
            nationalId = "0499370899"
        )
        assertTrue(dupResult.isFailure)

        // Wrong national ID rejected
        val badLogin = repository.loginWithMobileAndNationalId(
            mobileNumber = "09123456789",
            nationalId = "0499370899"
        )
        assertTrue(badLogin.isFailure)

        // Matching mobile + national ID succeeds
        val goodLogin = repository.loginWithMobileAndNationalId(
            mobileNumber = "09123456789",
            nationalId = "0012345679"
        )
        assertTrue(goodLogin.isSuccess)
        assertEquals("علی کریمی", goodLogin.getOrThrow().displayName)

        // Initial seed data populated in Room
        val inventory = repository.observeInventory(profile.userId).first()
        assertEquals(BatteryCatalogSeed.products.size, inventory.size)
    }

    @Test
    fun addToCartAndPlaceOrder_createsOrderAndAwardsPoints() = runTest {
        val user = repository.registerWithMobileAndNationalId(
            fullName = "رضا احمدی",
            mobileNumber = "09111234567",
            nationalId = "0499370899"
        ).getOrThrow()

        val product = BatteryCatalogSeed.products.first()
        assertTrue(repository.addOrIncrementCartItem(user.userId, product, 2).isSuccess)
        val cart = repository.observeCart(user.userId).first()
        assertEquals(1, cart.size)
        assertEquals(2L, cart.first().qty)

        val orderResult = repository.placeOrder(
            userId = user.userId,
            cartItems = cart,
            totalAmount = 120_000_000L,
            discountAmount = 0L,
            discountCode = "",
            paymentMethod = PaymentMethod.ONLINE_GATEWAY,
            deliveryMethod = DeliveryMethod.EXPRESS_INSTALL,
            addressSummary = "تهران",
            currentLoyaltyPoints = user.loyaltyPoints
        )
        assertTrue(orderResult.isSuccess)

        val emptyCart = repository.observeCart(user.userId).first()
        assertTrue(emptyCart.isEmpty())

        val updatedProfile = repository.observeUserProfile(user.userId).first()!!
        assertEquals(1350L, updatedProfile.loyaltyPoints)
    }
}
