<template>
  <div class="min-h-screen bg-neutral-light py-8">
    <div class="container mx-auto px-4">
      <h1 class="text-3xl font-bold text-neutral-dark mb-8">{{ translations.wallet || 'Wallet' }}</h1>

      <!-- Wallet Balance Card -->
      <div class="bg-gradient-to-br from-primary to-accent text-white rounded-2xl shadow-xl p-8 mb-8">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm opacity-90 mb-2">{{ translations.wallet_balance || 'Wallet Balance' }}</p>
            <h2 class="text-4xl font-bold">
              {{ formatCurrency(balance) }}
            </h2>
          </div>
          <div class="text-6xl opacity-20">
            💰
          </div>
        </div>
      </div>

      <!-- Transactions Section -->
      <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-neutral-light">
          <h3 class="text-xl font-semibold text-neutral-dark">
            {{ translations.transactions || 'Transactions' }}
          </h3>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="p-6">
          <div v-for="i in 3" :key="i" class="flex items-center justify-between py-4 border-b border-neutral-light animate-pulse">
            <div class="flex-1">
              <div class="h-4 bg-neutral-light rounded w-1/3 mb-2"></div>
              <div class="h-3 bg-neutral-light rounded w-1/4"></div>
            </div>
            <div class="h-4 bg-neutral-light rounded w-20"></div>
          </div>
        </div>

        <!-- Transactions List -->
        <div v-else-if="transactions.length > 0" class="divide-y divide-neutral-light">
          <div 
            v-for="transaction in transactions" 
            :key="transaction.id"
            class="p-6 hover:bg-neutral-light/30 transition"
          >
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <div class="flex items-center gap-3 mb-1">
                  <span 
                    :class="[
                      'w-8 h-8 rounded-full flex items-center justify-center text-sm',
                      transaction.type === 'credit' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'
                    ]"
                  >
                    {{ transaction.type === 'credit' ? '↓' : '↑' }}
                  </span>
                  <div>
                    <p class="font-semibold text-neutral-dark">
                      {{ transaction.description || (transaction.type === 'credit' ? 'Credit' : 'Debit') }}
                    </p>
                    <p class="text-sm text-neutral-gray">
                      {{ formatDate(transaction.created_at) }}
                    </p>
                  </div>
                </div>
              </div>
              <div 
                :class="[
                  'text-lg font-bold',
                  transaction.type === 'credit' ? 'text-green-600' : 'text-red-600'
                ]"
              >
                {{ transaction.type === 'credit' ? '+' : '-' }}{{ formatCurrency(transaction.amount) }}
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="p-12 text-center">
          <div class="text-6xl mb-4">💳</div>
          <h3 class="text-xl font-semibold text-neutral-dark mb-2">
            {{ translations.no_transactions_yet || 'No transactions yet' }}
          </h3>
          <p class="text-neutral-gray">
            {{ translations.transactions_will_appear_here || 'Your wallet transactions will appear here' }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const translations = window.translations;

const balance = ref(0);
const transactions = ref([]);
const loading = ref(true);

const fetchWalletData = async () => {
  loading.value = true;
  try {
    // Fetch balance
    const balanceResponse = await window.axios.get('/api/wallet/balance');
    balance.value = balanceResponse.data.balance || 0;

    // Fetch transactions
    const transactionsResponse = await window.axios.get('/api/wallet/transactions');
    transactions.value = transactionsResponse.data.data || (Array.isArray(transactionsResponse.data) ? transactionsResponse.data : []);
  } catch (error) {
    console.error('Error fetching wallet data:', error);
    balance.value = 0;
    transactions.value = [];
  } finally {
    loading.value = false;
  }
};

const formatCurrency = (amount) => {
  const locale = document.documentElement.dir === 'rtl' ? 'ar-SY' : 'en-US';
  return new Intl.NumberFormat(locale, {
    style: 'currency',
    currency: 'SYP',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(amount);
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  const locale = document.documentElement.dir === 'rtl' ? 'ar-SY' : 'en-US';
  return new Intl.DateTimeFormat(locale, {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(date);
};

onMounted(() => {
  fetchWalletData();
});
</script>
