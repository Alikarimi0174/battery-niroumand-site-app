package com.example.data.local

import android.content.Context
import androidx.room.Dao
import androidx.room.Database
import androidx.room.Entity
import androidx.room.Index
import androidx.room.Insert
import androidx.room.OnConflictStrategy
import androidx.room.PrimaryKey
import androidx.room.Query
import androidx.room.Room
import androidx.room.RoomDatabase
import kotlinx.coroutines.flow.Flow

@Entity(
    tableName = "users",
    indices = [
        Index(value = ["mobileNumber"], unique = true),
        Index(value = ["nationalId"], unique = true)
    ]
)
data class UserAccountEntity(
    @PrimaryKey val userId: String,
    val displayName: String,
    val mobileNumber: String,
    val nationalId: String,
    val loyaltyPoints: Long,
    val walletBalance: Long,
    val onlineOrdersEnabled: Boolean,
    val selectedBranch: String,
    val createdAtMillis: Long,
    val updatedAtMillis: Long
)

@Entity(tableName = "addresses")
data class AddressEntity(
    @PrimaryKey val id: String,
    val userId: String,
    val title: String,
    val city: String,
    val fullAddress: String,
    val phone: String,
    val postalCode: String,
    val defaultAddress: Boolean,
    val createdAtMillis: Long
)

@Entity(tableName = "cart_items")
data class CartItemEntity(
    @PrimaryKey val docId: String,
    val userId: String,
    val productId: String,
    val productName: String,
    val brand: String,
    val capacityAh: Long,
    val qty: Long,
    val unitPrice: Long,
    val discountPercent: Long
)

@Entity(tableName = "favorites")
data class FavoriteEntity(
    @PrimaryKey val docId: String,
    val userId: String,
    val productId: String,
    val createdAtMillis: Long
)

@Entity(tableName = "orders")
data class OrderRecordEntity(
    @PrimaryKey val id: String,
    val userId: String,
    val orderNumber: String,
    val totalAmount: Long,
    val discountAmount: Long,
    val discountCode: String,
    val status: String,
    val paymentMethod: String,
    val deliveryMethod: String,
    val addressSummary: String,
    val itemsCount: Long,
    val itemsSummary: String,
    val jalaliDate: String,
    val createdAtMillis: Long
)

@Entity(tableName = "inventory")
data class InventoryEntryEntity(
    @PrimaryKey val docId: String,
    val userId: String,
    val productId: String,
    val productName: String,
    val warehouse: String,
    val quantity: Long,
    val reorderLevel: Long
)

@Entity(tableName = "campaigns")
data class CampaignEntryEntity(
    @PrimaryKey val id: String,
    val userId: String,
    val title: String,
    val type: String,
    val discountCode: String,
    val discountPercent: Long,
    val budget: Long,
    val impressions: Long,
    val clicks: Long,
    val conversions: Long,
    val active: Boolean,
    val createdAtMillis: Long
)

@Entity(tableName = "warranty_claims")
data class WarrantyClaimEntity(
    @PrimaryKey val id: String,
    val userId: String,
    val serialNumber: String,
    val claimType: String,
    val productName: String,
    val notes: String,
    val status: String,
    val createdAtMillis: Long
)

@Entity(tableName = "reviews")
data class ProductReviewEntity(
    @PrimaryKey val id: String,
    val userId: String,
    val productId: String,
    val authorName: String,
    val rating: Long,
    val comment: String,
    val createdAtMillis: Long
)

@Dao
interface BatteryDao {
    // --- Users ---
    @Query("SELECT * FROM users WHERE userId = :userId LIMIT 1")
    fun observeUser(userId: String): Flow<UserAccountEntity?>

    @Query("SELECT * FROM users WHERE mobileNumber = :mobileNumber LIMIT 1")
    suspend fun getUserByMobile(mobileNumber: String): UserAccountEntity?

    @Query("SELECT * FROM users WHERE nationalId = :nationalId LIMIT 1")
    suspend fun getUserByNationalId(nationalId: String): UserAccountEntity?

    @Query("SELECT * FROM users WHERE userId = :userId LIMIT 1")
    suspend fun getUserById(userId: String): UserAccountEntity?

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun upsertUser(user: UserAccountEntity)

    @Query("UPDATE users SET onlineOrdersEnabled = :enabled, updatedAtMillis = :updatedAt WHERE userId = :userId")
    suspend fun updateOnlineOrders(userId: String, enabled: Boolean, updatedAt: Long)

    @Query("UPDATE users SET selectedBranch = :branch, updatedAtMillis = :updatedAt WHERE userId = :userId")
    suspend fun updateSelectedBranch(userId: String, branch: String, updatedAt: Long)

    @Query("UPDATE users SET loyaltyPoints = :points, updatedAtMillis = :updatedAt WHERE userId = :userId")
    suspend fun updateLoyaltyPoints(userId: String, points: Long, updatedAt: Long)

    @Query(
        "UPDATE users SET displayName = :displayName, mobileNumber = :mobileNumber, nationalId = :nationalId, updatedAtMillis = :updatedAt WHERE userId = :userId"
    )
    suspend fun updateUserIdentity(
        userId: String,
        displayName: String,
        mobileNumber: String,
        nationalId: String,
        updatedAt: Long
    )

    // --- Cart ---
    @Query("SELECT * FROM cart_items WHERE userId = :userId")
    fun observeCart(userId: String): Flow<List<CartItemEntity>>

    @Query("SELECT * FROM cart_items WHERE docId = :docId LIMIT 1")
    suspend fun getCartItem(docId: String): CartItemEntity?

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun upsertCartItem(item: CartItemEntity)

    @Query("DELETE FROM cart_items WHERE docId = :docId")
    suspend fun deleteCartItem(docId: String)

    @Query("DELETE FROM cart_items WHERE userId = :userId")
    suspend fun clearUserCart(userId: String)

    // --- Favorites ---
    @Query("SELECT productId FROM favorites WHERE userId = :userId")
    fun observeFavoriteIds(userId: String): Flow<List<String>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun upsertFavorite(fav: FavoriteEntity)

    @Query("DELETE FROM favorites WHERE docId = :docId")
    suspend fun deleteFavorite(docId: String)

    // --- Orders ---
    @Query("SELECT * FROM orders WHERE userId = :userId ORDER BY createdAtMillis DESC")
    fun observeOrders(userId: String): Flow<List<OrderRecordEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertOrders(orders: List<OrderRecordEntity>)

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertOrder(order: OrderRecordEntity)

    @Query("UPDATE orders SET status = :status WHERE id = :orderId AND userId = :userId")
    suspend fun updateOrderStatus(userId: String, orderId: String, status: String)

    // --- Inventory ---
    @Query("SELECT * FROM inventory WHERE userId = :userId")
    fun observeInventory(userId: String): Flow<List<InventoryEntryEntity>>

    @Query("SELECT * FROM inventory WHERE docId = :docId LIMIT 1")
    suspend fun getInventoryItem(docId: String): InventoryEntryEntity?

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertInventoryList(items: List<InventoryEntryEntity>)

    @Query("UPDATE inventory SET quantity = :quantity WHERE docId = :docId")
    suspend fun updateInventoryQty(docId: String, quantity: Long)

    @Query("UPDATE inventory SET quantity = :quantity, warehouse = :warehouse WHERE docId = :docId")
    suspend fun updateInventoryQtyAndWarehouse(docId: String, quantity: Long, warehouse: String)

    // --- Campaigns ---
    @Query("SELECT * FROM campaigns WHERE userId = :userId ORDER BY createdAtMillis DESC")
    fun observeCampaigns(userId: String): Flow<List<CampaignEntryEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertCampaigns(items: List<CampaignEntryEntity>)

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertCampaign(item: CampaignEntryEntity)

    @Query("UPDATE campaigns SET active = :active WHERE id = :campaignId AND userId = :userId")
    suspend fun updateCampaignActive(userId: String, campaignId: String, active: Boolean)

    // --- Addresses ---
    @Query("SELECT * FROM addresses WHERE userId = :userId ORDER BY createdAtMillis DESC")
    fun observeAddresses(userId: String): Flow<List<AddressEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertAddress(address: AddressEntity)

    // --- Warranty Claims ---
    @Query("SELECT * FROM warranty_claims WHERE userId = :userId ORDER BY createdAtMillis DESC")
    fun observeWarrantyClaims(userId: String): Flow<List<WarrantyClaimEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertWarrantyClaim(claim: WarrantyClaimEntity)

    // --- Reviews ---
    @Query("SELECT * FROM reviews WHERE userId = :userId ORDER BY createdAtMillis DESC")
    fun observeReviews(userId: String): Flow<List<ProductReviewEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertReview(review: ProductReviewEntity)
}

@Database(
    entities = [
        UserAccountEntity::class,
        AddressEntity::class,
        CartItemEntity::class,
        FavoriteEntity::class,
        OrderRecordEntity::class,
        InventoryEntryEntity::class,
        CampaignEntryEntity::class,
        WarrantyClaimEntity::class,
        ProductReviewEntity::class
    ],
    version = 2,
    exportSchema = false
)
abstract class BatteryDatabase : RoomDatabase() {
    abstract fun batteryDao(): BatteryDao

    companion object {
        @Volatile
        private var INSTANCE: BatteryDatabase? = null

        private val MIGRATION_1_2 = object : androidx.room.migration.Migration(1, 2) {
            override fun migrate(db: androidx.sqlite.db.SupportSQLiteDatabase) {
                val gonbad = "گنبد – محور گنبد به آزادشهر، بلوار شهید اسودی، روبروی اداره راه و ترابری، سمت راست، شرکت باتری نیرومند"
                val kalaleh = "کلاله: میدان بسیج، خیابان شعرای یکم"
                db.execSQL("UPDATE users SET selectedBranch = ?", arrayOf(gonbad))
                db.execSQL("DELETE FROM cart_items")
                db.execSQL("DELETE FROM favorites")
                db.execSQL("DELETE FROM inventory")
                db.execSQL(
                    "UPDATE addresses SET title = 'شعبه مرکزی گنبد (شرکت باتری نیرومند)', fullAddress = ? WHERE id LIKE '%_addr_default_1'",
                    arrayOf(gonbad)
                )
                db.execSQL(
                    "UPDATE addresses SET fullAddress = ? WHERE city = 'کلاله'",
                    arrayOf(kalaleh)
                )
            }
        }

        fun getInstance(context: Context): BatteryDatabase {
            return INSTANCE ?: synchronized(this) {
                INSTANCE ?: Room.databaseBuilder(
                    context.applicationContext,
                    BatteryDatabase::class.java,
                    "powerful_battery_db"
                )
                    .addMigrations(MIGRATION_1_2)
                    .build()
                    .also { INSTANCE = it }
            }
        }
    }
}
