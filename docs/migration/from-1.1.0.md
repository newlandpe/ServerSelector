# Migrating from 1.1.0

ServerSelector now uses `libLanguage` for translations, following each player's client locale.

- Add `language: en_US` (fallback locale) to `config.yml`.
- Remove the `messages`, `form`, `item.name`, and `item.lore` keys from `config.yml` — they are now managed in `plugin_data/ServerSelector/languages/*.yml` (`en_US.yml` and `uk_UA.yml` are created automatically on startup).
- Note that placeholders in language files use `%server%` and `%player%` (instead of `{server}` and `{player}`), and `item.lore` is a single string (use `\n` for multiple lines).
- For entries under `servers`, `name` and `subtitle` are now optional: if omitted, they are loaded from `servers.<id|address>.name` and `servers.<id|address>.subtitle` in `languages/*.yml`; if set inline in `config.yml`, they override the translation.
