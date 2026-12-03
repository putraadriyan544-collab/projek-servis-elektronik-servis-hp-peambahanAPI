<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

abstract class BaseApiController extends Controller
{
    /** @var class-string<Model> */
    protected string $modelClass;

    /** @var list<string> */
    protected array $with = [];

    protected string $resourceLabel = 'Data';

    protected string $defaultOrderColumn = 'id';

    protected string $defaultOrderDirection = 'desc';

    abstract protected function storeRules(): array;

    abstract protected function updateRules(Model $record): array;

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        return $query;
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        return $validated;
    }

    protected function prepareUpdateData(array $validated, Request $request, Model $record): array
    {
        return $validated;
    }

    protected function afterSave(Model $record, array $validated, Request $request): void
    {
        // Hook for subclasses (e.g., syncing pivot relations or roles).
    }

    protected function authorizeAction(Request $request, string $action, ?Model $record = null): void
    {
        // Hook for subclasses to enforce role/policy/ownership checks.
    }

    protected function scopeServisRelation(Builder $query, Request $request, string $relation = 'servis'): Builder
    {
        $user = $request->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->hasRole('admin')) {
            return $query;
        }

        if ($user->hasRole('teknisi')) {
            return $query->whereHas($relation, fn (Builder $q) => $q->where('teknisi_id', $user->id));
        }

        if ($user->hasRole('pelanggan')) {
            return $query->whereHas($relation, fn (Builder $q) => $q->where('pelanggan_id', $user->id));
        }

        return $query->whereRaw('1 = 0');
    }

    protected function findRecord(int|string $id): Model
    {
        return $this->modelClass::query()
            ->with($this->with)
            ->findOrFail($id);
    }

    protected function successResponse(
        mixed $data = null,
        string $message = 'Berhasil.',
        int $status = 200,
        array $meta = [],
    ): JsonResponse {
        $payload = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        if ($meta !== []) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }

    protected function errorResponse(
        string $message = 'Terjadi kesalahan.',
        int $status = 400,
        mixed $errors = null,
    ): JsonResponse {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorizeAction($request, 'index');

        $query = $this->modelClass::query()->with($this->with);
        $query = $this->applyFilters($query, $request);
        $query->orderBy($this->defaultOrderColumn, $this->defaultOrderDirection);

        if ($request->boolean('all')) {
            $items = $query->get();

            return $this->successResponse(
                $items,
                "Daftar {$this->resourceLabel} berhasil diambil.",
            );
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);
        $paginator = $query->paginate($perPage);

        return $this->successResponse(
            $paginator->items(),
            "Daftar {$this->resourceLabel} berhasil diambil.",
            200,
            [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        );
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorizeAction($request, 'store');

        $validated = $request->validate($this->storeRules());

        $record = DB::transaction(function () use ($validated, $request): Model {
            $data = $this->prepareStoreData($validated, $request);
            $record = $this->modelClass::create($data);
            $this->afterSave($record, $validated, $request);

            return $record;
        });

        $record->load($this->with);

        return $this->successResponse(
            $record,
            "{$this->resourceLabel} berhasil dibuat.",
            201,
        );
    }

    public function show(Request $request, int|string $id): JsonResponse
    {
        $record = $this->findRecord($id);
        $this->authorizeAction($request, 'show', $record);

        return $this->successResponse(
            $record,
            "Detail {$this->resourceLabel} berhasil diambil.",
        );
    }

    public function update(Request $request, int|string $id): JsonResponse
    {
        $record = $this->findRecord($id);
        $this->authorizeAction($request, 'update', $record);
        $validated = $request->validate($this->updateRules($record));

        DB::transaction(function () use ($record, $validated, $request): void {
            $data = $this->prepareUpdateData($validated, $request, $record);
            $record->update($data);
            $this->afterSave($record, $validated, $request);
        });

        $record->refresh()->load($this->with);

        return $this->successResponse(
            $record,
            "{$this->resourceLabel} berhasil diperbarui.",
        );
    }

    public function destroy(Request $request, int|string $id): JsonResponse
    {
        $record = $this->findRecord($id);
        $this->authorizeAction($request, 'destroy', $record);

        try {
            $record->delete();
        } catch (QueryException $e) {
            return $this->errorResponse(
                "{$this->resourceLabel} tidak dapat dihapus karena masih digunakan oleh data lain.",
                409,
            );
        }

        return $this->successResponse(
            null,
            "{$this->resourceLabel} berhasil dihapus.",
        );
    }
}
