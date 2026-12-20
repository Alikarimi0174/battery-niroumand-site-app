package com.example

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.compose.animation.Crossfade
import androidx.compose.animation.core.tween
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.WindowInsets
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.safeDrawing
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Bolt
import androidx.compose.material.icons.filled.Dashboard
import androidx.compose.material.icons.filled.Home
import androidx.compose.material.icons.filled.Storefront
import androidx.compose.material.icons.outlined.Bolt
import androidx.compose.material.icons.outlined.Dashboard
import androidx.compose.material.icons.outlined.Home
import androidx.compose.material.icons.outlined.Storefront
import androidx.compose.material3.Badge
import androidx.compose.material3.BadgedBox
import androidx.compose.material3.Icon
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.NavigationBar
import androidx.compose.material3.NavigationBarItem
import androidx.compose.material3.NavigationBarItemDefaults
import androidx.compose.material3.Scaffold
import androidx.compose.material3.SnackbarHost
import androidx.compose.material3.SnackbarHostState
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.key
import androidx.compose.runtime.mutableIntStateOf
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.vector.ImageVector
import androidx.compose.ui.platform.testTag
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.lifecycle.viewmodel.compose.viewModel
import androidx.navigation.compose.NavHost
import androidx.navigation.compose.composable
import androidx.navigation.compose.currentBackStackEntryAsState
import androidx.navigation.compose.rememberNavController
import com.example.data.firebase.configureAppCheck
import com.example.data.repository.ThemePreferencesRepository
import com.example.model.BatteryCatalogSeed
import com.example.model.BatteryPricing
import com.example.ui.screens.AiStudioScreen
import com.example.ui.screens.AuthScreen
import com.example.ui.screens.CatalogScreen
import com.example.ui.screens.DashboardScreen
import com.example.ui.screens.HomeScreen
import com.example.ui.screens.NotificationsSheet
import com.example.ui.screens.ProfileAndSettingsSheet
import com.example.ui.screens.SplashScreen
import com.example.ui.theme.AppThemeMode
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.PhosphorGreenDarkText
import com.example.ui.theme.PowerfulBatteryTheme
import com.example.ui.viewmodel.AiStudioViewModel
import com.example.ui.viewmodel.MainViewModel
import com.example.ui.viewmodel.UiState
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.launch

const val ROUTE_HOME = "home"
const val ROUTE_CATALOG = "catalog"
const val ROUTE_AI_STUDIO = "quick_advisor"
const val ROUTE_DASHBOARD = "dashboard"

private data class BottomNavTab(
    val route: String,
    val label: String,
    val selectedIcon: ImageVector,
    val unselectedIcon: ImageVector
)

private val bottomTabs = listOf(
    BottomNavTab(ROUTE_HOME, "خانه", Icons.Filled.Home, Icons.Outlined.Home),
    BottomNavTab(ROUTE_CATALOG, "فروشگاه", Icons.Filled.Storefront, Icons.Outlined.Storefront),
    BottomNavTab(ROUTE_AI_STUDIO, "مشاور سریع", Icons.Filled.Bolt, Icons.Outlined.Bolt),
    BottomNavTab(ROUTE_DASHBOARD, "داشبورد", Icons.Filled.Dashboard, Icons.Outlined.Dashboard)
)

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        // Configure App Check for Firebase AI Logic before UI or ViewModels
        configureAppCheck(this, intent)

        enableEdgeToEdge()

        val themePrefs = ThemePreferencesRepository(applicationContext)

        setContent {
            val themeMode by themePrefs.themeMode.collectAsStateWithLifecycle(initialValue = AppThemeMode.SYSTEM)
            val activeUserId by themePrefs.activeUserId.collectAsStateWithLifecycle(initialValue = null)
            var sessionHydrated by remember { mutableStateOf(false) }
            var showSplash by remember { mutableStateOf(true) }
            val scope = rememberCoroutineScope()

            LaunchedEffect(Unit) {
                themePrefs.activeUserId.first()
                sessionHydrated = true
            }

            PowerfulBatteryTheme(themeMode = themeMode) {
                Crossfade(
                    targetState = showSplash || !sessionHydrated,
                    animationSpec = tween(durationMillis = 420),
                    label = "splash_transition"
                ) { inSplash ->
                    if (inSplash) {
                        SplashScreen(
                            onSplashFinished = { showSplash = false }
                        )
                    } else {
                        val uid = activeUserId
                        if (uid.isNullOrBlank()) {
                            AuthScreen(
                                themeMode = themeMode,
                                onSelectThemeMode = { mode ->
                                    scope.launch { themePrefs.setThemeMode(mode) }
                                },
                                onAuthSuccess = { newUserId ->
                                    scope.launch { themePrefs.setActiveUserId(newUserId) }
                                }
                            )
                        } else {
                            key(uid) {
                                AuthenticatedAppShell(
                                    currentUserId = uid,
                                    themeMode = themeMode,
                                    onSelectThemeMode = { mode ->
                                        scope.launch { themePrefs.setThemeMode(mode) }
                                    },
                                    onSignOut = {
                                        scope.launch { themePrefs.setActiveUserId(null) }
                                    }
                                )
                            }
                        }
                    }
                }
            }
        }
    }
}

@Composable
private fun AuthenticatedAppShell(
    currentUserId: String,
    themeMode: AppThemeMode,
    onSelectThemeMode: (AppThemeMode) -> Unit,
    onSignOut: () -> Unit
) {
    val ext = LocalBatteryColors.current
    val mainViewModel: MainViewModel = viewModel(
        key = currentUserId,
        factory = MainViewModel.provideFactory(currentUserId)
    )
    val aiViewModel: AiStudioViewModel = viewModel(
        key = "ai_$currentUserId",
        factory = AiStudioViewModel.provideFactory()
    )

    val navController = rememberNavController()
    val backStackEntry by navController.currentBackStackEntryAsState()
    val currentRoute = backStackEntry?.destination?.route ?: ROUTE_HOME

    val snackbarHostState = remember { SnackbarHostState() }
    LaunchedEffect(mainViewModel) {
        mainViewModel.toastMessage.collect { msg ->
            snackbarHostState.showSnackbar(msg)
        }
    }

    val profileState by mainViewModel.userProfile.collectAsStateWithLifecycle()
    val cartState by mainViewModel.cartItems.collectAsStateWithLifecycle()
    val favState by mainViewModel.favoriteIds.collectAsStateWithLifecycle()
    val ordersState by mainViewModel.orders.collectAsStateWithLifecycle()
    val inventoryState by mainViewModel.inventory.collectAsStateWithLifecycle()
    val campaignsState by mainViewModel.campaigns.collectAsStateWithLifecycle()
    val addressesState by mainViewModel.addresses.collectAsStateWithLifecycle()
    val claimsState by mainViewModel.warrantyClaims.collectAsStateWithLifecycle()
    val reviewsState by mainViewModel.reviews.collectAsStateWithLifecycle()
    val filterState by mainViewModel.filterState.collectAsStateWithLifecycle()
    val filteredProducts by mainViewModel.filteredProducts.collectAsStateWithLifecycle()
    val appliedPromoCode by mainViewModel.appliedPromoCode.collectAsStateWithLifecycle()

    val profile = (profileState as? UiState.Success)?.data
    val cartItems = (cartState as? UiState.Success)?.data ?: emptyList()
    val favoriteIds = (favState as? UiState.Success)?.data ?: emptySet()
    val orders = (ordersState as? UiState.Success)?.data ?: emptyList()
    val inventory = (inventoryState as? UiState.Success)?.data ?: emptyList()
    val campaigns = (campaignsState as? UiState.Success)?.data ?: emptyList()
    val addresses = (addressesState as? UiState.Success)?.data ?: emptyList()
    val claims = (claimsState as? UiState.Success)?.data ?: emptyList()
    val reviews = (reviewsState as? UiState.Success)?.data ?: emptyList()
    val inventoryMap = remember(inventory) { inventory.associate { it.productId to it.quantity.toInt() } }

    var dashboardTabIndex by remember { mutableIntStateOf(0) }
    var showProfileSheet by remember { mutableStateOf(false) }
    var showNotificationsSheet by remember { mutableStateOf(false) }

    val navigateTab: (String) -> Unit = { route ->
        navController.navigate(route) {
            popUpTo(ROUTE_HOME) { saveState = true }
            launchSingleTop = true
            restoreState = true
        }
    }

    Scaffold(
        contentWindowInsets = WindowInsets.safeDrawing,
        snackbarHost = { SnackbarHost(hostState = snackbarHostState) },
        bottomBar = {
            NavigationBar(
                containerColor = MaterialTheme.colorScheme.surface,
                contentColor = MaterialTheme.colorScheme.onSurface
            ) {
                bottomTabs.forEach { tab ->
                    val selected = currentRoute == tab.route
                    val cartCount = cartItems.sumOf { it.qty.toInt() }
                    NavigationBarItem(
                        selected = selected,
                        onClick = { navigateTab(tab.route) },
                        modifier = Modifier.testTag("nav_${tab.route}"),
                        icon = {
                            if (tab.route == ROUTE_CATALOG && cartCount > 0) {
                                BadgedBox(
                                    badge = {
                                        Badge(
                                            containerColor = PhosphorGreen,
                                            contentColor = PhosphorGreenDarkText
                                        ) {
                                            Text(BatteryPricing.toPersianDigits(cartCount.toString()))
                                        }
                                    }
                                ) {
                                    Icon(
                                        imageVector = if (selected) tab.selectedIcon else tab.unselectedIcon,
                                        contentDescription = tab.label
                                    )
                                }
                            } else {
                                Icon(
                                    imageVector = if (selected) tab.selectedIcon else tab.unselectedIcon,
                                    contentDescription = tab.label
                                )
                            }
                        },
                        label = { Text(tab.label, style = MaterialTheme.typography.labelSmall) },
                        colors = NavigationBarItemDefaults.colors(
                            selectedIconColor = if (ext.isDark) PhosphorGreenDarkText else Color.White,
                            selectedTextColor = ext.phosphorOnLight,
                            indicatorColor = if (ext.isDark) PhosphorGreen else MaterialTheme.colorScheme.secondary,
                            unselectedIconColor = ext.mutedText,
                            unselectedTextColor = ext.mutedText
                        )
                    )
                }
            }
        }
    ) { innerPadding ->
        Box(
            modifier = Modifier
                .fillMaxSize()
                .padding(innerPadding)
        ) {
            NavHost(
                navController = navController,
                startDestination = ROUTE_HOME
            ) {
                composable(ROUTE_HOME) {
                    HomeScreen(
                        profile = profile,
                        favoriteIds = favoriteIds,
                        inventoryMap = inventoryMap,
                        onToggleOnlineOrders = mainViewModel::toggleOnlineOrders,
                        onOpenStore = { navigateTab(ROUTE_CATALOG) },
                        onOpenCategory = { category ->
                            mainViewModel.selectCategory(category)
                            navigateTab(ROUTE_CATALOG)
                        },
                        onOpenQuickAdvisor = { navigateTab(ROUTE_AI_STUDIO) },
                        onOpenDashboardTab = { idx ->
                            dashboardTabIndex = idx
                            navigateTab(ROUTE_DASHBOARD)
                        },
                        onOpenProductDetail = { prod ->
                            mainViewModel.selectCategory(prod.category)
                            navigateTab(ROUTE_CATALOG)
                        },
                        onAddToCart = mainViewModel::addToCart,
                        onToggleFavorite = { pid -> mainViewModel.toggleFavorite(pid, pid in favoriteIds) },
                        onToggleTheme = {
                            val next = if (ext.isDark) AppThemeMode.LIGHT else AppThemeMode.DARK
                            onSelectThemeMode(next)
                        },
                        onOpenNotifications = { showNotificationsSheet = true },
                        onOpenProfile = { showProfileSheet = true }
                    )
                }

                composable(ROUTE_CATALOG) {
                    CatalogScreen(
                        selectedBranch = profile?.selectedBranch ?: BatteryCatalogSeed.branches.first(),
                        filterState = filterState,
                        products = filteredProducts,
                        favoriteIds = favoriteIds,
                        inventoryMap = inventoryMap,
                        cartItems = cartItems,
                        appliedPromoCode = appliedPromoCode,
                        appliedPromoPercent = mainViewModel.resolvePromoPercent(appliedPromoCode),
                        addresses = addresses,
                        reviews = reviews,
                        onSelectBranch = mainViewModel::selectBranch,
                        onSearchChange = mainViewModel::updateSearchQuery,
                        onSelectCategory = mainViewModel::selectCategory,
                        onSelectBrand = mainViewModel::selectBrand,
                        onSelectSort = mainViewModel::selectSort,
                        onToggleInStockOnly = mainViewModel::toggleInStockOnly,
                        onAddToCart = mainViewModel::addToCart,
                        onUpdateCartQty = mainViewModel::updateCartQty,
                        onToggleFavorite = { pid -> mainViewModel.toggleFavorite(pid, pid in favoriteIds) },
                        onApplyPromoCode = mainViewModel::applyPromoCode,
                        onPlaceOrder = mainViewModel::placeOrder,
                        onAddReview = mainViewModel::addReview,
                        onOpenAiBatteryAdvisor = { navigateTab(ROUTE_AI_STUDIO) }
                    )
                }

                composable(ROUTE_AI_STUDIO) {
                    AiStudioScreen(
                        viewModel = aiViewModel,
                        onAddToCart = mainViewModel::addToCart
                    )
                }

                composable(ROUTE_DASHBOARD) {
                    DashboardScreen(
                        selectedTabIndex = dashboardTabIndex,
                        onSelectTabIndex = { dashboardTabIndex = it },
                        orders = orders,
                        inventory = inventory,
                        campaigns = campaigns,
                        warrantyClaims = claims,
                        cartItemsCount = cartItems.sumOf { it.qty.toInt() },
                        onAdvanceOrderStatus = mainViewModel::advanceOrderStatus,
                        onAdjustStock = mainViewModel::adjustStock,
                        onCreateCampaign = mainViewModel::createCampaign,
                        onToggleCampaignActive = mainViewModel::toggleCampaignActive,
                        onSubmitWarrantyClaim = mainViewModel::submitWarrantyClaim
                    )
                }
            }
        }
    }

    if (showProfileSheet) {
        val favProducts = BatteryCatalogSeed.products.filter { it.id in favoriteIds }
        ProfileAndSettingsSheet(
            profile = profile,
            themeMode = themeMode,
            addresses = addresses,
            favoriteProducts = favProducts,
            inventoryMap = inventoryMap,
            onSelectThemeMode = onSelectThemeMode,
            onSaveIdentity = { name, mobile, nid ->
                mainViewModel.updateIdentityProfile(name.ifBlank { null }, mobile, nid)
            },
            onAddAddress = mainViewModel::addAddress,
            onAddToCart = mainViewModel::addToCart,
            onToggleFavorite = { pid -> mainViewModel.toggleFavorite(pid, pid in favoriteIds) },
            onSignOut = onSignOut,
            onDismiss = { showProfileSheet = false }
        )
    }

    if (showNotificationsSheet) {
        NotificationsSheet(
            onApplyPromoCode = { code ->
                mainViewModel.applyPromoCode(code)
                navigateTab(ROUTE_CATALOG)
            },
            onDismiss = { showNotificationsSheet = false }
        )
    }
}
