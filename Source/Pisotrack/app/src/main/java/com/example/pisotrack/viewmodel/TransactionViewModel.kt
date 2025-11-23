package com.example.pisotrack.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.viewModelScope
import com.example.pisotrack.data.Transaction
import com.example.pisotrack.data.TransactionDatabase
import kotlinx.coroutines.launch

class TransactionViewModel(application: Application) : AndroidViewModel(application) {

    private val dao = TransactionDatabase.getDatabase(application).transactionDao()

    private val _allTransactions = MutableLiveData<List<Transaction>>()
    val allTransactions: LiveData<List<Transaction>> get() = _allTransactions

    init {
        // Load all transactions initially
        dao.getAllTransactions().observeForever { transactions ->
            _allTransactions.postValue(transactions)
        }
    }

    fun updateTransaction(transaction: Transaction) = viewModelScope.launch {
        dao.update(transaction)
    }

    fun deleteTransaction(transaction: Transaction) = viewModelScope.launch {
        dao.delete(transaction)
    }




    fun filterTransactions(
        startDate: Long?,
        endDate: Long?,
        category: String?,
        type: String?
    ) {
        viewModelScope.launch {
            val filtered = dao.getFilteredTransactions(startDate, endDate, category, type)
            _allTransactions.postValue(filtered)
        }
    }
}
