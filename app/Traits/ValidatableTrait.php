<?php

namespace App\Traits;

use Illuminate\Validation\Validator;

trait ValidatableTrait
{
	/**
	 * @return array
	 */
	public function labels()
	{
		return [];
	}

	/**
	 * @return array
	 */
	public function errors()
	{
		return [];
	}

	/**
	 * @return array
	 */
	public function rules($scenario = null)
	{
		$scenarios = [
			null => [],
			'create' => [],
			'update' => [],
		];

		return array_merge_recursive($scenarios[null], $scenarios[$scenario] ?? []);
	}

	/**
	 * @return Validator
	 */
	public function validator($params, $scenario = null)
	{
		$rules = method_exists($this, 'rules') ? $this->rules($scenario) : [];
		$errors = method_exists($this, 'errors') ? $this->errors() : [];
		$labels = method_exists($this, 'labels') ? $this->labels() : [];

		return validator($params, $rules, $errors, $labels);
	}
}
