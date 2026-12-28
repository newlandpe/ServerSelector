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

namespace Newlandpe\ServerSelector;

use Newlandpe\Language\PluginTranslator;
use Newlandpe\Language\TranslatorInterface;
use Newlandpe\ServerSelector\command\ServersCommand;
use Newlandpe\ServerSelector\form\ServerSelectorForm;
use Newlandpe\ServerSelector\i18n\PrefixedTranslator;
use Newlandpe\ServerSelector\listener\SelectorListener;
use Newlandpe\ServerSelector\listener\XAuthListener;
use Newlandpe\ServerSelector\server\Server;
use Newlandpe\ServerSelector\server\ServerList;
use Newlandpe\XAuth\Domain\Event\PlayerAuthenticateEvent;
use Newlandpe\XAuth\Main as XAuthMain;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;

final class Main extends PluginBase {

    public const NBT_TAG = 'ServerSelectorItem';

    private bool $xauthActive = false;
    private PrefixedTranslator $translator;
    private ServerList $servers;

    public function onEnable(): void {
        $this->saveDefaultConfig();
        $this->saveResource('languages/en_US.yml');
        $this->saveResource('languages/uk_UA.yml');
        $this->translator = new PrefixedTranslator(PluginTranslator::fromDirectory(
            $this,
            $this->getDataFolder() . 'languages',
            defaultLocale: (string)$this->getConfig()->get('language', 'en_US')
        ));
        $this->servers = ServerList::fromConfig($this->getConfig(), $this->translator);

        $this->getServer()->getCommandMap()->register('serverselector', new ServersCommand($this));
        $this->getServer()->getPluginManager()->registerEvents(new SelectorListener($this), $this);

        if ($this->getServer()->getPluginManager()->getPlugin('XAuth') !== null && class_exists(PlayerAuthenticateEvent::class)) {
            $this->xauthActive = true;
            $this->getServer()->getPluginManager()->registerEvents(new XAuthListener($this), $this);
            $this->getLogger()->debug('XAuth detected; selector item will be given after authentication.');
        }
    }

    public function shouldGiveOnJoin(): bool {
        return !$this->xauthActive;
    }

    public function getTranslator(): TranslatorInterface {
        return $this->translator;
    }

    public function getServers(): ServerList {
        return $this->servers;
    }

    public function isAuthenticated(Player $player): bool {
        if (!$this->xauthActive) {
            return true;
        }
        return XAuthMain::getInstance()?->getApi()?->isAuthenticated($player) ?? false;
    }

    public function canGiveOnRespawn(Player $player): bool {
        return $this->isAuthenticated($player);
    }

    public function transferToServer(Player $player, Server $server): bool {
        if (!$player->isOnline() || !$this->isAuthenticated($player)) {
            return false;
        }
        $player->sendMessage($this->translator->translateFor($player, 'messages.transferring', [
            'server' => $this->servers->getName($server, $player),
        ]));
        $player->transfer($server->address, $server->port);
        return true;
    }

    public function isInventoryLocked(): bool {
        return (bool)$this->getConfig()->getNested('item.lock-inventory', true);
    }

    public function createSelectorItem(Player $player): Item {
        $rawId = $this->getConfig()->getNested('item.id', 'compass');
        $item = is_string($rawId) ? StringToItemParser::getInstance()->parse($rawId) : null;
        if ($item === null) {
            $item = VanillaItems::COMPASS();
        }

        $item->setCustomName($this->translator->translateFor($player, 'item.name'));
        $lore = $this->translator->translateFor($player, 'item.lore');
        $item->setLore($lore !== '' ? explode("\n", $lore) : []);

        $item->getNamedTag()->setByte(self::NBT_TAG, 1);
        return $item;
    }

    public function isSelectorItem(Item $item): bool {
        return !$item->isNull() && $item->getNamedTag()->getTag(self::NBT_TAG) !== null;
    }

    public function giveSelectorItem(Player $player): void {
        if (!$player->isOnline()) {
            return;
        }

        $inventory = $player->getInventory();
        foreach ($inventory->getContents() as $slot => $existing) {
            if ($this->isSelectorItem($existing)) {
                $inventory->clear($slot);
            }
        }

        $targetSlot = (int)$this->getConfig()->getNested('item.slot', 4);
        if ($targetSlot < 0 || $targetSlot > 8) {
            $targetSlot = 4;
        }

        $inventory->setItem($targetSlot, $this->createSelectorItem($player));
    }

    public function openSelectorForm(Player $player): void {
        if (!$player->isOnline()) {
            return;
        }
        $player->sendForm(new ServerSelectorForm($this, $player));
    }
}
