package com.example.pisotrack.adapter

import android.annotation.SuppressLint
import android.content.Intent
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.TextView
import androidx.recyclerview.widget.RecyclerView
import com.example.pisotrack.R
import com.example.pisotrack.data.Transaction
import com.example.pisotrack.ui.AddEditTransactionActivity

class TransactionAdapter : RecyclerView.Adapter<TransactionAdapter.TransactionViewHolder>() {

    private var transactionList: List<Transaction> = emptyList()

    // Accept a plain List, not LiveData
    @SuppressLint("NotifyDataSetChanged")
    fun setTransactions(transactions: List<Transaction>) {
        transactionList = transactions
        notifyDataSetChanged()
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): TransactionViewHolder {
        val view = LayoutInflater.from(parent.context)
            .inflate(R.layout.item_transaction, parent, false)
        return TransactionViewHolder(view)
    }

    override fun onBindViewHolder(holder: TransactionViewHolder, position: Int) {
        val transaction = transactionList[position]
        holder.bind(transaction)
    }

    override fun getItemCount(): Int = transactionList.size

    inner class TransactionViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        private val txtAmount: TextView = itemView.findViewById(R.id.tvAmount)
        private val txtCategory: TextView = itemView.findViewById(R.id.tvCategory)
        private val txtType: TextView = itemView.findViewById(R.id.tvType)
        private val txtDate: TextView = itemView.findViewById(R.id.tvDate)

        fun bind(transaction: Transaction) {
            txtAmount.text = buildString {
                append("₱")
                append(transaction.amount)
            }

            txtCategory.text = transaction.category
            txtType.text = transaction.type
            txtDate.text = transaction.date

            itemView.setOnClickListener {
                val intent = Intent(itemView.context, AddEditTransactionActivity::class.java)
                intent.putExtra("transaction", transaction)
                itemView.context.startActivity(intent)

            }

            itemView.setOnLongClickListener {
                onDeleteClick?.invoke(transaction)
                true
            }
        }
    }

    private var onDeleteClick: ((Transaction) -> Unit)? = null

    fun setOnDeleteClickListener(listener: (Transaction) -> Unit) {
        onDeleteClick = listener
    }

}
