<?php

class Validations {
    public static function required($field, $data) {
        if (!isset($data[$field])) {
            return false;
        }

        if (is_array($data[$field]) && isset($data[$field]['name'])) {
            if (is_array($data[$field]['name'])) {
                return !empty($data[$field]['name'][0]);
            }

            return !empty($data[$field]['name']);
            }

        return !empty(trim((string)$data[$field]));
    }

    public static function email($field, $data) {
        return filter_var($data[$field], FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function min($field, $data, $length) {
        return strlen($data[$field]) >= $length;
    }

    public static function max($field, $data, $length) {
        return strlen($data[$field]) <= $length;
    }

    public static function is_image($field, $data) {
        $allowedImages = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];

        if (empty($data[$field]['name'])) return true; 

        if (is_uploaded_file($data[$field]['tmp_name'])) {
            $imgExt = strtolower(pathinfo($data[$field]['name'], PATHINFO_EXTENSION));
            return in_array($imgExt, $allowedImages);
        }
    }

    public static function is_audio($field, $data) {
        $allowedAudio = ['mp3', 'wav', 'ogg'];

        if (empty($data[$field]['name'][0])) return true;

        if (is_array($data[$field]['name'])) {
            foreach ($data[$field]['name'] as $index => $name) {
                $tmpName = $data[$field]['tmp_name'][$index];
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                
                if (!is_uploaded_file($tmpName) || !in_array($ext, $allowedAudio)) {
                    return false;
                }
            }
            return true;
        }
        
        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        return is_uploaded_file($_FILES[$field]['tmp_name']) && in_array($ext, $allowedAudio);
    }
}