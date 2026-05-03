<?php

namespace App\Services\Visualization;

use App\Models\Visualization;
use App\Services\AI\GeminiWithFallbackProvider;
use App\Services\Visualization\Strategies\RoomInpaintStrategy;
use App\Services\Visualization\Strategies\FaceTryOnStrategy;

class VisualizationEngine
{
    public function __construct(
        private RoomInpaintStrategy $room,
        private FaceTryOnStrategy $face,
        private GeminiWithFallbackProvider $provider,
    ) {}

    public function process(Visualization $viz): string
    {
        $type = $viz->product->visualization_type ?? 'room_inpaint';

        return match ($type) {
            'room_inpaint' => $this->room->handle($viz, $this->provider),
            'face_tryon'   => $this->face->handle($viz),
            default        => $this->room->handle($viz, $this->provider),
        };
    }
}