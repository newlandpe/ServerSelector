# Migrating from 1.0.1

Add the new keys under `messages` in your `config.yml` if you want to customize them:

- `messages.server-not-found`
- `messages.player-not-found`
- `messages.no-permission-others`
- `messages.transferred-other`

You can copy them from [`resources/config.yml`](../../resources/config.yml). You may also add an optional `id` field to entries under `servers` for use with `/servers <id|address>`.

Existing `config.yml` files continue to work without changes using built-in defaults.
