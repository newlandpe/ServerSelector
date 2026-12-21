<?php

/*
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
 */

declare(strict_types=1);

namespace ChernegaSergiy\ServerSelector;

use ChernegaSergiy\XAuth\Domain\Event\PlayerAuthenticateEvent;
use pocketmine\event\Listener;

final class XAuthListener implements Listener {

    public function __construct(private readonly Main $plugin) {}

    /**
     * @priority MONITOR
     */
    public function onAuthenticate(PlayerAuthenticateEvent $event): void {
        $this->plugin->giveSelectorItem($event->getPlayer());
    }
}
