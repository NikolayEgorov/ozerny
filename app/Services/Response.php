<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class Response implements \JsonSerializable
{
    private bool $status;
    private array $data;
    private array $errors;

    public function getStatus(): bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getData(): array
    {
        return $this->data;
    }
    public function setData(Collection|array $data): self
    {
        if($data instanceof Collection) $data = json_decode(json_encode($data), true);

        $this->data = $data;
        return $this;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
    public function setErrors(array $errors): self
    {
        $this->errors = $errors;
        return $this;
    }
    public function addError($value): self
    {
        $this->errors[] = $value;
        return $this;
    }
    public function addData(string $key, $value, string $delimiter = '.'): self
    {
        Arr::set($this->data, $key, $value, $delimiter);
        return $this;
    }
    public function getFromData($key, $default = null, string $delimiter = '.')
    {
        try {
            return Arr::get($this->data, $key, $default, $delimiter);
        } catch (\Throwable $ex) {}

        return $default;
    }
    public function getFromDataExcept($keys, array $default = []): array
    {
        return Arr::except($this->data, $keys) ?: $default;
    }
    public function removeFromData(string $key): self
    {
        try {
            Arr::forget($this->data, $key);
        } catch (\Throwable $ex) {}

        return $this;
    }

    public function hasErrors(): bool
    {
        return boolval(count($this->errors));
    }
    public function clearErrors(): self
    {
        return $this->setErrors([]);
    }
    public function setOk(): self
    {
        $this->setStatus(true);
        return $this;
    }
    public function setFail(): self
    {
        $this->setStatus(false);
        return $this;
    }
    public function isOk(): bool
    {
        return $this->status;
    }

    public function isFail(): bool
    {
        return ! $this->status;
    }

    public function toArray(): array
    {
        return [
            'status' => $this->getStatus(),
            'errors' => $this->getErrors(),
            'data' => $this->getData()
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
    public static function create(bool $status = true, array $data = [], array $errors = []): self
    {
        return (new static)->setStatus($status)->setData($data)->setErrors($errors);
    }
    public static function fromResponse(self $response): self
    {
        return (new static)->setStatus($response->getStatus())->setData($response->getData())->setErrors($response->getErrors());
    }
    public static function fromArray(array $data): self
    {
        return static::create()->setStatus($data['status'] ?? false)->setData($data['data'] ?? [])->setErrors($data['errors'] ?? []);
    }
}
