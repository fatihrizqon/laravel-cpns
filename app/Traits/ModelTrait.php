<?php

namespace App\Traits;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;

trait ModelTrait
{
	public function getFields()
	{
		static $columns;
        $columns ??= Schema::getColumnListing($this->getTable());
		return $columns;
	}

	public function hasField($field)
	{
        return Schema::hasTable($this->getTable(), $field);
	}

	public function autoFill(array $params, array $customFields = [])
	{
		foreach ($customFields as $field) {
			if (array_key_exists($field, $params)) {
				$this->$field = $params[$field];
			}
		}

		$fields = Arr::only($params, $this->getFields());

		$fields = array_filter(
			$fields,
			fn ($value) => !is_null($value)
		);

		return $this->fill($fields);
	}

	public static function options($key, $val, $query = null)
	{
		$query ??= static::query();
		$models = $query->get();

		$options = [];
		foreach ($models as $model) {
			$options[$model->$key] = $model->$val;
		}
		return $options;
	}
}
