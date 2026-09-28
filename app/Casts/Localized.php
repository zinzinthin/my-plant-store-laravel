<?php

namespace App\Casts;

use ArrayAccess;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Stringable;

class Localized implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if ($value === null) {
            return null;
        }

        $data = is_array($value) ? $value : json_decode($value, true);

        return is_array($data) ? new LocalizedText($data) : $value;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if ($value instanceof LocalizedText) {
            $value = $value->toArray();
        }

        return json_encode($value);
    }
}

class LocalizedText implements Arrayable, ArrayAccess, Htmlable, Stringable
{
    public function __construct(private array $data) {}

    public function __toString(): string
    {
        $locale = app()->getLocale() ?: 'en';
        $text = $this->data[$locale] ?? $this->data['en'] ?? $this->data['my'] ?? reset($this->data);

        return (string) ($text ?? '');
    }

    public function toHtml(): string
    {
        return e($this->__toString());
    }

    public function toArray(): array
    {
        return $this->data;
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->data[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->data[$offset]);
    }
}
