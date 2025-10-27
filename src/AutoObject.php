<?php

namespace FelipeAz\AutoObject;
class AutoObject implements \ArrayAccess, \JsonSerializable {
    private $data = [];

    // --- Acesso via propriedade ---
    public function __get($name): mixed {
        if (!isset($this->data[$name])) {
            $this->data[$name] = new self();
        }
        return $this->data[$name];
    }

    public function __set($name, $value): void {
        $this->data[$name] = $this->convertValue($value);
    }

    public function __isset($name): bool {
        return isset($this->data[$name]);
    }

    public function __unset($name): void {
        unset($this->data[$name]);
    }

    // --- Acesso via array ---
    public function offsetExists($offset): bool {
        return isset($this->data[$offset]);
    }

    public function offsetGet($offset): mixed {
        if (!isset($this->data[$offset])) {
            $this->data[$offset] = new self();
        }
        return $this->data[$offset];
    }

    public function offsetSet($offset, $value): void {
        if ($offset === null) {
            $this->data[] = $this->convertValue($value);
        } else {
            $this->data[$offset] = $this->convertValue($value);
        }
    }

    public function offsetUnset($offset): void {
        unset($this->data[$offset]);
    }

    // --- Conversões auxiliares ---
    private function convertValue($value): mixed {
        if (is_array($value)) {
            return self::fromArray($value);
        }
        return $value;
    }

    // --- JSON encode ---
    public function jsonSerialize(): mixed {
        $out = [];
        foreach ($this->data as $key => $value) {
            if ($value instanceof self) {
                $out[$key] = $value->jsonSerialize();
            } else {
                $out[$key] = $value;
            }
        }
        return $out;
    }

    // --- Converter array -> AutoObject ---
    public static function fromArray(array $arr): self {
        $obj = new self();
        foreach ($arr as $k => $v) {
            if (is_array($v)) {
                $obj[$k] = self::fromArray($v);
            } else {
                $obj[$k] = $v;
            }
        }
        return $obj;
    }

    // --- Converter JSON -> AutoObject ---
    public static function fromJson(string $json): self {
        $data = json_decode($json, true);
        if (!is_array($data)) {
            throw new \InvalidArgumentException("JSON inválido");
        }
        return self::fromArray($data);
    }
}