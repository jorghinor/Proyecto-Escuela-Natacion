<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // Solo filtramos si el Tenant ya fue identificado y vinculado al contenedor
        // Esto evita recursión infinita al cargar el usuario
        if (app()->bound('tenant')) {
            $builder->where($model->getTable() . '.tenant_id', app('tenant')->id);
        }
    }
}
