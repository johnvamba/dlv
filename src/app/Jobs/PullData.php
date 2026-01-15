<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Tick;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PullData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 5;

    private const ENDPOINT = 'https://api.exchange.coinbase.com/products/BTC-USDT/ticker';

    /**
     * Execute the job.
     */
    public function handle(): Tick | null
    {
        //
        $response = Http::timeout(3)->get(self::ENDPOINT);

        if (! $response->ok()) {
            Log::warning('Coinbase API failed', ['status' => $response->status()]);
            return null;
        }

        $data = $response->json();

        // ---- Validation / Missing Data Handling ----
        $trade_id = $data['trade_id'] ?? null;
        if (! $trade_id ) {
            Log::warning('No trade_id', ['status' => $response->status()]);
            return null;
        }

        $price = $this->toFloat($data['price'] ?? null);
        $bid   = $this->toFloat($data['bid'] ?? null);
        $ask   = $this->toFloat($data['ask'] ?? null);

        if ($price === null || $bid === null || $ask === null) {
            Log::warning('Incomplete ticker data', $data);
            return null;
        }
        $timestamp = isset($data['time'])
            ? now()->create(new \DateTime(substr($data['time'], 0, 19)))
            : now();

        // ---- Calculations ----
        $diffAskBid  = $ask - $bid;
        $diffAskLast = $ask - $price;
        $diffBidLast = $bid - $price;

        try {
            return Tick::create([
                'trade_id' => $trade_id,
                'price' => $price,
                'bid' => $bid,
                'ask' => $ask,
                'volume' => $this->toFloat($data['volume'] ?? null),
                'size' => $this->toFloat($data['size'] ?? null),
                'rfq_volume' => $this->toFloat($data['rfq_volume'] ?? null),
                'diff_ask_bid' => $diffAskBid,
                'diff_ask_price' => $diffAskLast,
                'diff_bid_price' => $diffBidLast,
                'time' => $timestamp,
            ]);
        } catch (\Exception $e) {
            Log::warning('Duplicate entry for ID'. $trade_id);
            return null;
        }
    }

    private function toFloat(mixed $value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }
}
