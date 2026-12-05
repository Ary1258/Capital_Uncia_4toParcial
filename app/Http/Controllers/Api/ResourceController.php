<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

/**
 * Base controller for the versioned REST API.
 *
 * Provides index/show/store/update/destroy with consistent JSON envelopes
 * and standard HTTP status codes (200, 201, 204, 400, 404, 422).
 */
abstract class ResourceController extends Controller
{
    /**
     * Eloquent model class handled by this controller.
     *
     * @return class-string<\Illuminate\Database\Eloquent\Model>
     */
    abstract protected function model(): string;

    /**
     * Name of the primary key column (supports string keys such as CI or placa).
     */
    abstract protected function primaryKey(): string;

    /**
     * Validation rules for create (no $id) and update ($id given).
     *
     * @return array<string, mixed>
     */
    abstract protected function rules(Request $request, ?string $id = null): array;

    /**
     * Relations eager loaded in responses.
     *
     * @var list<string>
     */
    protected array $relations = [];

    /**
     * Columns used by the `q` search parameter (LIKE, parameterized).
     *
     * @var list<string>
     */
    protected array $searchable = [];

    /**
     * GET /api/v1/{resource}
     */
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Parámetros de consulta inválidos.',
                'errors' => $validator->errors(),
            ], 400);
        }

        $perPage = (int) $request->query('per_page', 15);
        $search = trim((string) $request->query('q', ''));

        $query = $this->model()::query()->with($this->relations);

        if ($search !== '' && $this->searchable !== []) {
            $term = '%'.addcslashes($search, '%_\\').'%';

            $query->where(function ($builder) use ($term): void {
                foreach ($this->searchable as $column) {
                    if (str_contains($column, '.')) {
                        [$relation, $relatedColumn] = explode('.', $column, 2);

                        $builder->orWhereHas($relation, function ($related) use ($relatedColumn, $term): void {
                            $related->where($relatedColumn, 'like', $term);
                        });

                        continue;
                    }

                    $builder->orWhere($column, 'like', $term);
                }
            });
        }

        $paginator = $query
            ->orderBy($this->primaryKey())
            ->paginate($perPage)
            ->appends($request->query());

        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'query' => $search,
            ],
            'links' => [
                'first' => $paginator->url(1),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
                'last' => $paginator->url($paginator->lastPage()),
            ],
        ]);
    }

    /**
     * GET /api/v1/{resource}/{id}
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->model()::query()
            ->with($this->relations)
            ->findOrFail($id);

        return response()->json(['data' => $record]);
    }

    /**
     * POST /api/v1/{resource}
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules($request));

        $record = $this->model()::create($data);

        return response()->json(
            ['data' => $record->fresh($this->relations)],
            201,
            ['Location' => $request->url().'/'.$record->getKey()]
        );
    }

    /**
     * PUT/PATCH /api/v1/{resource}/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $record = $this->model()::query()->findOrFail($id);

        $data = $request->validate($this->rules($request, (string) $record->getKey()));

        unset($data[$this->primaryKey()]);

        $record->fill($data)->save();

        return response()->json(['data' => $record->fresh($this->relations)]);
    }

    /**
     * DELETE /api/v1/{resource}/{id}
     */
    public function destroy(string $id): Response
    {
        $record = $this->model()::query()->findOrFail($id);

        $record->delete();

        return response()->noContent();
    }
}
