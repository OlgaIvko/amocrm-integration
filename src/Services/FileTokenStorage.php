<?php

namespace App\Services;

use App\Contracts\TokenStorageInterface;

class FileTokenStorage implements TokenStorageInterface
{
    private string $storagePath;

    public function __construct(string $storagePath)
    {
        $this->storagePath = rtrim($storagePath, '/') . '/';
        
        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0755, true);
        }
    }

    public function save(array $tokenData): bool
    {
        $filename = $this->storagePath . 'tokens.json';
        
        return file_put_contents($filename, json_encode($tokenData, JSON_PRETTY_PRINT)) !== false;
    }

    public function get(): ?array
    {
        $filename = $this->storagePath . 'tokens.json';
        
        if (!file_exists($filename)) {
            return null;
        }

        $data = json_decode(file_get_contents($filename), true);
        
        return is_array($data) ? $data : null;
    }

    public function clear(): bool
    {
        $filename = $this->storagePath . 'tokens.json';
        
        if (file_exists($filename)) {
            return unlink($filename);
        }
        
        return true;
    }

    public function exists(): bool
    {
        $filename = $this->storagePath . 'tokens.json';
        return file_exists($filename);
    }
}
