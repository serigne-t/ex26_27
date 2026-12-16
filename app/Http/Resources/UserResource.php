<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);
        return [  
            'identificador' => $this->id,
            'nom'           => $this->first_name . ' ' . $this->last_name,
            'email'         => $this->email,
            'role'          => $this->role->name,
            // no los he sabido cargar desde el json
            // 'categories'    => $this->categories->map(function ($category) {
            //     return [
            //         'identificador' => $category->id,
            //         'nom'           => $category->name,
            //         'pivot'         => [
            //             'description'   => $category->pivot->description,
            //             'status'        => $category->pivot->status,
            //             'priority'      => $category->pivot->priority,
            //         ],
            //     ];
            // }),
        ];
    }
}