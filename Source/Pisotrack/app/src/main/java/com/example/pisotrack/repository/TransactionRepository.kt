package com.example.pisotrack.repository

import com.example.pisotrack.data.Transaction
import com.example.pisotrack.data.TransactionDao

class TransactionRepository(private val dao: TransactionDao) {

    val allTransactions = dao.getAllTransactions()

    suspend fun insert(transaction: Transaction) = dao.insert(transaction)

    suspend fun update(transaction: Transaction) = dao.update(transaction)

    suspend fun delete(transaction: Transaction) = dao.delete(transaction)

    suspend fun getFilteredTransactions(
        startDate: Long?,
        endDate: Long?,
        category: String?,
        type: String?
    ): List<Transaction> {
        return dao.getFilteredTransactions(startDate, endDate, category, type)
    }
}