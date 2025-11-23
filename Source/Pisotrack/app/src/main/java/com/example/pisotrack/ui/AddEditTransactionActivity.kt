package com.example.pisotrack.ui

import android.annotation.SuppressLint
import android.app.DatePickerDialog
import android.os.Build
import android.os.Bundle
import android.widget.ArrayAdapter
import android.widget.Button
import android.widget.EditText
import android.widget.ImageView
import android.widget.RadioButton
import android.widget.RadioGroup
import android.widget.Spinner
import android.widget.TextView
import android.widget.Toast
import androidx.annotation.RequiresApi
import androidx.lifecycle.lifecycleScope
import com.example.pisotrack.BaseActivity
import com.example.pisotrack.R
import com.example.pisotrack.data.Transaction
import com.example.pisotrack.data.TransactionDatabase
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.launch
import kotlinx.coroutines.withContext
import java.util.Calendar

class AddEditTransactionActivity : BaseActivity() {

    private lateinit var etAmount: EditText
    private lateinit var etDate: EditText
    private lateinit var spinnerCategory: Spinner
    private lateinit var etDescription: EditText
    private lateinit var rgType: RadioGroup
    private lateinit var rbIncome: RadioButton
    private lateinit var rbExpense: RadioButton
    private lateinit var btnSave: Button
    private lateinit var backBtn: ImageView
    private lateinit var tvFormTitle: TextView

    @RequiresApi(Build.VERSION_CODES.TIRAMISU)
    @SuppressLint("DefaultLocale")
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_add_edit_transaction)

        etAmount = findViewById(R.id.etAmount)
        etDate = findViewById(R.id.etDate)
        spinnerCategory = findViewById(R.id.spinnerCategory)
        etDescription = findViewById(R.id.etDescription)
        rgType = findViewById(R.id.rgType)
        rbIncome = findViewById(R.id.rbIncome)
        rbExpense = findViewById(R.id.rbExpense)
        btnSave = findViewById(R.id.btnSave)
        backBtn = findViewById(R.id.backBtn)
        tvFormTitle = findViewById(R.id.tvFormTitle)

        var existingTransaction: Transaction? = null
        // Setup Spinner with categories (Transport, Salary, Rent)
        val categories = arrayOf("Transport", "Salary", "Rent")
        val adapter = ArrayAdapter(this, android.R.layout.simple_spinner_item, categories)

        if (intent.hasExtra("transaction")) {
            existingTransaction =
                intent.getSerializableExtra("transaction", Transaction::class.java)


            // Fill form with existing data
            etAmount.setText(existingTransaction?.amount.toString())
            etDate.setText(existingTransaction?.date)
            etDescription.setText(existingTransaction?.description)
            spinnerCategory.setSelection(adapter.getPosition(existingTransaction?.category))

            if (existingTransaction?.type == "Income") {
                rbIncome.isChecked = true
            } else {
                rbExpense.isChecked = true
            }

            btnSave.text = "Update"
            tvFormTitle.text = "Edit Transaction"
        }

        adapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item)
        spinnerCategory.adapter = adapter

        backBtn.setOnClickListener { finish() }

        etDate.setOnClickListener {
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
                    etDate.setText(formattedDate)
                }, year, month, day)

            datePickerDialog.show()
        }

        btnSave.setOnClickListener {
            val amountText = etAmount.text.toString()
            val dateText = etDate.text.toString()
            val category = spinnerCategory.selectedItem.toString()
            val description = etDescription.text.toString()
            val type = when (rgType.checkedRadioButtonId) {
                R.id.rbIncome -> "Income"
                R.id.rbExpense -> "Expense"
                else -> ""
            }

            if (amountText.isBlank() || dateText.isBlank() || type.isBlank()) {
                Toast.makeText(this, "Please fill in all required fields", Toast.LENGTH_SHORT)
                    .show()
                return@setOnClickListener
            }

            val transaction = Transaction(
                id = existingTransaction?.id
                    ?: 0, // For update, keep ID; else it will be auto-generated
                amount = amountText.toDouble(),
                category = category,
                date = dateText,
                type = type,
                description = description
            )

            lifecycleScope.launch {
                val db = TransactionDatabase.getDatabase(applicationContext)
                val dao = db.transactionDao()

                if (existingTransaction != null) {
                    dao.update(transaction)
                    withContext(Dispatchers.Main) {
                        Toast.makeText(
                            this@AddEditTransactionActivity,
                            "Transaction updated",
                            Toast.LENGTH_SHORT
                        ).show()
                    }
                } else {
                    dao.insert(transaction)
                    withContext(Dispatchers.Main) {
                        Toast.makeText(
                            this@AddEditTransactionActivity,
                            "Transaction saved",
                            Toast.LENGTH_SHORT
                        ).show()
                    }
                }
                finish()
            }
        }

    }
}
