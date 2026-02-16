<?php

require_once __DIR__ . '/Validations.php';

class Validator {
    protected $errors = [];

    public function __construct(private $data, private $rules, private $messages = []) {
        foreach ($rules as $field => $fieldRules) {
            foreach ($fieldRules as $ruleName) {
                $params = null;
                $method = $ruleName;

                if (is_array($ruleName)) {
                    $method = $ruleName[0];
                    $params = $ruleName[1] ?? null;
                }

                $args = [$field, $data];
                if ($params !== null) {
                    $args[] = $params;
                }

                if (method_exists('Validations', $method)) {
                    if (!call_user_func_array(['Validations', $method], $args)) {
                        $this->errors[$field][] = $messages[$field . '.' . $method] ?? "The $field field failed the $method validation.";
                    }
                }
            }
        }
    }

    public static function validate($data, $rules, $messages = []) {
        return new static($data, $rules, $messages);
    }

    public function errors() {
        return $this->errors;
    }

    public function isValid() {
        return empty($this->errors);
    }
}