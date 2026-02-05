<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'date' => $this->date,
            'academic_year' => $this->academic_year,
            'certificate_type' => $this->certificate_type,
            'institute' => $this->whenLoaded('institute', function () {
                return [
                    'id' => $this->institute?->id,
                    'name' => $this->institute?->name,
                    'type' => $this->institute?->type,
                ];
            }),
            'specialty' => $this->whenLoaded('specialty', function () {
                return [
                    'id' => $this->specialty?->id,
                    'name' => $this->specialty?->name,
                ];
            }),
            'level' => $this->whenLoaded('level', function () {
                return [
                    'id' => $this->level?->id,
                    'name' => $this->level?->name,
                ];
            }),
            'components' => ExamComponentResource::collection($this->whenLoaded('components')),
            'sessions' => $this->whenLoaded('sessions'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
