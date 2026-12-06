<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FrontendPaketWisataResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this->id,
            'code' => $this->trip_code,
            'title' => $this->trip_name,
            'destination' => '-',
            'type' => $this->trip_category == 'O' ? 'Open Trip' : 'Private Trip',
            'meetingPoint' => $this->trip_meeting_poin,
            'capacity' => $this->trip_maxGuest.' Orang',
            'duration' => $this->trip_duration,
            'priceNum' => $this->trip_price,
            'priceText' => 'IDR '.number_format($this->trip_price,2,',','.'),
            'badge' => $this->trip_type,
            'image' => \Storage::disk('s3')->url('plesiranindonesia/trip/'.$this->trip_code.'/'.$this->trip_images),
            'fallback' => '-',
        ];
    }
}
