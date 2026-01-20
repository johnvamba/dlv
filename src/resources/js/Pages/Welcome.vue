<script setup lang="ts">
import { ref, onMounted } from 'vue'
import ChartTemplate from '../Components/Chart.vue'
import TableTemplate from '../Components/Table.vue'

interface TradeData {
  trade_id: string
  ask: number
  bid: number
  volume: number
  price: number
  size: number
  rfq_volume: number
  record_time: string
  diff_ask_bid: number
  diff_ask_price: number
  diff_bid_price: number
}

const mockData = ref<TradeData[]>([
  {
    trade_id: 'T001',
    ask: 100.50,
    bid: 100.30,
    volume: 1500,
    price: 100.40,
    size: 250,
    rfq_volume: 1200,
    record_time: '2026-01-14 10:30:15',
    diff_ask_bid: 0.20,
    diff_ask_price: 0.10,
    diff_bid_price: -0.10
  },
  {
    trade_id: 'T002',
    ask: 101.20,
    bid: 100.95,
    volume: 1800,
    price: 101.05,
    size: 300,
    rfq_volume: 1450,
    record_time: '2026-01-14 10:31:20',
    diff_ask_bid: 0.25,
    diff_ask_price: 0.15,
    diff_bid_price: 0.10
  },
  {
    trade_id: 'T003',
    ask: 100.80,
    bid: 100.60,
    volume: 2100,
    price: 100.70,
    size: 320,
    rfq_volume: 1600,
    record_time: '2026-01-14 10:32:45',
    diff_ask_bid: 0.20,
    diff_ask_price: -0.35,
    diff_bid_price: -0.35
  },
  {
    trade_id: 'T004',
    ask: 101.50,
    bid: 101.25,
    volume: 1950,
    price: 101.35,
    size: 280,
    rfq_volume: 1550,
    record_time: '2026-01-14 10:33:30',
    diff_ask_bid: 0.25,
    diff_ask_price: 0.65,
    diff_bid_price: 0.65
  },
  {
    trade_id: 'T005',
    ask: 101.80,
    bid: 101.55,
    volume: 2200,
    price: 101.65,
    size: 350,
    rfq_volume: 1800,
    record_time: '2026-01-14 10:34:50',
    diff_ask_bid: 0.25,
    diff_ask_price: 0.30,
    diff_bid_price: 0.30
  },
  {
    trade_id: 'T006',
    ask: 102.10,
    bid: 101.85,
    volume: 2400,
    price: 101.95,
    size: 380,
    rfq_volume: 1950,
    record_time: '2026-01-14 10:35:25',
    diff_ask_bid: 0.25,
    diff_ask_price: 0.30,
    diff_bid_price: 0.30
  },
  {
    trade_id: 'T007',
    ask: 101.90,
    bid: 101.70,
    volume: 2150,
    price: 101.80,
    size: 340,
    rfq_volume: 1750,
    record_time: '2026-01-14 10:36:40',
    diff_ask_bid: 0.20,
    diff_ask_price: -0.15,
    diff_bid_price: -0.15
  },
  {
    trade_id: 'T008',
    ask: 102.30,
    bid: 102.05,
    volume: 2500,
    price: 102.15,
    size: 400,
    rfq_volume: 2100,
    record_time: '2026-01-14 10:37:55',
    diff_ask_bid: 0.25,
    diff_ask_price: 0.35,
    diff_bid_price: 0.35
  }
])

const trade = ref<TradeData[]>([]);
const pagination = ref<array>([]);

const loading = ref<boolean>(false);

const error = ref<string | null>(null);

onMounted(() => {
  fetchTrades();
});

const fetchTrades = async(): Promise<void> => {
  loading.value = true;
  error.value = null

  try {
    const response = await axios.get<Tick[]>('/api/trades');
    trade.value = response.data.data;
  } catch (err) {
    const axiosError = err as axiosError;
    error.value = "Failed to load resource"
  } finally {
    loading.value = false;
  }
}

</script>

<template>
  <div class="container">
    <ChartTemplate :data="trade" :loading="loading"/>
    <TableTemplate :data="trade" :loading="loading"/>
  </div>
</template>

<style scoped>
.container {
  display: grid;
  grid-template-columns: 1fr 1.5fr;
  gap: 24px;
  padding: 24px;
  min-height: 100vh;
  background: #0f172a;
}

</style>
