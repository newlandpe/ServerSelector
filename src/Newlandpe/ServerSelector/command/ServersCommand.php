<?php

/*
 *
 *  ____                           ____       _           _
 * / ___|  ___ _ ____   _____ _ __/ ___|  ___| | ___  ___| |_ ___  _ __
 * \___ \ / _ \ '__\ \ / / _ \ '__\___ \ / _ \ |/ _ \/ __| __/ _ \| '__|
 *  ___) |  __/ |   \ V /  __/ |   ___) |  __/ |  __/ (__| || (_) | |
 * |____/ \___|_|    \_/ \___|_|  |____/ \___|_|\___|\___|\__\___/|_|
 *
 * This program is free software: you can redistribute it and/or modify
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

namespace Newlandpe\ServerSelector\command;

use Newlandpe\ServerSelector\Main;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\plugin\Plugin;
use pocketmine\plugin\PluginOwned;

final class ServersCommand extends Command implements PluginOwned {

    private const PERMISSION_OTHERS = 'serverselector.command.servers.others';

    public function __construct(private readonly Main $plugin) {
        parent::__construct('servers', 'Open the server selector menu or transfer to a server', '/servers [id|address] [player]', ['server']);
        $this->setPermission('serverselector.command.servers');
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool {
        if (!$this->testPermission($sender)) {
            return true;
        }
        if (!isset($args[0])) {
            if (!$sender instanceof Player) {
                $sender->sendMessage($this->plugin->getMessage('command-only-in-game', '§cЦю команду можна використовувати лише в грі.'));
                return true;
            }
            $this->plugin->openSelectorForm($sender);
            return true;
        }
        $query = $args[0];
        if (isset($args[1])) {
            if (!$sender->hasPermission(self::PERMISSION_OTHERS)) {
                $sender->sendMessage($this->plugin->getMessage('no-permission-others', '§cУ вас немає дозволу переносити інших гравців.'));
                return true;
            }
            $server = $this->plugin->getServers()->find($query);
            if ($server === null) {
                $template = $this->plugin->getMessage('server-not-found', '§cСервер §f{server}§c не знайдено.');
                $sender->sendMessage(str_replace('{server}', $query, $template));
                return true;
            }
            $playerName = trim(implode(' ', array_slice($args, 1)));
            $target = $this->plugin->getServer()->getPlayerExact($playerName);
            if ($target === null) {
                $template = $this->plugin->getMessage('player-not-found', '§cГравця §f{player}§c не знайдено.');
                $sender->sendMessage(str_replace('{player}', $playerName, $template));
                return true;
            }
            if ($this->plugin->transferToServer($target, $server) && $sender !== $target) {
                $template = $this->plugin->getMessage('transferred-other', '§aГравця §f{player}§a перенесено на сервер §f{server}§a.');
                $sender->sendMessage(str_replace(['{player}', '{server}'], [$target->getName(), $server->name], $template));
            }
            return true;
        }
        if (!$sender instanceof Player) {
            $sender->sendMessage($this->plugin->getMessage('command-only-in-game', '§cЦю команду можна використовувати лише в грі.'));
            return true;
        }
        $server = $this->plugin->getServers()->find($query);
        if ($server === null) {
            $template = $this->plugin->getMessage('server-not-found', '§cСервер §f{server}§c не знайдено.');
            $sender->sendMessage(str_replace('{server}', $query, $template));
            return true;
        }
        $this->plugin->transferToServer($sender, $server);
        return true;
    }

    public function getOwningPlugin(): Plugin {
        return $this->plugin;
    }
}
