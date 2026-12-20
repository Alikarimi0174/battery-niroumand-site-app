package com.example.data.repository

import androidx.room.withTransaction
import com.example.data.local.AddressEntity
import com.example.data.local.BatteryDao
import com.example.data.local.BatteryDatabase
import com.example.data.local.CampaignEntryEntity
import com.example.data.local.CartItemEntity
import com.example.data.local.FavoriteEntity
import com.example.data.local.InventoryEntryEntity
import com.example.data.local.OrderRecordEntity
import com.example.data.local.ProductReviewEntity
import com.example.data.local.UserAccountEntity
import com.example.data.local.WarrantyClaimEntity
import com.example.model.AddressDoc
import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryProduct
import com.example.model.CampaignEntryDoc
import com.example.model.CampaignType
import com.example.model.CartItemDoc
import com.example.model.DeliveryMethod
import com.example.model.InventoryEntryDoc
import com.example.model.IranianIdentityValidator
import com.example.model.OrderRecordDoc
import com.example.model.OrderStatus
import com.example.model.PaymentMethod
import com.example.model.ProductReviewDoc
import com.example.model.UserProfileDoc
import com.example.model.WarrantyClaimDoc
import com.example.model.WarrantyClaimType
import com.example.model.WarrantyStatus
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.map
import java.util.UUID
import kotlin.random.Random

class BatteryLocalRepository(
    private val db: BatteryDatabase
) {
    private val dao: BatteryDao = db.batteryDao()

    // --- AUTHENTICATION WITH MOBILE NUMBER + NATIONAL ID ---

    suspend fun registerWithMobileAndNationalId(
        fullName: String,
        mobileNumber: String,
        nationalId: String
    ): Result<UserProfileDoc> {
        return try {
            val cleanName = fullName.trim().take(80)
            val cleanMobile = IranianIdentityValidator.normalizeDigits(mobileNumber)
            val cleanNationalId = IranianIdentityValidator.normalizeDigits(nationalId)

            require(cleanName.length >= 2) { "لطفاً نام و نام خانوادگی خود را وارد کنید." }
            require(IranianIdentityValidator.isValidMobile(cleanMobile)) {
                "شماره موبایل معتبر نیست (باید ۱۱ رقم و با ۰۹ شروع شود)."
            }
            require(IranianIdentityValidator.isValidNationalId(cleanNationalId)) {
                "کد ملی ۱۰ رقمی واردشده معتبر نیست."
            }

            if (dao.getUserByMobile(cleanMobile) != null) {
                return Result.failure(
                    IllegalStateException("این شماره موبایل قبلاً ثبت‌نام شده است. لطفاً از بخش ورود استفاده کنید.")
                )
            }
            if (dao.getUserByNationalId(cleanNationalId) != null) {
                return Result.failure(
                    IllegalStateException("این کد ملی قبلاً برای حساب دیگری ثبت شده است.")
                )
            }

            val now = System.currentTimeMillis()
            val uid = cleanMobile
            val account = UserAccountEntity(
                userId = uid,
                displayName = cleanName,
                mobileNumber = cleanMobile,
                nationalId = cleanNationalId,
                loyaltyPoints = 1250L,
                walletBalance = 25_000_000L,
                onlineOrdersEnabled = true,
                selectedBranch = BatteryCatalogSeed.branches.first(),
                createdAtMillis = now,
                updatedAtMillis = now
            )

            db.withTransaction {
                dao.upsertUser(account)
                seedInitialUserData(uid, now)
            }
            Result.success(account.toModel())
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun loginWithMobileAndNationalId(
        mobileNumber: String,
        nationalId: String
    ): Result<UserProfileDoc> {
        return try {
            val cleanMobile = IranianIdentityValidator.normalizeDigits(mobileNumber)
            val cleanNationalId = IranianIdentityValidator.normalizeDigits(nationalId)

            require(IranianIdentityValidator.isValidMobile(cleanMobile)) {
                "شماره موبایل معتبر نیست (باید ۱۱ رقم و با ۰۹ شروع شود)."
            }
            require(IranianIdentityValidator.isValidNationalId(cleanNationalId)) {
                "کد ملی ۱۰ رقمی واردشده معتبر نیست."
            }

            val existing = dao.getUserByMobile(cleanMobile)
                ?: return Result.failure(
                    IllegalStateException("حسابی با این شماره موبایل یافت نشد. لطفاً ابتدا ثبت‌نام کنید.")
                )

            if (existing.nationalId != cleanNationalId) {
                return Result.failure(
                    IllegalStateException("کد ملی واردشده با شماره موبایل مطابقت ندارد.")
                )
            }

            Result.success(existing.toModel())
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    private suspend fun seedInitialUserData(uid: String, now: Long) {
        val invItems = BatteryCatalogSeed.products.mapIndexed { idx, prod ->
            InventoryEntryEntity(
                docId = "${uid}_${prod.id}",
                userId = uid,
                productId = prod.id,
                productName = prod.name,
                warehouse = if (idx % 2 == 0) "شعبه گنبد کاووس" else "شعبه کلاله",
                quantity = prod.defaultStock.toLong(),
                reorderLevel = 5L
            )
        }
        dao.insertInventoryList(invItems)

        val branches = BatteryCatalogSeed.branches
        val sampleOrders = listOf(
            Triple("ord_seed_1", "NB-1405-1041", OrderStatus.DELIVERED to "باتری ۵۰ آمپر L3 شرکت باتری نیرومند × ۱"),
            Triple("ord_seed_2", "NB-1405-1042", OrderStatus.SHIPPED to "باتری ۶۶ آمپر L3 شرکت باتری نیرومند × ۲"),
            Triple("ord_seed_3", "NB-1405-1043", OrderStatus.PREPARING to "باتری ۶۰ آمپر L3 شرکت باتری نیرومند × ۱"),
            Triple("ord_seed_4", "NB-1405-1044", OrderStatus.SUBMITTED to "باتری ۷۰ آمپر L3 شرکت باتری نیرومند × ۱"),
            Triple("ord_seed_5", "NB-1405-1045", OrderStatus.DELIVERED to "باتری ۷۴ آمپر L3 شرکت باتری نیرومند × ۱"),
            Triple("ord_seed_6", "NB-1405-1046", OrderStatus.DELIVERED to "باتری ۵۵ آمپر L3 شرکت باتری نیرومند × ۲")
        ).mapIndexed { index, (docId, ordNum, pair) ->
            val (status, summary) = pair
            OrderRecordEntity(
                id = "${uid}_$docId",
                userId = uid,
                orderNumber = ordNum,
                totalAmount = 58_500_000L + index * 9_500_000L,
                discountAmount = 3_500_000L + index * 500_000L,
                discountCode = if (index % 2 == 0) "NIROO15" else "L3PRO20",
                status = status.name,
                paymentMethod = PaymentMethod.ONLINE_GATEWAY.name,
                deliveryMethod = DeliveryMethod.EXPRESS_INSTALL.name,
                addressSummary = branches[index % branches.size],
                itemsCount = ((index % 2) + 1).toLong(),
                itemsSummary = summary,
                jalaliDate = "۱۴۰۵/۰۹/${20 + (index % 5)}",
                createdAtMillis = now - (index * 3_600_000L)
            )
        }
        dao.insertOrders(sampleOrders)

        val sampleCampaigns = listOf(
            Triple("camp_niroo_l3", "جشنواره فروش باتری‌های L3 شرکت باتری نیرومند", "L3PRO20" to 20L),
            Triple("camp_niroo_club", "تخفیف باشگاه مشتریان گنبد و کلاله", "NIROO15" to 15L)
        ).mapIndexed { idx, (cid, title, codePair) ->
            CampaignEntryEntity(
                id = "${uid}_$cid",
                userId = uid,
                title = title,
                type = if (idx == 0) CampaignType.BANNER.name else CampaignType.DISCOUNT.name,
                discountCode = codePair.first,
                discountPercent = codePair.second,
                budget = 35_000_000L + idx * 15_000_000L,
                impressions = 4200L + idx * 1350L,
                clicks = 640L + idx * 180L,
                conversions = 92L + idx * 24L,
                active = true,
                createdAtMillis = now - (idx * 7_200_000L)
            )
        }
        dao.insertCampaigns(sampleCampaigns)

        dao.insertAddress(
            AddressEntity(
                id = "${uid}_addr_gonbad",
                userId = uid,
                title = "شعبه مرکزی گنبد (شرکت باتری نیرومند)",
                city = "گنبد کاووس",
                fullAddress = "گنبد – محور گنبد به آزادشهر، بلوار شهید اسودی، روبروی اداره راه و ترابری، سمت راست، شرکت باتری نیرومند",
                phone = uid,
                postalCode = "4971713451",
                defaultAddress = true,
                createdAtMillis = now
            )
        )
        dao.insertAddress(
            AddressEntity(
                id = "${uid}_addr_kalaleh",
                userId = uid,
                title = "شعبه کلاله (شرکت باتری نیرومند)",
                city = "کلاله",
                fullAddress = "کلاله: میدان بسیج، خیابان شعرای یکم",
                phone = uid,
                postalCode = "4991812345",
                defaultAddress = false,
                createdAtMillis = now - 1000L
            )
        )

        dao.insertWarrantyClaim(
            WarrantyClaimEntity(
                id = "${uid}_claim_seed_1",
                userId = uid,
                serialNumber = "NB-L3-66-882419",
                claimType = WarrantyClaimType.WARRANTY_CHECK.name,
                productName = "باتری ۶۶ آمپر L3 شرکت باتری نیرومند",
                notes = "ثبت اولیه گارانتی ۲۴ ماهه",
                status = WarrantyStatus.APPROVED.name,
                createdAtMillis = now
            )
        )
    }

    // --- REACTIVE OBSERVATION FLOWS ---

    fun observeUserProfile(userId: String): Flow<UserProfileDoc?> =
        dao.observeUser(userId).map { it?.toModel() }

    fun observeCart(userId: String): Flow<List<CartItemDoc>> =
        dao.observeCart(userId).map { list -> list.map { it.toModel() } }

    fun observeFavorites(userId: String): Flow<Set<String>> =
        dao.observeFavoriteIds(userId).map { it.toSet() }

    fun observeOrders(userId: String): Flow<List<OrderRecordDoc>> =
        dao.observeOrders(userId).map { list -> list.map { it.toModel() } }

    fun observeInventory(userId: String): Flow<List<InventoryEntryDoc>> =
        dao.observeInventory(userId).map { list -> list.map { it.toModel() } }

    fun observeCampaigns(userId: String): Flow<List<CampaignEntryDoc>> =
        dao.observeCampaigns(userId).map { list -> list.map { it.toModel() } }

    fun observeAddresses(userId: String): Flow<List<AddressDoc>> =
        dao.observeAddresses(userId).map { list -> list.map { it.toModel() } }

    fun observeWarrantyClaims(userId: String): Flow<List<WarrantyClaimDoc>> =
        dao.observeWarrantyClaims(userId).map { list -> list.map { it.toModel() } }

    fun observeReviews(userId: String): Flow<List<ProductReviewDoc>> =
        dao.observeReviews(userId).map { list -> list.map { it.toModel() } }

    // --- MUTATIONS ---

    suspend fun updateIdentityProfile(
        userId: String,
        fullName: String?,
        mobileNumber: String,
        nationalId: String
    ): Result<Unit> {
        return try {
            val cleanMobile = IranianIdentityValidator.normalizeDigits(mobileNumber)
            val cleanNationalId = IranianIdentityValidator.normalizeDigits(nationalId)
            require(IranianIdentityValidator.isValidMobile(cleanMobile)) {
                "شماره موبایل معتبر نیست (باید ۱۱ رقم و با ۰۹ شروع شود)."
            }
            require(IranianIdentityValidator.isValidNationalId(cleanNationalId)) {
                "کد ملی واردشده معتبر نیست."
            }

            val current = dao.getUserById(userId)
                ?: return Result.failure(IllegalStateException("حساب کاربری یافت نشد."))

            val mobileOwner = dao.getUserByMobile(cleanMobile)
            if (mobileOwner != null && mobileOwner.userId != userId) {
                return Result.failure(IllegalStateException("این شماره موبایل متعلق به حساب دیگری است."))
            }
            val nidOwner = dao.getUserByNationalId(cleanNationalId)
            if (nidOwner != null && nidOwner.userId != userId) {
                return Result.failure(IllegalStateException("این کد ملی متعلق به حساب دیگری است."))
            }

            val safeName = fullName?.trim()?.takeIf { it.length >= 2 }?.take(80) ?: current.displayName
            dao.updateUserIdentity(
                userId = userId,
                displayName = safeName,
                mobileNumber = cleanMobile,
                nationalId = cleanNationalId,
                updatedAt = System.currentTimeMillis()
            )
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun toggleOnlineOrders(userId: String, enabled: Boolean): Result<Unit> {
        return try {
            dao.updateOnlineOrders(userId, enabled, System.currentTimeMillis())
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun selectBranch(userId: String, branch: String): Result<Unit> {
        return try {
            val safeBranch = branch.trim().take(120)
            require(safeBranch.isNotEmpty()) { "نام شعبه نمی‌تواند خالی باشد." }
            dao.updateSelectedBranch(userId, safeBranch, System.currentTimeMillis())
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun addOrIncrementCartItem(
        userId: String,
        product: BatteryProduct,
        deltaQty: Int = 1
    ): Result<Unit> {
        return try {
            val docId = "${userId}_${product.id}"
            val existing = dao.getCartItem(docId)
            if (existing != null) {
                val nextQty = (existing.qty.toInt() + deltaQty).coerceIn(0, 99)
                if (nextQty <= 0) {
                    dao.deleteCartItem(docId)
                } else {
                    dao.upsertCartItem(
                        existing.copy(
                            qty = nextQty.toLong(),
                            unitPrice = product.priceRial,
                            discountPercent = product.discountPercent.toLong()
                        )
                    )
                }
            } else if (deltaQty > 0) {
                dao.upsertCartItem(
                    CartItemEntity(
                        docId = docId,
                        userId = userId,
                        productId = product.id,
                        productName = product.name.take(120),
                        brand = product.brand.take(60),
                        capacityAh = product.capacityAh.toLong(),
                        qty = deltaQty.coerceIn(1, 99).toLong(),
                        unitPrice = product.priceRial,
                        discountPercent = product.discountPercent.toLong()
                    )
                )
            }
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun updateCartQty(userId: String, productId: String, nextQty: Int): Result<Unit> {
        return try {
            val docId = "${userId}_$productId"
            if (nextQty <= 0) {
                dao.deleteCartItem(docId)
            } else {
                val existing = dao.getCartItem(docId)
                if (existing != null) {
                    dao.upsertCartItem(existing.copy(qty = nextQty.coerceIn(1, 99).toLong()))
                }
            }
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun toggleFavorite(
        userId: String,
        productId: String,
        currentlyFavorite: Boolean
    ): Result<Unit> {
        return try {
            val docId = "${userId}_$productId"
            if (currentlyFavorite) {
                dao.deleteFavorite(docId)
            } else {
                dao.upsertFavorite(
                    FavoriteEntity(
                        docId = docId,
                        userId = userId,
                        productId = productId,
                        createdAtMillis = System.currentTimeMillis()
                    )
                )
            }
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun placeOrder(
        userId: String,
        cartItems: List<CartItemDoc>,
        totalAmount: Long,
        discountAmount: Long,
        discountCode: String,
        paymentMethod: PaymentMethod,
        deliveryMethod: DeliveryMethod,
        addressSummary: String,
        currentLoyaltyPoints: Long
    ): Result<String> {
        return try {
            require(cartItems.isNotEmpty()) { "سبد خرید خالی است." }
            val safeAddress = addressSummary.trim().ifEmpty { BatteryCatalogSeed.branches.first() }.take(250)
            val safeCode = discountCode.trim().take(32)
            val orderNum = "NB-1405-${Random.nextInt(1100, 9999)}"
            val itemsCount = cartItems.sumOf { it.qty }.coerceIn(1L, 500L)
            val itemsSummary = cartItems.joinToString("، ") { "${it.productName} × ${it.qty}" }.take(400)
            val now = System.currentTimeMillis()

            db.withTransaction {
                dao.insertOrder(
                    OrderRecordEntity(
                        id = UUID.randomUUID().toString(),
                        userId = userId,
                        orderNumber = orderNum,
                        totalAmount = totalAmount.coerceAtLeast(0L),
                        discountAmount = discountAmount.coerceAtLeast(0L),
                        discountCode = safeCode,
                        status = OrderStatus.SUBMITTED.name,
                        paymentMethod = paymentMethod.name,
                        deliveryMethod = deliveryMethod.name,
                        addressSummary = safeAddress,
                        itemsCount = itemsCount,
                        itemsSummary = itemsSummary,
                        jalaliDate = "۱۴۰۵/۰۹/۲۴",
                        createdAtMillis = now
                    )
                )
                dao.clearUserCart(userId)
                val earnedPoints = itemsCount * 50L
                val nextPoints = (currentLoyaltyPoints + earnedPoints).coerceIn(0L, 10_000_000L)
                dao.updateLoyaltyPoints(userId, nextPoints, now)
            }
            Result.success(orderNum)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun advanceOrderStatus(
        userId: String,
        orderId: String,
        nextStatus: OrderStatus
    ): Result<Unit> {
        return try {
            dao.updateOrderStatus(userId, orderId, nextStatus.name)
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun adjustInventory(
        userId: String,
        productId: String,
        nextQuantity: Long,
        warehouse: String? = null
    ): Result<Unit> {
        return try {
            val docId = "${userId}_$productId"
            val clamped = nextQuantity.coerceIn(0L, 10_000L)
            if (!warehouse.isNullOrBlank()) {
                dao.updateInventoryQtyAndWarehouse(docId, clamped, warehouse.trim().take(60))
            } else {
                dao.updateInventoryQty(docId, clamped)
            }
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun createCampaign(
        userId: String,
        title: String,
        type: CampaignType,
        discountCode: String,
        discountPercent: Int,
        budgetRial: Long
    ): Result<Unit> {
        return try {
            val safeTitle = title.trim().take(100)
            require(safeTitle.isNotEmpty()) { "عنوان کمپین الزامی است." }
            dao.insertCampaign(
                CampaignEntryEntity(
                    id = UUID.randomUUID().toString(),
                    userId = userId,
                    title = safeTitle,
                    type = type.name,
                    discountCode = discountCode.trim().uppercase().take(32),
                    discountPercent = discountPercent.coerceIn(0, 90).toLong(),
                    budget = budgetRial.coerceAtLeast(0L),
                    impressions = 120L,
                    clicks = 18L,
                    conversions = 3L,
                    active = true,
                    createdAtMillis = System.currentTimeMillis()
                )
            )
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun toggleCampaignActive(
        userId: String,
        campaignId: String,
        active: Boolean
    ): Result<Unit> {
        return try {
            dao.updateCampaignActive(userId, campaignId, active)
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun submitWarrantyClaim(
        userId: String,
        serialNumber: String,
        claimType: WarrantyClaimType,
        productName: String,
        notes: String
    ): Result<Unit> {
        return try {
            val safeSerial = serialNumber.trim().take(64)
            require(safeSerial.length >= 3) { "شماره سریال باید حداقل ۳ کاراکتر باشد." }
            dao.insertWarrantyClaim(
                WarrantyClaimEntity(
                    id = UUID.randomUUID().toString(),
                    userId = userId,
                    serialNumber = safeSerial,
                    claimType = claimType.name,
                    productName = productName.trim().ifEmpty { "باتری L3 شرکت باتری نیرومند" }.take(120),
                    notes = notes.trim().take(400),
                    status = WarrantyStatus.PENDING.name,
                    createdAtMillis = System.currentTimeMillis()
                )
            )
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun addAddress(
        userId: String,
        title: String,
        city: String,
        fullAddress: String,
        phone: String,
        postalCode: String
    ): Result<Unit> {
        return try {
            val safeTitle = title.trim().take(60)
            val safeCity = city.trim().take(60)
            val safeAddr = fullAddress.trim().take(250)
            val safePhone = phone.trim().take(25)
            require(safeTitle.isNotEmpty() && safeCity.isNotEmpty() && safeAddr.length >= 3 && safePhone.length >= 5) {
                "لطفاً مشخصات آدرس را کامل وارد کنید."
            }
            dao.insertAddress(
                AddressEntity(
                    id = UUID.randomUUID().toString(),
                    userId = userId,
                    title = safeTitle,
                    city = safeCity,
                    fullAddress = safeAddr,
                    phone = safePhone,
                    postalCode = postalCode.trim().take(20),
                    defaultAddress = false,
                    createdAtMillis = System.currentTimeMillis()
                )
            )
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun addReview(
        userId: String,
        productId: String,
        authorName: String,
        rating: Int,
        comment: String
    ): Result<Unit> {
        return try {
            val safeComment = comment.trim().take(400)
            require(productId.isNotBlank() && safeComment.isNotEmpty()) {
                "متن نظر نمی‌تواند خالی باشد."
            }
            dao.insertReview(
                ProductReviewEntity(
                    id = UUID.randomUUID().toString(),
                    userId = userId,
                    productId = productId,
                    authorName = authorName.trim().ifEmpty { "خریدار تأییدشده" }.take(60),
                    rating = rating.coerceIn(1, 5).toLong(),
                    comment = safeComment,
                    createdAtMillis = System.currentTimeMillis()
                )
            )
            Result.success(Unit)
        } catch (e: CancellationException) {
            throw e
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    private fun UserAccountEntity.toModel() = UserProfileDoc(
        id = userId,
        userId = userId,
        displayName = displayName,
        email = "",
        mobileNumber = mobileNumber,
        nationalId = nationalId,
        registrationCompleted = true,
        loyaltyPoints = loyaltyPoints,
        walletBalance = walletBalance,
        onlineOrdersEnabled = onlineOrdersEnabled,
        selectedBranch = selectedBranch,
        createdAtMillis = createdAtMillis,
        updatedAtMillis = updatedAtMillis
    )

    private fun AddressEntity.toModel() = AddressDoc(
        id = id,
        title = title,
        city = city,
        fullAddress = fullAddress,
        phone = phone,
        postalCode = postalCode,
        defaultAddress = defaultAddress,
        createdAtMillis = createdAtMillis
    )

    private fun CartItemEntity.toModel() = CartItemDoc(
        id = productId,
        productId = productId,
        productName = productName,
        brand = brand,
        capacityAh = capacityAh,
        qty = qty,
        unitPrice = unitPrice,
        discountPercent = discountPercent
    )

    private fun OrderRecordEntity.toModel() = OrderRecordDoc(
        id = id,
        orderNumber = orderNumber,
        totalAmount = totalAmount,
        discountAmount = discountAmount,
        discountCode = discountCode,
        status = status,
        paymentMethod = paymentMethod,
        deliveryMethod = deliveryMethod,
        addressSummary = addressSummary,
        itemsCount = itemsCount,
        itemsSummary = itemsSummary,
        jalaliDate = jalaliDate,
        createdAtMillis = createdAtMillis
    )

    private fun InventoryEntryEntity.toModel() = InventoryEntryDoc(
        id = productId,
        productId = productId,
        productName = productName,
        warehouse = warehouse,
        quantity = quantity,
        reorderLevel = reorderLevel
    )

    private fun CampaignEntryEntity.toModel() = CampaignEntryDoc(
        id = id,
        title = title,
        type = type,
        discountCode = discountCode,
        discountPercent = discountPercent,
        budget = budget,
        impressions = impressions,
        clicks = clicks,
        conversions = conversions,
        active = active,
        createdAtMillis = createdAtMillis
    )

    private fun WarrantyClaimEntity.toModel() = WarrantyClaimDoc(
        id = id,
        serialNumber = serialNumber,
        claimType = claimType,
        productName = productName,
        notes = notes,
        status = status,
        createdAtMillis = createdAtMillis
    )

    private fun ProductReviewEntity.toModel() = ProductReviewDoc(
        id = id,
        productId = productId,
        authorName = authorName,
        rating = rating,
        comment = comment,
        createdAtMillis = createdAtMillis
    )
}
