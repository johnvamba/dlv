<script setup lang="ts">
import { ref, computed } from 'vue'
import { Line } from 'vue-chartjs'
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend
} from 'chart.js'

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend
)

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

const chartData = computed(() => ({
  labels: mockData.value.map(d => d.trade_id),
  datasets: [
    {
      label: 'Price',
      backgroundColor: '#3b82f6',
      borderColor: '#3b82f6',
      data: mockData.value.map(d => d.price),
      tension: 0.4
    },
    {
      label: 'Ask',
      backgroundColor: '#10b981',
      borderColor: '#10b981',
      data: mockData.value.map(d => d.ask),
      tension: 0.4
    },
    {
      label: 'Bid',
      backgroundColor: '#f59e0b',
      borderColor: '#f59e0b',
      data: mockData.value.map(d => d.bid),
      tension: 0.4
    }
  ]
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      position: 'top' as const,
    },
    title: {
      display: true,
      text: 'Trade Price Chart'
    }
  },
  scales: {
    y: {
      beginAtZero: false
    }
  }
}
</script>

<template>
  <div class="container bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
    <div class="chart-section">
      <div class="chart-wrapper">
        <Line :data="chartData" :options="chartOptions" />
      </div>
    </div>

    <div class="table-section">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Trade ID</th>
              <th>Ask</th>
              <th>Bid</th>
              <th>Volume</th>
              <th>Price</th>
              <th>Size</th>
              <th>RFQ Volume</th>
              <th>Diff Ask/Bid</th>
              <th>Diff Ask/Price</th>
              <th>Diff Bid/Price</th>
              <th>Record Time</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="trade in mockData" :key="trade.trade_id">
              <td>{{ trade.trade_id }}</td>
              <td>{{ trade.ask.toFixed(2) }}</td>
              <td>{{ trade.bid.toFixed(2) }}</td>
              <td>{{ trade.volume }}</td>
              <td>{{ trade.price.toFixed(2) }}</td>
              <td>{{ trade.size }}</td>
              <td>{{ trade.rfq_volume }}</td>
              <td :class="{ 'positive': trade.diff_ask_bid > 0, 'negative': trade.diff_ask_bid < 0 }">
                {{ trade.diff_ask_bid.toFixed(2) }}
              </td>
              <td :class="{ 'positive': trade.diff_ask_price > 0, 'negative': trade.diff_ask_price < 0 }">
                {{ trade.diff_ask_price.toFixed(2) }}
              </td>
              <td :class="{ 'positive': trade.diff_bid_price > 0, 'negative': trade.diff_bid_price < 0 }">
                {{ trade.diff_bid_price.toFixed(2) }}
              </td>
              <td>{{ trade.record_time }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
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

.chart-section {
  background: #1e293b;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.chart-wrapper {
  height: 600px;
}

.table-section {
  background: #1e293b;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

.table-wrapper {
  overflow-x: auto;
  overflow-y: auto;
  max-height: 600px;
}

table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

thead {
  position: sticky;
  top: 0;
  background: #334155;
  z-index: 10;
}

th {
  padding: 12px 16px;
  text-align: left;
  font-weight: 600;
  color: #f1f5f9;
  border-bottom: 2px solid #475569;
  white-space: nowrap;
}

td {
  padding: 12px 16px;
  border-bottom: 1px solid #334155;
  color: #cbd5e1;
  white-space: nowrap;
}

tbody tr {
  transition: background-color 0.2s;
}

tbody tr:hover {
  background: #2d3748;
}

.positive {
  color: #10b981;
  font-weight: 500;
}

.negative {
  color: #ef4444;
  font-weight: 500;
}

@media (max-width: 1280px) {
  .container {
    grid-template-columns: 1fr;
  }

  .chart-wrapper {
    height: 400px;
  }
}
</style>
