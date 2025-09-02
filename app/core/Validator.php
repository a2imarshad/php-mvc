<?php

namespace Core;

use DateTime;

class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];

    public function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    public function validate(): bool
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);

            foreach ($rules as $rule) {
                $this->validateRule($field, $rule);
            }
        }

        return empty($this->errors);
    }

    private function validateRule(string $field, string $rule): void
    {
        $value = $this->data[$field] ?? null;

        // Parse rule with parameters
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $parameters = isset($ruleParts[1]) ? explode(',', $ruleParts[1]) : [];

        switch ($ruleName) {
            case 'required':
                if (empty($value)) {
                    $this->addError($field, "$field is required");
                }
                break;

            case 'email':
                if ($value && ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "$field must be a valid email");
                }
                break;

            case 'min':
                if ($value && strlen($value) < (int) $parameters[0]) {
                    $this->addError($field, "$field must be at least {$parameters[0]} characters");
                }
                break;

            case 'max':
                if ($value && strlen($value) > (int) $parameters[0]) {
                    $this->addError($field, "$field must not exceed {$parameters[0]} characters");
                }
                break;

            case 'numeric':
                if ($value && ! is_numeric($value)) {
                    $this->addError($field, "$field must be numeric");
                }
                break;

            case 'integer':
                if ($value && ! filter_var($value, FILTER_VALIDATE_INT)) {
                    $this->addError($field, "$field must be an integer");
                }
                break;

            case 'digits':
                if ($value && (! is_numeric($value) || strlen($value) != (int) $parameters[0])) {
                    $this->addError($field, "$field must be {$parameters[0]} digits");
                }
                break;

            case 'date_format':
                if ($value && ! $this->validateDateFormat($value, $parameters[0])) {
                    $this->addError($field, "$field must be in format {$parameters[0]}");
                }
                break;

            case 'gte':
                if ($value && (float) $value < (float) $parameters[0]) {
                    $this->addError($field, "$field must be greater than or equal to {$parameters[0]}");
                }
                break;

            case 'lte':
                if ($value && (float) $value > (float) $parameters[0]) {
                    $this->addError($field, "$field must be less than or equal to {$parameters[0]}");
                }
                break;

            case 'exists':
                if ($value && ! $this->validateExists($value, $parameters[0], $parameters[1] ?? 'id')) {
                    $this->addError($field, "$field does not exist");
                }
                break;
        }
    }

    private function validateDateFormat(string $date, string $format): bool
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    private function validateExists(mixed $value, string $table, string $column): bool
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE {$column} = ?");
        $stmt->execute([$value]);
        return $stmt->fetchColumn() > 0;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(string $field = null): ?string
    {
        if ($field) {
            return $this->errors[$field][0] ?? null;
        }

        foreach ($this->errors as $fieldErrors) {
            return $fieldErrors[0];
        }

        return null;
    }
}
