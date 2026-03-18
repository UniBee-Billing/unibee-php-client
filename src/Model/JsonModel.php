<?php

declare(strict_types=1);

namespace UniBee\Model;

abstract class JsonModel
{
    /**
     * @param array<string, mixed> $data
     */
    final public function __construct(array $data = [])
    {
        foreach ($data as $k => $v) {
            if (property_exists($this, $k)) {
                $this->{$k} = $v;
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        foreach (get_object_vars($this) as $k => $v) {
            if ($v === null) {
                continue;
            }
            $out[$k] = $v;
        }
        return $out;
    }
}

