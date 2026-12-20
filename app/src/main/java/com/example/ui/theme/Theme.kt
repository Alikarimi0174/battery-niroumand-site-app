package com.example.ui.theme

import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Shapes
import androidx.compose.material3.darkColorScheme
import androidx.compose.material3.lightColorScheme
import androidx.compose.runtime.Composable
import androidx.compose.runtime.CompositionLocalProvider
import androidx.compose.runtime.Immutable
import androidx.compose.runtime.staticCompositionLocalOf
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.LocalLayoutDirection
import androidx.compose.ui.unit.LayoutDirection
import androidx.compose.ui.unit.dp

enum class AppThemeMode(val persianLabel: String) {
    SYSTEM("سیستم"),
    LIGHT("تم سفید"),
    DARK("تم مشکی")
}

@Immutable
data class BatteryExtendedColors(
    val isDark: Boolean,
    val phosphorAccent: Color,
    val phosphorOnLight: Color,
    val cardBorder: Color,
    val mutedSurface: Color,
    val mutedText: Color,
    val success: Color,
    val warning: Color,
    val info: Color
)

val LocalBatteryColors = staticCompositionLocalOf {
    BatteryExtendedColors(
        isDark = false,
        phosphorAccent = PhosphorGreen,
        phosphorOnLight = PhosphorGreen700,
        cardBorder = LightBorder,
        mutedSurface = LightMutedSurface,
        mutedText = LightMutedForeground,
        success = StatusSuccess,
        warning = StatusWarning,
        info = StatusInfo
    )
}

private val LightColors = lightColorScheme(
    primary = PhosphorGreen700,
    onPrimary = Color.White,
    primaryContainer = PhosphorGreenTintLight,
    onPrimaryContainer = PhosphorGreenDarkText,
    secondary = LightForeground,
    onSecondary = Color.White,
    secondaryContainer = LightMutedSurface,
    onSecondaryContainer = LightForeground,
    tertiary = PhosphorGreen600,
    onTertiary = PhosphorGreenDarkText,
    background = LightBackground,
    onBackground = LightForeground,
    surface = LightSurface,
    onSurface = LightForeground,
    surfaceVariant = LightMutedSurface,
    onSurfaceVariant = LightMutedForeground,
    outline = LightBorder,
    outlineVariant = LightBorder,
    error = StatusErrorDark,
    onError = Color.White
)

private val DarkColors = darkColorScheme(
    primary = PhosphorGreen,
    onPrimary = PhosphorGreenDarkText,
    primaryContainer = PhosphorGreenTintDark,
    onPrimaryContainer = PhosphorGreen,
    secondary = DarkForeground,
    onSecondary = DarkBackground,
    secondaryContainer = DarkCardElevated,
    onSecondaryContainer = DarkForeground,
    tertiary = PhosphorGreen600,
    onTertiary = PhosphorGreenDarkText,
    background = DarkBackground,
    onBackground = DarkForeground,
    surface = DarkSurface,
    onSurface = DarkForeground,
    surfaceVariant = DarkCard,
    onSurfaceVariant = DarkMutedForeground,
    outline = DarkBorder,
    outlineVariant = DarkBorder,
    error = StatusError,
    onError = DarkBackground
)

val AppShapes = Shapes(
    extraSmall = RoundedCornerShape(8.dp),
    small = RoundedCornerShape(12.dp),
    medium = RoundedCornerShape(14.dp),
    large = RoundedCornerShape(20.dp),
    extraLarge = RoundedCornerShape(28.dp)
)

@Composable
fun PowerfulBatteryTheme(
    themeMode: AppThemeMode = AppThemeMode.SYSTEM,
    content: @Composable () -> Unit
) {
    val darkTheme = when (themeMode) {
        AppThemeMode.SYSTEM -> isSystemInDarkTheme()
        AppThemeMode.LIGHT -> false
        AppThemeMode.DARK -> true
    }

    val colorScheme = if (darkTheme) DarkColors else LightColors
    val extendedColors = if (darkTheme) {
        BatteryExtendedColors(
            isDark = true,
            phosphorAccent = PhosphorGreen,
            phosphorOnLight = PhosphorGreen,
            cardBorder = DarkBorder,
            mutedSurface = DarkCardElevated,
            mutedText = DarkMutedForeground,
            success = PhosphorGreen,
            warning = StatusWarning,
            info = StatusInfo
        )
    } else {
        BatteryExtendedColors(
            isDark = false,
            phosphorAccent = PhosphorGreen,
            phosphorOnLight = PhosphorGreen700,
            cardBorder = LightBorder,
            mutedSurface = LightMutedSurface,
            mutedText = LightMutedForeground,
            success = PhosphorGreen700,
            warning = StatusWarning,
            info = StatusInfo
        )
    }

    CompositionLocalProvider(
        LocalLayoutDirection provides LayoutDirection.Rtl,
        LocalBatteryColors provides extendedColors
    ) {
        MaterialTheme(
            colorScheme = colorScheme,
            typography = AppTypography,
            shapes = AppShapes,
            content = content
        )
    }
}
