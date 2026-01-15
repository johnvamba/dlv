<script setup lang="ts">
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

defineProps<Props>()
</script>

<template>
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
            <th>Record Time</th>
            <th>Diff Ask/Bid</th>
            <th>Diff Ask/Price</th>
            <th>Diff Bid/Price</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="trade in data" :key="trade.trade_id">
            <td>{{ trade.trade_id }}</td>
            <td>{{ trade.ask.toFixed(2) }}</td>
            <td>{{ trade.bid.toFixed(2) }}</td>
            <td>{{ trade.volume }}</td>
            <td>{{ trade.price.toFixed(2) }}</td>
            <td>{{ trade.size }}</td>
            <td>{{ trade.rfq_volume }}</td>
            <td>{{ trade.record_time }}</td>
            <td :class="{ 'positive': trade.diff_ask_bid > 0, 'negative': trade.diff_ask_bid < 0 }">
              {{ trade.diff_ask_bid.toFixed(2) }}
            </td>
            <td :class="{ 'positive': trade.diff_ask_price > 0, 'negative': trade.diff_ask_price < 0 }">
              {{ trade.diff_ask_price.toFixed(2) }}
            </td>
            <td :class="{ 'positive': trade.diff_bid_price > 0, 'negative': trade.diff_bid_price < 0 }">
              {{ trade.diff_bid_price.toFixed(2) }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style scoped>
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
</style>
