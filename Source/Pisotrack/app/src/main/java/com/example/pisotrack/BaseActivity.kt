package com.example.pisotrack

import android.os.Bundle
import android.view.View
import androidx.appcompat.app.AppCompatActivity
import androidx.core.content.ContextCompat
import androidx.core.view.WindowCompat

open class BaseActivity : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        val window = window
        val whiteColor = ContextCompat.getColor(this, R.color.white)

        // Set background color of status bar to white
        window.statusBarColor = whiteColor

        // Ensure layout fits system windows (if using edge-to-edge)
        WindowCompat.setDecorFitsSystemWindows(window, true)

        // Set status bar icons to dark (for light background)
        window.decorView.systemUiVisibility =
            window.decorView.systemUiVisibility or View.SYSTEM_UI_FLAG_LIGHT_STATUS_BAR
    }
}
