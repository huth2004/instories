<?php
namespace App\Core;

class Service
{
    public function validateData($data, $rules)
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $rulesArray = explode('|', $fieldRules);

            foreach ($rulesArray as $rule) {
                $ruleName = $rule;
                $ruleParam = null;

                if (strpos($rule, ':') !== false) {
                    list($ruleName, $ruleParam) = explode(':', $rule, 2);
                }

                $value = isset($data[$field]) ? $data[$field] : null;

                switch ($ruleName) {
                    case 'required':
                        if (empty($value)) {
                            $errors[$field][] = "{$this->formatFieldName($field)} is required.";
                        }
                        break;

                    case 'string':
                        if (!is_string($value)) {
                            $errors[$field][] = "{$this->formatFieldName($field)} must be a string.";
                        }
                        break;

                    case 'max':
                        if (is_string($value) && strlen($value) > (int) $ruleParam) {
                            $errors[$field][] = "{$this->formatFieldName($field)} must not exceed {$ruleParam} characters.";
                        }
                        break;

                    case 'array':
                        if (!is_array($value)) {
                            $errors[$field][] = "{$this->formatFieldName($field)} must be an array.";
                        }
                        break;

                    case 'image':
                        if (!empty($value['tmp_name']) && !getimagesize($value['tmp_name'])) {
                            $errors[$field][] = "{$this->formatFieldName($field)} must be a valid image.";
                        }
                        break;

                    case 'mimes':
                        if (!empty($value['tmp_name'])) {
                            $allowed = explode(',', $ruleParam);
                            $ext = strtolower(pathinfo($value['name'], PATHINFO_EXTENSION));
                            if (!in_array($ext, $allowed)) {
                                $errors[$field][] = "{$this->formatFieldName($field)} must be one of the following types: {$ruleParam}.";
                            }
                        }
                        break;

                    case 'max_size':
                        if (!empty($value['tmp_name']) && $value['size'] > ($ruleParam * 1024)) {
                            $errors[$field][] = "{$this->formatFieldName($field)} must not exceed {$ruleParam}KB.";
                        }
                        break;
                    default:
                        break;
                }
            }
        }

        return [
            'is_valid' => empty($errors),
            'errors' => $errors
        ];
    }

    private function formatFieldName($field)
    {
        return ucfirst(str_replace('_', ' ', $field));
    }
    public function uploadFile($file, $path)
    {
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);

        $uploadDirectory = DIR_ROOT . '/public/uploads/' . trim($path, '/') . '/';
        if (!is_dir($uploadDirectory)) {
            if (!mkdir($uploadDirectory, 0755, true)) {
                return null;
            }
        }

        $fileName = uniqid('', true) . '.' . $fileExtension;
        $destinationPath = $uploadDirectory . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destinationPath)) {
            return null;
        }

        return 'uploads/' . trim($path, '/') . '/' . $fileName;
    }
}