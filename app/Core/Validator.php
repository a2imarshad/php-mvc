<?php

namespace App\Core;

use DateTime;
use Illuminate\Database\Capsule\Manager as DB;

class Validator
{
    protected $errors = [];

    public function validate(array $data, array $rules)
    {
        foreach ($rules as $field => $ruleString) {
            $rulesArr = explode('|', $ruleString);

            foreach ($rulesArr as $rule) {
                $param = null;

                if (strpos($rule, ':') !== false) {
                    [$rule, $param] = explode(':', $rule, 2);
                }

                $method = "validate".ucfirst(str_replace('_', '', $rule));
                if (method_exists($this, $method)) {
                    $this->$method($field, $data, $param);
                }
            }
        }

        if (! empty($this->errors)) {
            back()
                ->withInput($data)
                ->withErrors($this->errors);
        }

        return $data;
    }

    public function errors()
    {
        return $this->errors;
    }

    // protected function validateRequired($field, $data)
    // {
    //     if (! isset($data[$field])) {
    //         $this->errors[$field][] = "Ruangan ini diperlukan.";
    //         return;
    //     }

    //     $value = $data[$field];

    //     if (is_string($value) && trim($value) === '') {
    //         $this->errors[$field][] = "Ruangan ini diperlukan.";
    //         return;
    //     }

    //     if (is_array($value) && count($value) === 0) {
    //         $this->errors[$field][] = "Ruangan ini diperlukan.";
    //         return;
    //     }

    //     if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
    //         $this->errors[$field][] = "Ruangan ini diperlukan.";
    //     }
    // }

    protected function validateRequired($field, $data)
    {
        // text input
        if (! isset($data[$field]) || trim($data[$field]) === '') {
            // Only add error if not a file field
            if (empty($_FILES[$field]['name'] ?? '')) {
                $this->errors[$field][] = "Ruangan ini diperlukan.";
            }
        }

        // file input
        if (isset($_FILES[$field]) && is_array($_FILES[$field])) {
            if ($_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
                $this->errors[$field][] = "Ruangan ini diperlukan.";
            }
        }
    }

    protected function validateEmail($field, $data)
    {
        if (! filter_var($data[$field] ?? '', FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = "Emel ini tidak sah.";
        }
    }

    protected function validateMin($field, $data, $param)
    {
        $param = (int) $param;

        // array / checkbox
        if (is_array($data[$field] ?? null)) {
            if (count($data[$field]) < $param) {
                $this->errors[$field][] = "Ruangan ini mesti sekurang-kurangnya $param perkara.";
            }
            return;
        }

        // text input
        if (strlen($data[$field] ?? '') < $param) {
            $this->errors[$field][] = "Ruangan ini mesti sekurang-kurangnya $param aksara.";
        }
    }

    protected function validateMax($field, $data, $param)
    {
        $param = (int) $param;

        // array / checkbox
        if (is_array($data[$field] ?? null)) {
            if (count($data[$field]) > $param) {
                $this->errors[$field][] = "Ruangan ini mesti tidak melebihi $param perkara.";
            }
            return;
        }

        // text input
        if (strlen($data[$field] ?? '') > $param) {
            $this->errors[$field][] = "Ruangan ini mesti tidak melebihi $param aksara.";
        }

        // file input
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $sizeKB = $_FILES[$field]['size'] / 1024;
            if ($sizeKB > $param) {
                $this->errors[$field][] = "Ruangan ini mesti tidak melebihi {$param} KB.";
            }
            return;
        }
    }

    protected function validateSize($field, $data, $param)
    {
        $param = (int) $param;
        $value = $data[$field] ?? null;

        // array
        if (is_array($value)) {
            if (count($value) !== $param) {
                $this->errors[$field][] = "Ruangan ini mesti mengandungi $param perkara.";
            }
            return;
        }

        // numeric
        if (is_numeric($value)) {
            if ($value != $param) {
                $this->errors[$field][] = "Ruangan ini mesti $param.";
            }
            return;
        }

        // string
        if (is_string($value)) {
            if (strlen($value) !== $param) {
                $this->errors[$field][] = "Ruangan ini mesti $param aksara.";
            }
            return;
        }
    }


    protected function validateBetween($field, $data, $param)
    {
        [$min, $max] = explode(',', $param);
        $len = strlen($data[$field] ?? '');
        if ($len < $min || $len > $max) {
            $this->errors[$field][] = "Ruangan ini mesti mengandungi antara $min dan $max aksara.";
        }
    }

    protected function validateNumeric($field, $data)
    {
        if (! is_numeric($data[$field] ?? null)) {
            $this->errors[$field][] = "Ruangan ini mesti nombor.";
        }
    }

    protected function validateInteger($field, $data)
    {
        if (filter_var($data[$field] ?? null, FILTER_VALIDATE_INT) === false) {
            $this->errors[$field][] = "Ruangan ini mesti integer.";
        }
    }

    protected function validateDigits($field, $data, $param)
    {
        if (! preg_match('/^\d{'.$param.'}$/', $data[$field] ?? '')) {
            $this->errors[$field][] = "Ruangan ini mesti $param digit.";
        }
    }

    // in form password && password_confirmation
    protected function validateConfirmed($field, $data)
    {
        $confirmationField = $field.'_confirmation';
        if (($data[$field] ?? '') !== ($data[$confirmationField] ?? '')) {
            $this->errors[$field][] = "Ruangan ini tidak sepadan dengan pengesahan.";
        }
    }

    // date:d/m/Y
    protected function validateDate($field, $data, $param)
    {
        $value = $data[$field] ?? null;

        if (! $value) {
            $this->errors[$field][] = "Ruangan ini tidak mengikut format $param.";
            return;
        }

        $d = DateTime::createFromFormat($param, $value);
        $valid = $d && $d->format($param) === $value;

        if (! $valid) {
            $this->errors[$field][] = "Ruangan ini mesti tarikh format $param.";
        }
    }

    // mimes:jpeg,pdf
    protected function validateMimes($field, $data, $param)
    {
        if (! isset($_FILES[$field]) || $_FILES[$field]['error'] != 0) {
            return;
        }

        $allowed = explode(',', $param);
        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));

        if (! in_array($ext, $allowed)) {
            $this->errors[$field][] = "Ruangan ini mesti fail jenis: ".implode(', ', $allowed);
        }
    }

    // unique:users,email
    protected function validateUnique($field, $data, $param)
    {
        [$table, $column] = explode(',', $param);
        $exists = DB::table($table)->where($column, $data[$field])->exists();
        if ($exists) {
            $this->errors[$field][] = "Rekod ini telah wujud.";
        }
    }


    protected function validateGt($field, $data, $param)
    {
        $left = $data[$field] ?? null;
        $right = $data[$param] ?? $param;

        if ($left <= $right) {
            $this->errors[$field][] = "Ruangan ini mesti melebihi $right.";
        }
    }

    protected function validateGte($field, $data, $param)
    {
        $left = $data[$field] ?? null;
        $right = $data[$param] ?? $param;

        if ($left < $right) {
            $this->errors[$field][] = "Ruangan ini mesti melebihi atau bersamaan $right.";
        }
    }

    protected function validateLt($field, $data, $param)
    {
        $left = $data[$field] ?? null;
        $right = $data[$param] ?? $param;

        if ($left >= $right) {
            $this->errors[$field][] = "Ruangan ini mesti kurang daripada $right.";
        }
    }

    protected function validateLte($field, $data, $param)
    {
        $left = $data[$field] ?? null;
        $right = $data[$param] ?? $param;

        if ($left > $right) {
            $this->errors[$field][] = "Ruangan ini mesti kurang daripada atau bersamaan dengan $right.";
        }
    }

    protected function validateAfter($field, $data, $param)
    {
        $format = 'd/m/Y';
        $date = DateTime::createFromFormat($format, $data[$field] ?? '');
        $otherRaw = $data[$param] ?? $param;
        $other = DateTime::createFromFormat($format, $otherRaw);

        if (! $date || ! $other || $date <= $other) {
            $this->errors[$field][] = "Tarikh ini mesti selepas $otherRaw";
        }
    }

    protected function validateAfterorEqual($field, $data, $param)
    {
        $format = 'd/m/Y';
        $date = DateTime::createFromFormat($format, $data[$field] ?? '');
        $otherRaw = $data[$param] ?? $param;
        $other = DateTime::createFromFormat($format, $otherRaw);

        if (! $date || ! $other || $date < $other) {
            $this->errors[$field][] = "Tarikh ini mesti selepas atau sama dengan $otherRaw";
        }
    }

    protected function validateBefore($field, $data, $param)
    {
        $format = 'd/m/Y';
        $date = DateTime::createFromFormat($format, $data[$field] ?? '');
        $otherRaw = $data[$param] ?? $param;
        $other = DateTime::createFromFormat($format, $otherRaw);

        if (! $date || ! $other || $date >= $other) {
            $this->errors[$field][] = "Tarikh ini mesti sebelum $otherRaw";
        }
    }

    protected function validateBeforeorEqual($field, $data, $param)
    {
        $format = 'd/m/Y';
        $date = DateTime::createFromFormat($format, $data[$field] ?? '');
        $otherRaw = $data[$param] ?? $param;
        $other = DateTime::createFromFormat($format, $otherRaw);

        if (! $date || ! $other || $date > $other) {
            $this->errors[$field][] = "Tarikh ini mesti sebelum atau sama dengan $otherRaw";
        }
    }
}
