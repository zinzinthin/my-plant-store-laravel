<?php
namespace App\Traits;
trait AvoidDuplicateConstraintSoftDelete
{
    public static function bootAvoidDuplicateConstraintSoftDelete()
    {
        static::deleting(function ($model) {

            if (!$model->isForceDeleting()) {

                foreach ($model->getDuplicateAvoidColumns() as $column) {
                    $model->{$column} = time() . '__' . $model->{$column};
                }

                $model->saveQuietly();
            }
        });
    }

    abstract public function getDuplicateAvoidColumns(): array;
}