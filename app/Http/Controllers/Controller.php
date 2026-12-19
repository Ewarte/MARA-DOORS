<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function normalizeModelEncoding($model): void
    {
        if ($model instanceof Model) {
            foreach ($model->getAttributes() as $key => $value) {
                if (is_string($value) && !mb_check_encoding($value, 'UTF-8')) {
                    $model->setAttribute($key, mb_convert_encoding($value, 'UTF-8', 'Windows-1252'));
                }
            }

            foreach ($model->getRelations() as $relation) {
                $this->normalizeModelEncoding($relation);
            }
        } elseif ($model instanceof Collection) {
            foreach ($model as $item) {
                $this->normalizeModelEncoding($item);
            }
        }
    }
}
