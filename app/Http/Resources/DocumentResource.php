<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    /**
     * Dönüştürülen kaynak dizisini döndürür.
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,

            // Belgeyi yükleyen kullanıcı bilgisi (varsa)
            'user' => [
                'id' => $this->user->id ?? null,
                'name' => $this->user->name ?? null,
                'email' => $this->user->email ?? null,
            ],

            // Spatie Media Library kullanılarak eklenmiş dosya bilgileri
            'media' => $this->whenLoaded('media', function () {
                return $this->getMedia()->map(function ($media) {
                    return [
                        'id' => $media->id,
                        'uuid' => $media->uuid,
                        'name' => $media->name,
                        'file_name' => $media->file_name,
                        'mime_type' => $media->mime_type,
                        'size' => $media->size,
                        'url' => $media->getUrl(), // Dosyanın tam erişim URL'si
                        'created_at' => $media->created_at,
                    ];
                });
            }),

            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
