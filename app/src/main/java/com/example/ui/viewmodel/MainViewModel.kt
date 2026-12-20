package com.example.ui.viewmodel

import android.util.Log
import androidx.lifecycle.ViewModel
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.ViewModelProvider.AndroidViewModelFactory.Companion.APPLICATION_KEY
import androidx.lifecycle.viewModelScope
import androidx.lifecycle.viewmodel.initializer
import androidx.lifecycle.viewmodel.viewModelFactory
import com.example.data.local.BatteryDatabase
import com.example.data.repository.BatteryLocalRepository
import com.example.model.AddressDoc
import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryCategory
import com.example.model.BatteryPricing
import com.example.model.BatteryProduct
import com.example.model.CampaignEntryDoc
import com.example.model.CampaignType
import com.example.model.CartItemDoc
import com.example.model.DeliveryMethod
import com.example.model.InventoryEntryDoc
import com.example.model.OrderRecordDoc
import com.example.model.OrderStatus
import com.example.model.PaymentMethod
import com.example.model.ProductReviewDoc
import com.example.model.ProductSortOption
import com.example.model.UserProfileDoc
import com.example.model.WarrantyClaimDoc
import com.example.model.WarrantyClaimType
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.MutableSharedFlow
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.SharedFlow
import kotlinx.coroutines.flow.SharingStarted
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asSharedFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.flow.catch
import kotlinx.coroutines.flow.combine
import kotlinx.coroutines.flow.map
import kotlinx.coroutines.flow.stateIn
import kotlinx.coroutines.launch

sealed interface UiState<out T> {
    data object Loading : UiState<Nothing>
    data class Success<T>(val data: T) : UiState<T>
    data class Error(val message: String) : UiState<Nothing>
}

data class CatalogFilterState(
    val searchQuery: String = "",
    val selectedCategory: BatteryCategory = BatteryCategory.ALL,
    val selectedBrand: String = "همه",
    val sortOption: ProductSortOption = ProductSortOption.POPULAR,
    val inStockOnly: Boolean = false
)

class MainViewModel(
    private val repository: BatteryLocalRepository,
    private val currentUserId: String
) : ViewModel() {

    private val _toastMessage = MutableSharedFlow<String>(extraBufferCapacity = 8)
    val toastMessage: SharedFlow<String> = _toastMessage.asSharedFlow()

    private val _filterState = MutableStateFlow(CatalogFilterState())
    val filterState: StateFlow<CatalogFilterState> = _filterState.asStateFlow()

    private val _appliedPromoCode = MutableStateFlow("")
    val appliedPromoCode: StateFlow<String> = _appliedPromoCode.asStateFlow()

    private fun <T> Flow<T>.toUiState(label: String): StateFlow<UiState<T>> =
        map<T, UiState<T>> { UiState.Success(it) }
            .catch { error ->
                if (error is CancellationException) throw error
                Log.w(TAG, "Error observing $label", error)
                emit(UiState.Error(error.localizedMessage ?: "خطا در دریافت $label"))
            }
            .stateIn(
                scope = viewModelScope,
                started = SharingStarted.WhileSubscribed(5000L),
                initialValue = UiState.Loading
            )

    val userProfile: StateFlow<UiState<UserProfileDoc?>> =
        repository.observeUserProfile(currentUserId).toUiState("پروفایل")

    val cartItems: StateFlow<UiState<List<CartItemDoc>>> =
        repository.observeCart(currentUserId).toUiState("سبد خرید")

    val favoriteIds: StateFlow<UiState<Set<String>>> =
        repository.observeFavorites(currentUserId).toUiState("علاقه‌مندی‌ها")

    val orders: StateFlow<UiState<List<OrderRecordDoc>>> =
        repository.observeOrders(currentUserId).toUiState("سفارش‌ها")

    val inventory: StateFlow<UiState<List<InventoryEntryDoc>>> =
        repository.observeInventory(currentUserId).toUiState("انبار")

    val campaigns: StateFlow<UiState<List<CampaignEntryDoc>>> =
        repository.observeCampaigns(currentUserId).toUiState("کمپین‌ها")

    val addresses: StateFlow<UiState<List<AddressDoc>>> =
        repository.observeAddresses(currentUserId).toUiState("آدرس‌ها")

    val warrantyClaims: StateFlow<UiState<List<WarrantyClaimDoc>>> =
        repository.observeWarrantyClaims(currentUserId).toUiState("درخواست‌های گارانتی")

    val reviews: StateFlow<UiState<List<ProductReviewDoc>>> =
        repository.observeReviews(currentUserId).toUiState("نظرات")

    val filteredProducts: StateFlow<List<BatteryProduct>> = combine(
        _filterState,
        inventory
    ) { filter, invState ->
        val stockMap = (invState as? UiState.Success)?.data
            ?.associate { it.productId to it.quantity.toInt() }
            ?: emptyMap()

        BatteryCatalogSeed.products
            .filter { prod ->
                val matchesCat = filter.selectedCategory == BatteryCategory.ALL || prod.category == filter.selectedCategory
                val matchesBrand = filter.selectedBrand == "همه" || prod.brand == filter.selectedBrand
                val q = filter.searchQuery.trim()
                val matchesQuery = q.isEmpty() ||
                    prod.name.contains(q, ignoreCase = true) ||
                    prod.brand.contains(q, ignoreCase = true) ||
                    prod.capacityAh.toString().contains(q)
                val stock = stockMap[prod.id] ?: prod.defaultStock
                val matchesStock = !filter.inStockOnly || stock > 0
                matchesCat && matchesBrand && matchesQuery && matchesStock
            }
            .let { list ->
                when (filter.sortOption) {
                    ProductSortOption.POPULAR -> list.sortedByDescending { it.reviewsCount }
                    ProductSortOption.PRICE_LOW -> list.sortedBy {
                        BatteryPricing.discountedUnitPrice(it.priceRial, it.discountPercent)
                    }
                    ProductSortOption.PRICE_HIGH -> list.sortedByDescending {
                        BatteryPricing.discountedUnitPrice(it.priceRial, it.discountPercent)
                    }
                    ProductSortOption.CAPACITY_HIGH -> list.sortedByDescending { it.capacityAh }
                }
            }
    }.stateIn(
        scope = viewModelScope,
        started = SharingStarted.WhileSubscribed(5000L),
        initialValue = BatteryCatalogSeed.products
    )

    // --- FILTERS ---

    fun updateSearchQuery(query: String) {
        _filterState.value = _filterState.value.copy(searchQuery = query)
    }

    fun selectCategory(category: BatteryCategory) {
        _filterState.value = _filterState.value.copy(selectedCategory = category)
    }

    fun selectBrand(brand: String) {
        _filterState.value = _filterState.value.copy(selectedBrand = brand)
    }

    fun selectSort(sortOption: ProductSortOption) {
        _filterState.value = _filterState.value.copy(sortOption = sortOption)
    }

    fun toggleInStockOnly() {
        _filterState.value = _filterState.value.copy(inStockOnly = !_filterState.value.inStockOnly)
    }

    // --- ACTIONS ---

    fun updateIdentityProfile(
        fullName: String?,
        mobileNumber: String,
        nationalId: String,
        onComplete: () -> Unit = {}
    ) {
        viewModelScope.launch {
            repository.updateIdentityProfile(currentUserId, fullName, mobileNumber, nationalId)
                .onSuccess {
                    _toastMessage.tryEmit("اطلاعات شماره موبایل و کد ملی در پایگاه داده ذخیره شد")
                    onComplete()
                }
                .onFailure {
                    _toastMessage.tryEmit(it.localizedMessage ?: "خطا در ذخیره شماره موبایل و کد ملی")
                }
        }
    }

    fun toggleOnlineOrders(enabled: Boolean) {
        viewModelScope.launch {
            repository.toggleOnlineOrders(currentUserId, enabled)
                .onSuccess {
                    _toastMessage.tryEmit(
                        if (enabled) "دریافت سفارشات اینترنتی فعال شد"
                        else "دریافت سفارشات اینترنتی موقتاً متوقف شد"
                    )
                }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در تغییر وضعیت") }
        }
    }

    fun selectBranch(branch: String) {
        viewModelScope.launch {
            repository.selectBranch(currentUserId, branch)
                .onSuccess { _toastMessage.tryEmit("شعبه فعال به «$branch» تغییر یافت") }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در تغییر شعبه") }
        }
    }

    fun addToCart(product: BatteryProduct) {
        viewModelScope.launch {
            repository.addOrIncrementCartItem(currentUserId, product, 1)
                .onSuccess { _toastMessage.tryEmit("به سبد خرید اضافه شد: ${product.name}") }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در افزودن به سبد") }
        }
    }

    fun updateCartQty(productId: String, nextQty: Int) {
        viewModelScope.launch {
            repository.updateCartQty(currentUserId, productId, nextQty)
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در بروزرسانی تعداد") }
        }
    }

    fun toggleFavorite(productId: String, currentlyFavorite: Boolean) {
        viewModelScope.launch {
            repository.toggleFavorite(currentUserId, productId, currentlyFavorite)
                .onSuccess {
                    _toastMessage.tryEmit(
                        if (currentlyFavorite) "از علاقه‌مندی‌ها حذف شد" else "به علاقه‌مندی‌ها اضافه شد"
                    )
                }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در علاقه‌مندی‌ها") }
        }
    }

    fun resolvePromoPercent(code: String): Int {
        val clean = code.trim().uppercase()
        if (clean.isEmpty()) return 0
        BatteryCatalogSeed.builtInPromoCodes[clean]?.let { return it }
        val activeCampaigns = (campaigns.value as? UiState.Success)?.data ?: emptyList()
        return activeCampaigns.firstOrNull {
            it.active && it.discountCode.equals(clean, ignoreCase = true)
        }?.discountPercent?.toInt() ?: 0
    }

    fun applyPromoCode(code: String) {
        val pct = resolvePromoPercent(code)
        if (pct > 0) {
            _appliedPromoCode.value = code.trim().uppercase()
            _toastMessage.tryEmit("کد تخفیف ${pct}٪ با موفقیت اعمال شد")
        } else {
            _appliedPromoCode.value = ""
            _toastMessage.tryEmit("کد تخفیف معتبر نیست (نمونه: NIROO15 یا L3PRO20)")
        }
    }

    fun placeOrder(
        paymentMethod: PaymentMethod,
        deliveryMethod: DeliveryMethod,
        addressSummary: String,
        onOrderCreated: (String) -> Unit
    ) {
        val items = (cartItems.value as? UiState.Success)?.data ?: emptyList()
        if (items.isEmpty()) {
            _toastMessage.tryEmit("سبد خرید شما خالی است")
            return
        }
        val promoCode = _appliedPromoCode.value
        val promoPct = resolvePromoPercent(promoCode)
        val totals = BatteryPricing.calculateCartTotals(items, promoPct, deliveryMethod.feeRial)
        val profile = (userProfile.value as? UiState.Success)?.data

        viewModelScope.launch {
            repository.placeOrder(
                userId = currentUserId,
                cartItems = items,
                totalAmount = totals.finalTotalRial,
                discountAmount = totals.promoDiscountRial,
                discountCode = promoCode,
                paymentMethod = paymentMethod,
                deliveryMethod = deliveryMethod,
                addressSummary = addressSummary,
                currentLoyaltyPoints = profile?.loyaltyPoints ?: 0L
            ).onSuccess { orderNumber ->
                _appliedPromoCode.value = ""
                _toastMessage.tryEmit("سفارش $orderNumber با موفقیت ثبت شد")
                onOrderCreated(orderNumber)
            }.onFailure {
                _toastMessage.tryEmit(it.localizedMessage ?: "خطا در ثبت سفارش")
            }
        }
    }

    fun advanceOrderStatus(order: OrderRecordDoc) {
        val current = OrderStatus.safeValueOf(order.status)
        val next = when (current) {
            OrderStatus.SUBMITTED -> OrderStatus.PREPARING
            OrderStatus.PREPARING -> OrderStatus.SHIPPED
            OrderStatus.SHIPPED -> OrderStatus.DELIVERED
            OrderStatus.DELIVERED, OrderStatus.CANCELLED -> return
        }
        viewModelScope.launch {
            repository.advanceOrderStatus(currentUserId, order.id, next)
                .onSuccess { _toastMessage.tryEmit("وضعیت سفارش به «${next.persianTitle}» تغییر یافت") }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در تغییر وضعیت سفارش") }
        }
    }

    fun adjustStock(productId: String, nextQuantity: Long, warehouse: String? = null) {
        viewModelScope.launch {
            repository.adjustInventory(currentUserId, productId, nextQuantity, warehouse)
                .onSuccess { _toastMessage.tryEmit("موجودی انبار بروزرسانی شد") }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در بروزرسانی موجودی") }
        }
    }

    fun createCampaign(
        title: String,
        type: CampaignType,
        discountCode: String,
        discountPercent: Int,
        budgetRial: Long
    ) {
        viewModelScope.launch {
            repository.createCampaign(currentUserId, title, type, discountCode, discountPercent, budgetRial)
                .onSuccess { _toastMessage.tryEmit("کمپین «$title» در سیستم ثبت شد") }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در ثبت کمپین") }
        }
    }

    fun toggleCampaignActive(campaignId: String, active: Boolean) {
        viewModelScope.launch {
            repository.toggleCampaignActive(currentUserId, campaignId, active)
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در بروزرسانی کمپین") }
        }
    }

    fun submitWarrantyClaim(
        serialNumber: String,
        claimType: WarrantyClaimType,
        productName: String,
        notes: String
    ) {
        viewModelScope.launch {
            repository.submitWarrantyClaim(currentUserId, serialNumber, claimType, productName, notes)
                .onSuccess { _toastMessage.tryEmit("درخواست خدمات پس از فروش ثبت شد") }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در ثبت درخواست") }
        }
    }

    fun addAddress(
        title: String,
        city: String,
        fullAddress: String,
        phone: String,
        postalCode: String
    ) {
        viewModelScope.launch {
            repository.addAddress(currentUserId, title, city, fullAddress, phone, postalCode)
                .onSuccess { _toastMessage.tryEmit("آدرس جدید ذخیره شد") }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در ذخیره آدرس") }
        }
    }

    fun addReview(productId: String, rating: Int, comment: String) {
        val author = (userProfile.value as? UiState.Success)?.data?.displayName ?: "خریدار نیرومند"
        viewModelScope.launch {
            repository.addReview(currentUserId, productId, author, rating, comment)
                .onSuccess { _toastMessage.tryEmit("نظر شما ثبت شد") }
                .onFailure { _toastMessage.tryEmit(it.localizedMessage ?: "خطا در ثبت نظر") }
        }
    }

    companion object {
        private const val TAG = "MainViewModel"

        fun provideFactory(currentUserId: String): ViewModelProvider.Factory = viewModelFactory {
            initializer {
                val app = checkNotNull(this[APPLICATION_KEY]) {
                    "APPLICATION_KEY missing from CreationExtras"
                }
                val db = BatteryDatabase.getInstance(app)
                MainViewModel(BatteryLocalRepository(db), currentUserId)
            }
        }
    }
}
