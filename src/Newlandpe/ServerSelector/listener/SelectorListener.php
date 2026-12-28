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

namespace Newlandpe\ServerSelector\listener;

use Newlandpe\ServerSelector\Main;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDropItemEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerItemUseEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\player\PlayerRespawnEvent;
use pocketmine\player\GameMode;
use pocketmine\player\Player;

final class SelectorListener implements Listener {

    /** @var array<string, float> */
    private array $lastOpen = [];

    public function __construct(private readonly Main $plugin) {}

    /**
     * @priority MONITOR
     */
    public function onJoin(PlayerJoinEvent $event): void {
        if ($this->plugin->shouldGiveOnJoin()) {
            $this->plugin->giveSelectorItem($event->getPlayer());
        }
    }

    /**
     * @priority MONITOR
     */
    public function onRespawn(PlayerRespawnEvent $event): void {
        $player = $event->getPlayer();
        if ($this->plugin->canGiveOnRespawn($player)) {
            $this->plugin->giveSelectorItem($player);
        }
    }

    /**
     * @priority NORMAL
     * @ignoreCancelled true
     */
    public function onItemUse(PlayerItemUseEvent $event): void {
        if (!$this->plugin->isSelectorItem($event->getItem())) {
            return;
        }
        $event->cancel();
        $this->openDebounced($event->getPlayer());
    }

    /**
     * @priority NORMAL
     * @ignoreCancelled true
     */
    public function onInteract(PlayerInteractEvent $event): void {
        if ($event->getAction() !== PlayerInteractEvent::RIGHT_CLICK_BLOCK) {
            return;
        }
        if (!$this->plugin->isSelectorItem($event->getItem())) {
            return;
        }
        $event->cancel();
        $this->openDebounced($event->getPlayer());
    }

    /**
     * @priority NORMAL
     * @ignoreCancelled true
     */
    public function onDropItem(PlayerDropItemEvent $event): void {
        if (!$this->plugin->isInventoryLocked()) {
            return;
        }
        if ($this->plugin->isSelectorItem($event->getItem())) {
            $event->cancel();
        }
    }

    /**
     * @priority NORMAL
     * @ignoreCancelled true
     */
    public function onInventoryTransaction(InventoryTransactionEvent $event): void {
        if (!$this->plugin->isInventoryLocked()) {
            return;
        }
        $transaction = $event->getTransaction();
        if ($transaction->getSource()->getGamemode() === GameMode::CREATIVE()) {
            return;
        }
        foreach ($transaction->getActions() as $action) {
            if ($this->plugin->isSelectorItem($action->getSourceItem()) || $this->plugin->isSelectorItem($action->getTargetItem())) {
                $event->cancel();
                return;
            }
        }
    }

    public function onQuit(PlayerQuitEvent $event): void {
        unset($this->lastOpen[strtolower($event->getPlayer()->getName())]);
    }

    private function openDebounced(Player $player): void {
        $key = strtolower($player->getName());
        $now = microtime(true);
        if (isset($this->lastOpen[$key]) && ($now - $this->lastOpen[$key]) < 0.5) {
            return;
        }
        $this->lastOpen[$key] = $now;
        $this->plugin->openSelectorForm($player);
    }
}
