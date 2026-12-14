# WooCommerce MCP Abilities

Standalone WordPress plugin providing WooCommerce administration abilities through the native WordPress Abilities API and a compatible MCP adapter.

## Development status

Pre-release. Not ready for production.

## Initial scope

- Product listing, retrieval, creation, updates and trash.
- Product category listing, retrieval, creation, updates and deletion.
- Native WooCommerce CRUD APIs and WordPress taxonomy APIs.
- Explicit MCP exposure metadata and operation-specific capability checks.

## Architecture

This plugin registers abilities only. Authentication, OAuth and MCP transport belong to the host adapter. No dependency on Etch.

Requires WordPress 6.9 or later, PHP 7.4 or later and WooCommerce. Compatibility requirements are provisional until integration testing.

Existing native WooCommerce abilities should be evaluated before adding overlapping operations.

## Development workflow

Manual CI only. Integration and permission tests must pass before the first release. No automatic test runs on every push.

## License

GPL-2.0-or-later.
