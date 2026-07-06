<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UrlResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'original_url' => $this->original_url,
            'alias' => $this->alias,
            'short_code' => $this->short_code,
            'short_url' => url($this->short_code),
            'title' => $this->title,
            'is_active' => $this->is_active,
            'is_archived' => $this->is_archived,
            'expires_at' => $this->expires_at,
            'click_count' => $this->click_count,
            'last_accessed_at' => $this->last_accessed_at,
            'created_at' => $this->created_at,
        ];
    }
}
