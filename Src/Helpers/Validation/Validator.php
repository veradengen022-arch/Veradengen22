<?php
namespace Src\Validation;

class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];

    private function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    public static function make(array $data, array $rules)
    {
        return new self($data, $rules);
    }

    public function fails(): bool
    {
        foreach ($this->rules as $field => $rules) {
            $value = $this->data[$field] ?? null;

            foreach ($rules as $rule) {
                if ($rule === 'required' && ($value === null || $value === '')) {
                    $this->errors[$field][] = 'required';
                } 
                elseif (str_starts_with($rule, 'min:')) {
                    $min = (int) substr($rule, 4);
                    if (strlen((string)$value) < $min) {
                        $this->errors[$field][] = $rule;
                    }
                } 
                elseif (str_starts_with($rule, 'max:')) {
                    $max = (int) substr($rule, 4);
                    if (strlen((string)$value) > $max) {
                        $this->errors[$field][] = $rule;
                    }
                } 
                elseif ($rule === 'email' && $value !== null && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = 'email';
                } 
                elseif (str_starts_with($rule, 'enum:')) {
                    $opts = explode(',', substr($rule, 5));
                    if ($value === null || !in_array($value, $opts)) {
                        $this->errors[$field][] = 'enum';
                    }
                }
            }
        }

        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public static function sanitize(array $input): array
    {
        foreach ($input as $key => $val) {
            if (is_string($val)) {
                $input[$key] = trim($val);
            }
        }
        return $input;
    }
}