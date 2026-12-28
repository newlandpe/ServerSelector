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

namespace Newlandpe\ServerSelector\form;

use Newlandpe\ServerSelector\Main;
use Newlandpe\ServerSelector\server\Server;
use pocketmine\form\Form;
use pocketmine\player\Player;

final class ServerSelectorForm implements Form {

    /** @var list<array{server: Server, name: string, subtitle: string}> */
    private array $entries = [];

    private string $title;
    private string $content;

    public function __construct(private readonly Main $plugin, Player $player) {
        $translator = $this->plugin->getTranslator();
        $this->title = $translator->translateFor($player, 'forms.title');
        $this->content = $translator->translateFor($player, 'forms.content');

        $serverList = $this->plugin->getServers();
        foreach ($serverList->all() as $server) {
            $this->entries[] = [
                'server' => $server,
                'name' => $serverList->getName($server, $player),
                'subtitle' => $serverList->getSubtitle($server, $player),
            ];
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array {
        $buttons = [];
        foreach ($this->entries as $entry) {
            $text = $entry['subtitle'] !== ''
                ? $entry['name'] . "\n" . $entry['subtitle']
                : $entry['name'];
            $button = ['text' => $text];
            $image = $entry['server']->image;
            if ($image !== '') {
                $button['image'] = [
                    'type' => str_starts_with($image, 'http') ? 'url' : 'path',
                    'data' => $image,
                ];
            }
            $buttons[] = $button;
        }

        return [
            'type' => 'form',
            'title' => $this->title,
            'content' => $this->content,
            'buttons' => $buttons,
        ];
    }

    public function handleResponse(Player $player, mixed $data): void {
        if (!is_int($data) || !isset($this->entries[$data])) {
            return;
        }

        $this->plugin->transferToServer($player, $this->entries[$data]['server']);
    }
}
