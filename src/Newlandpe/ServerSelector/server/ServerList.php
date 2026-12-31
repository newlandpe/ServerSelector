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

use Newlandpe\ServerSelector\i18n\PrefixedTranslator;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\Config;

final class ServerList {

    /** @param list<Server> $servers */
    private function __construct(
        private readonly array $servers,
        private readonly PrefixedTranslator $translator
    ) {}

    public static function fromConfig(Config $config, PrefixedTranslator $translator): self {
        $servers = [];
        $rawServers = $config->get('servers', []);
        if (is_array($rawServers)) {
            foreach ($rawServers as $entry) {
                if (!is_array($entry)) {
                    continue;
                }
                $address = $entry['address'] ?? null;
                if (!is_string($address) || $address === '') {
                    continue;
                }
                $id = is_string($entry['id'] ?? null) ? trim($entry['id']) : '';
                $name = is_string($entry['name'] ?? null) ? $entry['name'] : null;
                $subtitle = is_string($entry['subtitle'] ?? null) ? $entry['subtitle'] : null;
                $rawPort = $entry['port'] ?? 19132;
                $port = is_int($rawPort) ? $rawPort : (is_numeric($rawPort) ? (int)$rawPort : 19132);
                // Keep accepting the old `image` key for existing configs.
                $rawIcon = array_key_exists('icon', $entry) ? $entry['icon'] : ($entry['image'] ?? null);
                $image = is_string($rawIcon) ? $rawIcon : '';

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
        return new self($servers, $translator);
    }

    /** @return list<Server> */
    public function all(): array {
        return $this->servers;
    }

    public function getName(Server $server, CommandSender $viewer): string {
        return $this->getText($server, 'name', $viewer);
    }

    public function getSubtitle(Server $server, CommandSender $viewer): string {
        return $this->getText($server, 'subtitle', $viewer);
    }

    private function getText(Server $server, string $field, CommandSender $viewer): string {
        $fixed = $field === 'name' ? $server->name : $server->subtitle;
        if ($fixed !== null) {
            return $fixed;
        }
        $key = 'servers.' . $server->translationKey() . '.' . $field;
        $locales = $viewer instanceof Player
            ? [$viewer->getLocale(), $this->translator->getDefaultLocale()]
            : [$this->translator->getDefaultLocale()];
        foreach ($locales as $locale) {
            if ($this->translator->hasTranslation($locale, $key)) {
                return $this->translator->translate($locale, $key);
            }
        }
        return $field === 'name' ? $server->translationKey() : '';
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
