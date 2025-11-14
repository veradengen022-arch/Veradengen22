<?php
namespace Src\Validation;

class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];

    private function __construct($data, $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    public static function make($data, $rules)
    {
        return new self($data, $rules);
    }

    public function fails()
    {
        $this->errors = [];

        foreach ($this->rules as $field => $ruleSet) {
            $value = $this->data[$field] ?? null;
            $rules = explode('|', $ruleSet);

            foreach ($rules as $rule) {
                // Rule: required
                if ($rule === 'required' && ($value === null || $value === '')) {
                    $this->errors[$field][] = 'required';
                }

                // Rule: min:length
                elseif (str_starts_with($rule, 'min:') && strlen((string)$value) < (int)substr($rule, 4)) {
                    $this->errors[$field][] = $rule;
                }

                // Rule: max:length
                elseif (str_starts_with($rule, 'max:') && strlen((string)$value) > (int)substr($rule, 4)) {
                    $this->errors[$field][] = $rule;
                }

                // Rule: email
                elseif ($rule === 'email' && $value !== null && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = 'email';
                }
                // Rule: numeric (harus angka)
                elseif ($rule === 'numeric' && !is_numeric($value)) {
                    $this->errors[$field][] = 'numeric';
                }

                // Rule: integer (harus bilangan bulat)
                elseif ($rule === 'integer' && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $this->errors[$field][] = 'integer';
                }

                // Rule: enum:option1,option2,option3
                elseif (str_starts_with($rule, 'enum:')) {
                    $options = explode(',', substr($rule, 5));
                    if ($value !== null && !in_array($value, $options, true)) {
                        $this->errors[$field][] = 'enum';
                    }
                }
            }
        }

        return !empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }

    public static function sanitize(array $input)
    {
        foreach ($input as $key => $value) {
            if (is_string($value)) {
                $input[$key] = trim($value);
            }
        }
        return $input;
    }
}