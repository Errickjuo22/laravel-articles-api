<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ImageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->resource->id,
            'url'            => url($this->resource->url),
            'imageable_id'   => $this->resource->imageable_id,
            'imageable_type' => $this->resource->imageable_type,
        ];
    }
}

