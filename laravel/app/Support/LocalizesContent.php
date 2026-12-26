<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

trait LocalizesContent
{
    protected function localizeModel(?Model $model): ?Model
    {
        if ($model === null) {
            return null;
        }

        if (method_exists($model, 'applyLocale')) {
            $model->applyLocale(Locale::code());
        }

        return $model;
    }

    /**
     * @template T of Model
     *
     * @param  EloquentCollection<int, T>|Collection<int, T>|iterable<T>  $items
     * @return EloquentCollection<int, T>|Collection<int, T>
     */
    protected function localizeCollection(iterable $items): EloquentCollection|Collection
    {
        $collection = $items instanceof Collection ? $items : collect($items);
        foreach ($collection as $model) {
            if ($model instanceof Model) {
                $this->localizeModel($model);
            }
        }

        return $collection;
    }
}
