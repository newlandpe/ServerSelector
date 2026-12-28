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

    /** @var list<Server> */
    private array $servers;

    private string $title;
    private string $content;

    public function __construct(private readonly Main $plugin) {
        $rawTitle = $this->plugin->getConfig()->getNested('form.title', '§lВибір сервера');
        $this->title = is_string($rawTitle) ? $rawTitle : '§lВибір сервера';

        $rawContent = $this->plugin->getConfig()->getNested('form.content', '§7Оберіть сервер, на який бажаєте перейти:');
        $this->content = is_string($rawContent) ? $rawContent : '§7Оберіть сервер, на який бажаєте перейти:';

        $this->servers = $this->plugin->getServers()->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array {
        $buttons = [];
        foreach ($this->servers as $server) {
            $text = $server->subtitle !== ''
                ? $server->name . "\n" . $server->subtitle
                : $server->name;
            $button = ['text' => $text];
            if ($server->image !== '') {
                $button['image'] = [
                    'type' => str_starts_with($server->image, 'http') ? 'url' : 'path',
                    'data' => $server->image,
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
        if (!is_int($data) || !isset($this->servers[$data])) {
            return;
        }

        $this->plugin->transferToServer($player, $this->servers[$data]);
    }
}
