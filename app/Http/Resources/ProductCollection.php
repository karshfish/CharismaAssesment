<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $response = [
            'success' => true,
            'data' => $this->collection,
        ];

        if ($this->resource instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            $response['meta'] = [
                'pagination' => [
                    'total' => $this->resource->total(),
                    'count' => $this->resource->count(),
                    'per_page' => $this->resource->perPage(),
                    'current_page' => $this->resource->currentPage(),
                    'total_pages' => $this->resource->lastPage(),
                ],
            ];
        }

        return $response;
    }

    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response)
    {
        // Strip Laravel's default links from paginated collections so we exclusively use our own format.
        $data = $response->getData(true);
        if (isset($data['links'])) {
            unset($data['links']);
        }
        
        // Ensure ONLY our custom nested pagination formatting stays in 'meta'
        if (isset($data['meta'])) {
            $filteredMeta = [];
            if (isset($data['meta']['pagination'])) {
                $filteredMeta['pagination'] = $data['meta']['pagination'];
            }
            if (!empty($filteredMeta)) {
                $data['meta'] = $filteredMeta;
            } else {
                unset($data['meta']);
            }
        }

        $data['status_code'] = $response->status();
        $response->setData($data);
    }
}
