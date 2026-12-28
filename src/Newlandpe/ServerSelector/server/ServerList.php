<?php

/*
 *
 *  ____                           ____       _           _
 * / ___|  ___ _ ____   _____ _ __/ ___|  ___| | ___  ___| |_ ___  _ __
 * \___ \ / _ \ '__\ \ / / _ \ '__\___ \ / _ \ |/ _ \/ __| __/ _ \| '__|
 *  ___) |  __/ |   \ V /  __/ |   ___) |  __/ |  __/ (__| || (_) | |
 * |____/ \___|_|    \_/ \___|_|  |____/ \___|_|\___|\___|\__\___/|_|
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author Serhii Cherneha
 * @link https://chernega.eu.org/
 *
 *
 */

declare(strict_types=1);

namespace Newlandpe\ServerSelector\server;

use pocketmine\utils\Config;

final class ServerList {

    /** @param list<Server> $servers */
    private function __construct(private readonly array $servers) {}

    public static function fromConfig(Config $config): self {
        $servers = [];
        $rawServers = $config->get('servers', []);
        if (is_array($rawServers)) {
            foreach ($rawServers as $entry) {
                if (!is_array($entry)) {
                    continue;
                }
                $name = $entry['name'] ?? null;
                $address = $entry['address'] ?? null;
                if (!is_string($name) || !is_string($address) || $address === '') {
                    continue;
                }
                $id = is_string($entry['id'] ?? null) ? trim($entry['id']) : '';
                $subtitle = is_string($entry['subtitle'] ?? null) ? $entry['subtitle'] : '';
                $rawPort = $entry['port'] ?? 19132;
                $port = is_int($rawPort) ? $rawPort : (is_numeric($rawPort) ? (int)$rawPort : 19132);
                $image = is_string($entry['image'] ?? null) ? $entry['image'] : '';

                $servers[] = new Server(
                    $id,
                    $name,
                    $subtitle,
                    $address,
                    $port > 0 ? $port : 19132,
                    $image
                );
            }
        }
        return new self($servers);
    }

    /** @return list<Server> */
    public function all(): array {
        return $this->servers;
    }

    public function find(string $query): ?Server {
        $needle = strtolower(trim($query));
        if ($needle === '') {
            return null;
        }
        foreach ($this->servers as $server) {
            if ($server->id !== '' && strtolower($server->id) === $needle) {
                return $server;
            }
        }
        foreach ($this->servers as $server) {
            if (strtolower($server->address) === $needle) {
                return $server;
            }
        }
        return null;
    }
}
