<script setup lang="ts">
import { computed } from 'vue'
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

interface Props {
  data: TradeData[]
}

const props = defineProps<Props>()

const chartData = computed(() => ({
  labels: props.data.map(d => d.trade_id),
  datasets: [
    {
      label: 'Price',
      backgroundColor: '#3b82f6',
      borderColor: '#3b82f6',
      data: props.data.map(d => d.price),
      tension: 0.4
    },
    {
      label: 'Ask',
      backgroundColor: '#10b981',
      borderColor: '#10b981',
      data: props.data.map(d => d.ask),
      tension: 0.4
    },
    {
      label: 'Bid',
      backgroundColor: '#f59e0b',
      borderColor: '#f59e0b',
      data: props.data.map(d => d.bid),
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
  <div class="chart-section">
    <div class="chart-wrapper">
      <Line :data="chartData" :options="chartOptions" />
    </div>
  </div>
</template>

<style scoped>
.chart-section {
  background: #1e293b;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.chart-wrapper {
  height: 600px;
}

@media (max-width: 1280px) {
  .chart-wrapper {
    height: 400px;
  }
}
</style>
