# ServerSelector

[![Build](https://github.com/newlandpe/ServerSelector/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/ServerSelector/actions/workflows/build.yml)

A PocketMine-MP lobby plugin that gives players a hotbar selector item and an interactive form menu for transferring between WaterdogPE servers, with optional XAuth v2 integration.

## Features

- **Hotbar Selector Item:** Places a customizable NBT-tagged item (compass by default) in a configured hotbar slot on join or respawn.
- **Interactive Server Form:** Opens a SimpleForm menu displaying configured servers with optional subtitles and texture/URL button icons.
- **Inventory Protection:** Optionally locks the selector item so players cannot drop or move it outside creative mode.
- **XAuth v2 Integration:** When XAuth is installed, delays giving the selector item until `PlayerAuthenticateEvent` completes (and checks authentication status on respawn).
- **`/servers` Command:** Provides `/servers [id|address]` (alias `/server`) to open the selection menu or transfer directly by server `id` or `address`.

## Dependencies

- **Optional:** [XAuth](https://github.com/newlandpe/xauth-pmmp) (delays selector item delivery until player authentication completes).
- **Proxy:** [WaterdogPE](https://github.com/WaterdogPE/WaterdogPE) (required when using named backend server targets such as `survival-1` and `lobby-1`).

## Installation

1. Download the latest `ServerSelector.phar` from the [Build](https://github.com/newlandpe/ServerSelector/actions/workflows/build.yml) workflow artifacts or [Releases](https://github.com/newlandpe/ServerSelector/releases).
2. Place `ServerSelector.phar` into the `plugins/` folder of your PocketMine-MP server.
3. Configure `plugin_data/ServerSelector/config.yml` with your server list and item preferences.
4. Restart your server.

## Configuration

`plugin_data/ServerSelector/config.yml`:

```yaml
# ServerSelector Configuration

item:
  id: "compass"
  slot: 4
  name: "§r§b§lВибір сервера"
  lore:
    - "§r§7Натисніть, щоб обрати сервер"
  lock-inventory: true

form:
  title: "§lВибір сервера"
  content: "§7Оберіть сервер, на який бажаєте перейти:"

messages:
  transferring: "§aПерехід на сервер §f{server}§a..."
  command-only-in-game: "§cЦю команду можна використовувати лише в грі."
  server-not-found: "§cСервер §f{server}§c не знайдено."
  player-not-found: "§cГравця §f{player}§c не знайдено."
  no-permission-others: "§cУ вас немає дозволу переносити інших гравців."
  transferred-other: "§aГравця §f{player}§a перенесено на сервер §f{server}§a."

# Optional "id" field can be set on each server for use with /servers <id|address>
servers:
  - name: "Виживання"
    subtitle: "§7Основний сервер виживання"
    address: "survival-1"
    port: 19132
    image: "textures/items/diamond_sword"
  - name: "Лобі"
    subtitle: "§7Головне лобі"
    address: "lobby-1"
    port: 19132
    image: "textures/items/compass_item"
```

## Commands & Permissions

| Command | Aliases | Permission | Default | Description |
| --- | --- | --- | --- | --- |
| `/servers` | `/server` | `serverselector.command.servers` | `true` | Open the server selector form |
| `/servers <id\|address>` | `/server <id\|address>` | `serverselector.command.servers` | `true` | Transfer directly to a configured server by `id` or `address` |
| `/servers <id\|address> <player>` | `/server <id\|address> <player>` | `serverselector.command.servers.others` | `op` | Transfer another player to a configured server (works from console) |

## Migration

- [From 1.0.1](docs/migration/from-1.0.1.md)

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This project is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
