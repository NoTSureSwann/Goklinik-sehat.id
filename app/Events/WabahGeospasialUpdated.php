<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\WabahGeospasial;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WabahGeospasialUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public WabahGeospasial $wabah;

    /**
     * Create a new event instance.
     */
    public function __construct(WabahGeospasial $wabah)
    {
        $this->wabah = $wabah;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('public-wabah-channel'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'wabah.updated';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->wabah->id,
            'nama_penyakit' => $this->wabah->nama_penyakit,
            'latitude' => (float) $this->wabah->latitude,
            'longitude' => (float) $this->wabah->longitude,
            'kota' => $this->wabah->kota,
            'kasus_aktif' => (int) $this->wabah->kasus_aktif,
            'tingkat_bahaya' => $this->wabah->tingkat_bahaya,
            'radius_km' => (float) $this->wabah->radius_km,
            'rekomendasi_ai' => $this->wabah->rekomendasi_ai,
        ];
    }
}
