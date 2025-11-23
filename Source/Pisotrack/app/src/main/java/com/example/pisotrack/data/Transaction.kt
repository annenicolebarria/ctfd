package com.example.pisotrack.data

import androidx.room.Entity
import androidx.room.PrimaryKey
import java.io.Serializable

@Entity(tableName = "transactions")
data class Transaction(
    @PrimaryKey(autoGenerate = true)
    val id: Int = 0,

    val amount: Double,
    val date: String,
    val category: String,
    val description: String,
    val type: String // "Income" or "Expense"
) : Serializable
