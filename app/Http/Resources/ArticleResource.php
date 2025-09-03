<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;

class ArticleResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->resource->id,
            'name'        => $this->resource->name,
            'description' => $this->resource->description,
            'price'       => $this->resource->price,
            'images'      => ImageResource::collection($this->resource->images),
            'created_at'  => $this->resource->created_at->toDateTimeString(),
            'updated_at'  => $this->resource->updated_at->toDateTimeString(),
        ];
    }
}
