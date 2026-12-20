package com.example.ui.screens

import androidx.compose.animation.core.Animatable
import androidx.compose.animation.core.LinearEasing
import androidx.compose.animation.core.RepeatMode
import androidx.compose.animation.core.animateFloat
import androidx.compose.animation.core.infiniteRepeatable
import androidx.compose.animation.core.rememberInfiniteTransition
import androidx.compose.animation.core.tween
import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.Canvas
import androidx.compose.foundation.Image
import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxHeight
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.navigationBarsPadding
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.statusBarsPadding
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Bolt
import androidx.compose.material3.Icon
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Surface
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.remember
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.alpha
import androidx.compose.ui.draw.clip
import androidx.compose.ui.draw.drawBehind
import androidx.compose.ui.draw.scale
import androidx.compose.ui.graphics.Brush
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.StrokeCap
import androidx.compose.ui.graphics.drawscope.Stroke
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.testTag
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextAlign
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.example.R
import com.example.ui.components.FernlyEasing
import com.example.ui.theme.LocalBatteryColors
import com.example.ui.theme.PhosphorGreen
import com.example.ui.theme.SahelFontFamily
import com.example.ui.theme.VazirCodeStyle
import kotlinx.coroutines.delay
import kotlinx.coroutines.launch

@Composable
fun SplashScreen(
    onSplashFinished: () -> Unit
) {
    val ext = LocalBatteryColors.current

    val logoScale = remember { Animatable(0.76f) }
    val contentAlpha = remember { Animatable(0f) }
    val progressAnim = remember { Animatable(0f) }

    val infiniteTransition = rememberInfiniteTransition(label = "splash_phosphor_glow")
    val glowPulse by infiniteTransition.animateFloat(
        initialValue = 0.28f,
        targetValue = 0.78f,
        animationSpec = infiniteRepeatable(
            animation = tween(durationMillis = 1200, easing = FernlyEasing),
            repeatMode = RepeatMode.Reverse
        ),
        label = "glowPulse"
    )
    val haloScale by infiniteTransition.animateFloat(
        initialValue = 0.94f,
        targetValue = 1.14f,
        animationSpec = infiniteRepeatable(
            animation = tween(durationMillis = 1200, easing = FernlyEasing),
            repeatMode = RepeatMode.Reverse
        ),
        label = "haloScale"
    )
    val ringRotation by infiniteTransition.animateFloat(
        initialValue = 0f,
        targetValue = 360f,
        animationSpec = infiniteRepeatable(
            animation = tween(durationMillis = 2800, easing = LinearEasing),
            repeatMode = RepeatMode.Restart
        ),
        label = "ringRotation"
    )

    LaunchedEffect(Unit) {
        launch {
            logoScale.animateTo(
                targetValue = 1f,
                animationSpec = tween(durationMillis = 700, easing = FernlyEasing)
            )
        }
        launch {
            contentAlpha.animateTo(
                targetValue = 1f,
                animationSpec = tween(durationMillis = 650, easing = FernlyEasing)
            )
        }
        launch {
            progressAnim.animateTo(
                targetValue = 1f,
                animationSpec = tween(durationMillis = 1700, easing = FernlyEasing)
            )
        }
        delay(1850L)
        onSplashFinished()
    }

    Box(
        modifier = Modifier
            .fillMaxSize()
            .background(MaterialTheme.colorScheme.background)
            .statusBarsPadding()
            .navigationBarsPadding()
            .testTag("splash_screen")
    ) {
        // Subtle ambient phosphor radial glow across the center
        Box(
            modifier = Modifier
                .fillMaxSize()
                .drawBehind {
                    drawCircle(
                        brush = Brush.radialGradient(
                            colors = listOf(
                                PhosphorGreen.copy(alpha = if (ext.isDark) glowPulse * 0.28f else glowPulse * 0.20f),
                                Color.Transparent
                            )
                        ),
                        radius = size.minDimension * 0.56f * haloScale
                    )
                }
        )

        Column(
            modifier = Modifier
                .align(Alignment.Center)
                .padding(horizontal = 24.dp)
                .alpha(contentAlpha.value),
            horizontalAlignment = Alignment.CenterHorizontally,
            verticalArrangement = Arrangement.spacedBy(18.dp)
        ) {
            // Animated Phosphor Green Energy Ring + Brand Logo
            Box(
                modifier = Modifier
                    .size(188.dp)
                    .scale(logoScale.value),
                contentAlignment = Alignment.Center
            ) {
                Canvas(modifier = Modifier.fillMaxSize()) {
                    val outerRadius = size.minDimension / 2f
                    drawCircle(
                        brush = Brush.radialGradient(
                            colors = listOf(
                                PhosphorGreen.copy(alpha = glowPulse * 0.52f),
                                PhosphorGreen.copy(alpha = glowPulse * 0.14f),
                                Color.Transparent
                            )
                        ),
                        radius = outerRadius * haloScale
                    )
                    drawArc(
                        brush = Brush.sweepGradient(
                            colors = listOf(
                                Color.Transparent,
                                PhosphorGreen.copy(alpha = 0.9f),
                                PhosphorGreen.copy(alpha = 0.25f),
                                Color.Transparent
                            )
                        ),
                        startAngle = ringRotation,
                        sweepAngle = 210f,
                        useCenter = false,
                        style = Stroke(width = 4.dp.toPx(), cap = StrokeCap.Round)
                    )
                }

                Box(
                    modifier = Modifier
                        .size(134.dp)
                        .clip(RoundedCornerShape(32.dp))
                        .background(Color(0xFF0A0E0B))
                        .border(
                            width = 1.6.dp,
                            color = PhosphorGreen.copy(alpha = glowPulse),
                            shape = RoundedCornerShape(32.dp)
                        )
                        .padding(16.dp),
                    contentAlignment = Alignment.Center
                ) {
                    Image(
                        painter = painterResource(id = R.drawable.img_brand_logo),
                        contentDescription = "لوگوی باتری نیرومند",
                        modifier = Modifier.fillMaxSize(),
                        contentScale = ContentScale.Fit
                    )
                }
            }

            Column(
                horizontalAlignment = Alignment.CenterHorizontally,
                verticalArrangement = Arrangement.spacedBy(10.dp)
            ) {
                Text(
                    text = "باتری نیرومند",
                    style = MaterialTheme.typography.displaySmall.copy(
                        fontFamily = SahelFontFamily,
                        fontWeight = FontWeight.Black,
                        fontSize = 34.sp
                    ),
                    color = MaterialTheme.colorScheme.onBackground,
                    textAlign = TextAlign.Center
                )

                Surface(
                    shape = CircleShape,
                    color = PhosphorGreen.copy(alpha = if (ext.isDark) 0.16f else 0.22f),
                    border = BorderStroke(1.2.dp, ext.phosphorOnLight.copy(alpha = 0.55f))
                ) {
                    Row(
                        modifier = Modifier.padding(horizontal = 20.dp, vertical = 9.dp),
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(8.dp)
                    ) {
                        Icon(
                            imageVector = Icons.Filled.Bolt,
                            contentDescription = null,
                            tint = ext.phosphorOnLight,
                            modifier = Modifier.size(20.dp)
                        )
                        Text(
                            text = "اعتماد، قدرت، حرکت",
                            style = MaterialTheme.typography.titleLarge.copy(
                                fontFamily = SahelFontFamily,
                                fontWeight = FontWeight.Black,
                                fontSize = 19.sp
                            ),
                            color = ext.phosphorOnLight,
                            modifier = Modifier.testTag("splash_slogan_text")
                        )
                    }
                }
            }
        }

        // Bottom Energy Charge Bar & Monospaced Build Tag
        Column(
            modifier = Modifier
                .align(Alignment.BottomCenter)
                .padding(horizontal = 36.dp, vertical = 28.dp)
                .alpha(contentAlpha.value),
            horizontalAlignment = Alignment.CenterHorizontally,
            verticalArrangement = Arrangement.spacedBy(10.dp)
        ) {
            Box(
                modifier = Modifier
                    .width(180.dp)
                    .height(6.dp)
                    .clip(CircleShape)
                    .background(ext.mutedSurface)
            ) {
                Box(
                    modifier = Modifier
                        .fillMaxWidth(progressAnim.value)
                        .fillMaxHeight()
                        .clip(CircleShape)
                        .background(PhosphorGreen)
                )
            }
            Text(
                text = "POWERFUL BATTERY • ENERGY OS",
                style = VazirCodeStyle.copy(fontSize = 11.sp),
                color = ext.mutedText
            )
            Spacer(modifier = Modifier.height(4.dp))
        }
    }
}
