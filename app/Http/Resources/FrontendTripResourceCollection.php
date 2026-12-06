<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FrontendTripResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            // 'data' => $this->collection,
            'id' => $this->id,
            'title' => $this->trip_name,
            'code' => $this->trip_code,
            'location' => $this->trip_location,
            'type' => $this->trip_category == 'O' ? 'Open Trip' : 'Private Trip',
            'capacity' => $this->trip_maxGuest.' Orang',
            'duration' => $this->trip_duration,
            'price' => 'IDR '.number_format($this->trip_price,2,',','.'),
            'badge' => $this->trip_type,
            'image' => \Storage::disk('s3')->url('plesiranindonesia/trip/'.$this->trip_code.'/'.$this->trip_images),
            'fallback' => '-',
            'trip_gallery' => $this->trip_gallery,
        ];
    }
}
