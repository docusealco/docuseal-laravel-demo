<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

abstract class Controller
{
    const PER_PAGE = 10;

    protected function paginate(Builder|Relation $scope): array
    {
        $page = max((int) request()->query('page'), 1);
        $records = $scope->offset(($page - 1) * self::PER_PAGE)->limit(self::PER_PAGE + 1)->get();

        return [$records->take(self::PER_PAGE), ['page' => $page, 'next' => $records->count() > self::PER_PAGE]];
    }

    protected function find(Builder|Relation $scope, mixed $id): Model
    {
        if (! is_string($id) || ! ctype_digit($id) || strlen($id) > 18) {
            throw new ModelNotFoundException;
        }

        return $scope->findOrFail($id);
    }

    protected function signIn(Request $request, Account $account): void
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $request->session()->put('account_id', $account->id);
    }

    // Scalar values of the listed keys of a required nested parameter, like params.require(key).permit(keys).
    protected function permitted(Request $request, string $key, array $keys): array
    {
        $params = $request->input($key);

        abort_unless(is_array($params) && $params, 400);

        return array_map('strval', array_filter(Arr::only($params, $keys), 'is_scalar'));
    }

    protected function uploadedFiles(Request $request): array
    {
        return array_values(array_filter(
            Arr::wrap($request->file('files')),
            fn ($file) => $file instanceof UploadedFile && $file->isValid()
        ));
    }
}
