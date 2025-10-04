<?php

namespace App\Infrastructure\Elasticsearch\Services;

use App\Domain\Product\Repositories\ProductSearchInterface;
use Elastic\Elasticsearch\ClientBuilder;
use Elastic\Elasticsearch\Client;
use Illuminate\Support\Facades\Log;

class ProductSearchService implements ProductSearchInterface
{
    private Client $client;
    private string $index = 'products';

    public function __construct()
    {
        $this->client = ClientBuilder::create()
            ->setHosts([env('ELASTICSEARCH_HOST', 'elasticsearch:9200')])
            ->build();
    }

    public function search(array $filters): array
    {
        $startTime = microtime(true);
        
        try {
            $query = $this->buildQuery($filters);
            
            $params = [
                'index' => $this->index,
                'body' => $query
            ];

            $response = $this->client->search($params);
            
            $products = [];
            foreach ($response['hits']['hits'] as $hit) {
                $products[] = $hit['_source'];
            }

            $took = round((microtime(true) - $startTime) * 1000);

            return [
                'products' => $products,
                'total' => $response['hits']['total']['value'] ?? 0,
                'took' => $took
            ];

        } catch (\Exception $e) {
            Log::error('Elasticsearch search error: ' . $e->getMessage());
            
            // Fallback to database search
            return $this->fallbackSearch($filters);
        }
    }

    public function index(array $data): void
    {
        try {
            $params = [
                'index' => $this->index,
                'id' => $data['id'],
                'body' => [
                    'id' => $data['id'],
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'brand' => $data['brand'],
                    'in_stock' => $data['stock'] > 0,
                    'attributes' => $data['attributes'] ?? [],
                    'created_at' => $data['created_at'] ?? now()->toISOString(),
                    'updated_at' => $data['updated_at'] ?? now()->toISOString()
                ]
            ];

            $this->client->index($params);
            
        } catch (\Exception $e) {
            Log::error('Elasticsearch indexing error: ' . $e->getMessage());
        }
    }

    public function delete(int $id): void
    {
        try {
            $params = [
                'index' => $this->index,
                'id' => $id
            ];

            $this->client->delete($params);
            
        } catch (\Exception $e) {
            Log::error('Elasticsearch delete error: ' . $e->getMessage());
        }
    }

    private function buildQuery(array $filters): array
    {
        $query = [
            'query' => [
                'bool' => [
                    'must' => [],
                    'filter' => []
                ]
            ],
            'sort' => [
                ['_score' => ['order' => 'desc']],
                ['created_at' => ['order' => 'desc']]
            ]
        ];

        // Text search
        if (!empty($filters['query'])) {
            $query['query']['bool']['must'][] = [
                'multi_match' => [
                    'query' => $filters['query'],
                    'fields' => ['name^3', 'description^2', 'brand^2'],
                    'type' => 'best_fields',
                    'fuzziness' => 'AUTO'
                ]
            ];
        }

        // Brand filter
        if (!empty($filters['brand'])) {
            $query['query']['bool']['filter'][] = [
                'term' => ['brand.keyword' => $filters['brand']]
            ];
        }

        // Price range filter
        if (isset($filters['min_price']) || isset($filters['max_price'])) {
            $priceRange = [];
            if (isset($filters['min_price'])) {
                $priceRange['gte'] = $filters['min_price'];
            }
            if (isset($filters['max_price'])) {
                $priceRange['lte'] = $filters['max_price'];
            }
            
            $query['query']['bool']['filter'][] = [
                'range' => ['price' => $priceRange]
            ];
        }

        // Stock filter
        if (isset($filters['in_stock'])) {
            $query['query']['bool']['filter'][] = [
                'term' => ['in_stock' => $filters['in_stock']]
            ];
        }

        // If no search query, match all
        if (empty($query['query']['bool']['must'])) {
            $query['query']['bool']['must'][] = ['match_all' => new \stdClass()];
        }

        return $query;
    }

    private function fallbackSearch(array $filters): array
    {
        // Fallback to database search when Elasticsearch is not available
        $query = \App\Models\Product::query();

        if (!empty($filters['query'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'ILIKE', '%' . $filters['query'] . '%')
                  ->orWhere('description', 'ILIKE', '%' . $filters['query'] . '%')
                  ->orWhere('brand', 'ILIKE', '%' . $filters['query'] . '%');
            });
        }

        if (!empty($filters['brand'])) {
            $query->where('brand', $filters['brand']);
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (isset($filters['in_stock'])) {
            if ($filters['in_stock']) {
                $query->where('stock', '>', 0);
            } else {
                $query->where('stock', '<=', 0);
            }
        }

        $products = $query->get()->toArray();

        return [
            'products' => $products,
            'total' => count($products),
            'took' => 0
        ];
    }
}