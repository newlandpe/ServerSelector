# <img src=".github/logo.png" align="right" width="128" alt="ServerSelector logo">ServerSelector [![Build](https://github.com/newlandpe/ServerSelector/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/ServerSelector/actions/workflows/build.yml)

A PocketMine-MP lobby plugin that gives players a hotbar selector item and an interactive form menu for transferring between WaterdogPE servers, with optional XAuth v2 integration.

## Features

- **Hotbar Selector Item:** Places a customizable NBT-tagged item (compass by default) in a configured hotbar slot on join or respawn.
- **Interactive Server Form:** Opens a SimpleForm menu displaying configured servers with optional subtitles and texture/URL button icons.
- **Inventory Protection:** Optionally locks the selector item so players cannot drop or move it outside creative mode.
- **XAuth v2 Integration:** When XAuth is installed, delays giving the selector item until `PlayerAuthenticateEvent` completes (and checks authentication status on respawn).
- **`/servers` Command:** Provides `/servers [id|address]` (alias `/server`) to open the selection menu or transfer directly by server `id` or `address`.
- **Localization:** Includes English and Ukrainian translations that follow the player's client language, with a configurable fallback.

## Dependencies

- **Optional:** [XAuth](https://github.com/newlandpe/xauth-pmmp) (delays selector item delivery until player authentication completes).
- **Proxy:** [WaterdogPE](https://github.com/WaterdogPE/WaterdogPE) (required when using named backend server targets such as `survival-1` and `lobby-1`).

## Installation

Install ServerSelector on your PocketMine-MP server by following these steps:

1. Download the latest `ServerSelector.phar` from the [Build](https://github.com/newlandpe/ServerSelector/actions/workflows/build.yml) workflow artifacts or [Releases](https://github.com/newlandpe/ServerSelector/releases).
2. Place `ServerSelector.phar` into the `plugins/` folder of your PocketMine-MP server.
3. Configure `plugin_data/ServerSelector/config.yml` with your server list and item preferences.
4. Restart your server.

The required virion (`libLanguage`) is declared in `.poggit.yml` and included in the built PHAR.

## Form Button Icons

Each server entry's `icon` value accepts a resource-pack texture path, an HTTP(S) image URL, or `""` for no icon. The shipped defaults use the shared [`NewLand Plugin Icons`](https://github.com/newlandpe/newland-rp/tree/plugin-icons) resource pack; add it to the server's resource stack for clients to see the icons. Existing configs using the older `image` key continue to work.

## Languages

The plugin ships with `en_US` and `uk_UA`. Messages, item text, form text, and server names/subtitles follow the player's client language; `language` in `config.yml` sets the fallback. To add a language, create a file in `languages/` named after its locale.

## Configuration

`plugin_data/ServerSelector/config.yml`:

```yaml
# ServerSelector Configuration

# Fallback locale used when a player's client locale is unavailable.
language: en_US

item:
  id: "compass"
  slot: 4
  lock-inventory: true

# Server entries for the selector form and /servers <id|address>.
# name and subtitle are optional; otherwise taken from languages/*.yml (servers.<id|address>).
# icon is a resource-pack texture path, an HTTP(S) URL, or "" for no icon.
servers:
  - id: "survival-1"
    address: "survival-1"
    port: 19132
    icon: "textures/newland/icons/sword"
  - id: "lobby-1"
    address: "lobby-1"
    port: 19132
    icon: "textures/newland/icons/server"
```

## Commands & Permissions

| Command | Aliases | Permission | Default | Description |
| --- | --- | --- | --- | --- |
| `/servers` | `/server` | `serverselector.command.servers` | `true` | Open the server selector form. |
| `/servers <id\|address>` | `/server <id\|address>` | `serverselector.command.servers` | `true` | Transfer directly to a configured server by `id` or `address`. |
| `/servers <id\|address> <player>` | `/server <id\|address> <player>` | `serverselector.command.servers.others` | `op` | Transfer another player to a configured server (works from console). |

## Migration

- [From 1.1.0](docs/migration/from-1.1.0.md)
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
