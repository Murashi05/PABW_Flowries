<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VoucherResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'discount' => (float) $this->discount,
            'quota' => (int) $this->quota,
            'valid_until' => $this->valid_until?->toDateString(),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
