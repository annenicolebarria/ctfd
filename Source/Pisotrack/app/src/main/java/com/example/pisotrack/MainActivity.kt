package com.example.pisotrack

import android.annotation.SuppressLint
import android.app.AlertDialog
import android.app.DatePickerDialog
import android.content.Context
import android.content.Intent
import android.os.Build
import android.os.Bundle
import android.text.TextUtils
import android.view.View
import android.widget.ArrayAdapter
import android.widget.EditText
import android.widget.ImageButton
import android.widget.ImageView
import android.widget.PopupMenu
import android.widget.Spinner
import android.widget.TextView
import android.widget.Toast
import androidx.activity.viewModels
import androidx.annotation.RequiresApi
import androidx.lifecycle.Observer
import androidx.recyclerview.widget.LinearLayoutManager
import androidx.recyclerview.widget.RecyclerView
import com.example.pisotrack.adapter.TransactionAdapter
import com.example.pisotrack.data.Transaction
import com.example.pisotrack.ui.AddEditTransactionActivity
import com.example.pisotrack.ui.LoginActivity
import com.example.pisotrack.viewmodel.TransactionViewModel
import java.time.LocalDate
import java.time.format.DateTimeFormatter
import java.util.Calendar
import androidx.core.content.edit

class MainActivity : BaseActivity() {

    private lateinit var recyclerView: RecyclerView
    private lateinit var filterBtn: ImageView
    private lateinit var adapter: TransactionAdapter

    // Get ViewModel using viewModels() delegate
    private val viewModel: TransactionViewModel by viewModels()

    @RequiresApi(Build.VERSION_CODES.O)
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_main)

        recyclerView = findViewById(R.id.recyclerView)
        filterBtn = findViewById(R.id.filterBtn)
        recyclerView.layoutManager = LinearLayoutManager(this)
        adapter = TransactionAdapter()
        recyclerView.adapter = adapter

        // Observe LiveData from ViewModel
        viewModel.allTransactions.observe(this, Observer { transactions ->
            adapter.setTransactions(transactions)
        })

        val btnAdd = findViewById<ImageButton>(R.id.btnAdd)
        btnAdd.setOnClickListener {
            startActivity(Intent(this, AddEditTransactionActivity::class.java))
        }

        filterBtn.setOnClickListener {
            showFilterDialog()
        }

        adapter.setOnDeleteClickListener { transaction ->
            showDeleteConfirmationDialog(transaction)
        }

        val moreBtn = findViewById<ImageView>(R.id.moreBtn)
        moreBtn.setOnClickListener {
            showPopupMenu(moreBtn)
        }


    }

    @RequiresApi(Build.VERSION_CODES.O)
    private fun showFilterDialog() {
        val dialogView = layoutInflater.inflate(R.layout.dialog_filter, null)

        val spinnerCategory = dialogView.findViewById<Spinner>(R.id.spinnerCategory)
        val spinnerType = dialogView.findViewById<Spinner>(R.id.spinnerType)
        val startDateET = dialogView.findViewById<EditText>(R.id.startDate)
        val endDateET = dialogView.findViewById<EditText>(R.id.endDate)

        // Set category spinner items
        val categories = listOf("All", "Transport", "Salary", "Rent")
        val categoryAdapter = ArrayAdapter(this, android.R.layout.simple_spinner_item, categories)
        categoryAdapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item)
        spinnerCategory.adapter = categoryAdapter

        // Set type spinner items
        val types = listOf("All", "Income", "Expense")
        val typeAdapter = ArrayAdapter(this, android.R.layout.simple_spinner_item, types)
        typeAdapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item)
        spinnerType.adapter = typeAdapter

        // 🟢 Attach listeners BEFORE showing the dialog
        startDateET.setOnClickListener { startDate(startDateET) }
        endDateET.setOnClickListener { endDate(endDateET) }

        val dialog = AlertDialog.Builder(this)
            .setTitle("Filter Transactions")
            .setView(dialogView)
            .setPositiveButton("Apply") { _, _ ->
                val startDateStr = startDateET.text.toString()
                val endDateStr = endDateET.text.toString()
                val category = spinnerCategory.selectedItem.toString()
                val type = spinnerType.selectedItem.toString()

                if (TextUtils.isEmpty(startDateStr) || TextUtils.isEmpty(endDateStr)) {
                    Toast.makeText(
                        this@MainActivity,
                        "You must specify start and end date.",
                        Toast.LENGTH_SHORT
                    ).show()
                    return@setPositiveButton
                }

                applyFilters(startDateStr, endDateStr, category, type)
            }
            .setNegativeButton("Cancel", null)
            .create()

        dialog.show()
    }


    @RequiresApi(Build.VERSION_CODES.O)
    private fun applyFilters(start: String, end: String, category: String, type: String) {
        val dateFormatter = DateTimeFormatter.ofPattern("yyyy-MM-dd")
        val startDate = if (start.isNotEmpty()) LocalDate.parse(start, dateFormatter) else null
        val endDate = if (end.isNotEmpty()) LocalDate.parse(end, dateFormatter) else null

        val filtered = viewModel.allTransactions.value?.filter { tx ->
            val txDate = LocalDate.parse(tx.date, dateFormatter)

            val matchDate = (startDate == null || !txDate.isBefore(startDate)) &&
                    (endDate == null || !txDate.isAfter(endDate))

            val matchCategory = category == "All" || tx.category == category
            val matchType = type == "All" || tx.type.equals(type, ignoreCase = true)

            matchDate && matchCategory && matchType
        }

        adapter.setTransactions(filtered ?: emptyList())
    }

    @SuppressLint("DefaultLocale")
    private fun startDate(etDate: TextView) {
        val calendar = Calendar.getInstance()
        val year = calendar.get(Calendar.YEAR)
        val month = calendar.get(Calendar.MONTH)
        val day = calendar.get(Calendar.DAY_OF_MONTH)

        val datePickerDialog =
            DatePickerDialog(this, { _, selectedYear, selectedMonth, selectedDay ->
                val formattedDate = String.format(
                    "%04d-%02d-%02d",
                    selectedYear,
                    selectedMonth + 1,
                    selectedDay
                )
                etDate.text = formattedDate
            }, year, month, day)

        datePickerDialog.show()
    }

    @SuppressLint("DefaultLocale")
    private fun endDate(etDate: TextView) {
        val calendar = Calendar.getInstance()
        val year = calendar.get(Calendar.YEAR)
        val month = calendar.get(Calendar.MONTH)
        val day = calendar.get(Calendar.DAY_OF_MONTH)

        val datePickerDialog =
            DatePickerDialog(this, { _, selectedYear, selectedMonth, selectedDay ->
                val formattedDate = String.format(
                    "%04d-%02d-%02d",
                    selectedYear,
                    selectedMonth + 1,
                    selectedDay
                )
                etDate.text = formattedDate
            }, year, month, day)

        datePickerDialog.show()
    }

    private fun showDeleteConfirmationDialog(transaction: Transaction) {
        AlertDialog.Builder(this)
            .setTitle("Delete Transaction")
            .setMessage("Are you sure you want to delete this transaction?")
            .setPositiveButton("Yes") { _, _ ->
                viewModel.deleteTransaction(transaction)
                Toast.makeText(this, "Transaction deleted", Toast.LENGTH_SHORT).show()
            }
            .setNegativeButton("Cancel", null)
            .create()
            .show()
    }

    private fun showPopupMenu(anchor: View) {
        val popupMenu = PopupMenu(this, anchor)
        popupMenu.menuInflater.inflate(R.menu.menu_main, popupMenu.menu)

        popupMenu.setOnMenuItemClickListener { item ->
            when (item.itemId) {
                R.id.action_logout -> {
                    showLogoutConfirmation()
                    true
                }

                R.id.action_about -> {
                    Toast.makeText(this, "PisoTrack v1.0", Toast.LENGTH_SHORT).show()
                    true
                }

                else -> false
            }
        }
        popupMenu.show();
    }

    private fun showLogoutConfirmation() {
        AlertDialog.Builder(this)
            .setTitle("Confirm Logout")
            .setMessage("Are you sure you want to log out?")
            .setPositiveButton("Yes") { _, _ ->
                val prefs = getSharedPreferences("user_prefs", Context.MODE_PRIVATE)
                prefs.edit { remove("logged_in_user") }

                startActivity(Intent(this, LoginActivity::class.java))
                finish()
            }
            .setNegativeButton("Cancel", null)
            .show()
    }

}
