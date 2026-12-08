# Changelog

## 0.1.1 (2026-12-08)

### Fixed

- `RemembersQueryParams` reads the `Referer` only on Livewire update requests. On a full page load the `Referer` is the previous page, so a filter in its URL (for example `?search=`) stopped this list from restoring its own remembered value of the same name.

## 0.1.0 (2026-11-17)

First release: the Livewire and Eloquent traits shared by Synapse, webms and file-manager, as one standalone package.

### Added

- `WithDeleteToken`: encrypted, session- and class-bound delete tokens, stable per record for the session, with bulk `validateDeleteTokens()` (all-or-nothing).
- `RemembersQueryParams`: remembers chosen list properties in the session; the URL always wins.
- `WithSortablePagination`: sortable columns, sort-field whitelist and page size.
- `WithReturnUrl`: `?back=` return URLs for forms with `redirectBack()`.

### Changed from Synapse and webms

- `RemembersQueryParams` syncs restored values into the address bar with Livewire's `$this->js()`. The `webms-restored-query` / `synapse-restored-query` event and its host JavaScript listener are no longer needed. The session key prefix is `wire-util:query_params:`.
- `RemembersQueryParams::forgetRememberedParams()` now works from a Livewire action. Before, the end-of-request save wrote the values straight back.
- `RemembersQueryParams` skips a stored value that no longer fits its property's type. Before, a deploy that changed the type left users with an old session on a 500 page.
- `WithSortablePagination` validates the page size against `allowedPerPage()` (default 10/15/25/50) through `validatedPerPage()`, and goes back to page 1 when the sort or page size changes. The Synapse docblock promised a page reset that wasn't implemented.

### Security

- `WithSortablePagination`: `$perPage` is client-writable, so a forged value (for example `perPage=100000`) no longer reaches the query when the component pages with `validatedPerPage()`.
- `WithReturnUrl` compares the port as well as scheme and host. It rejects `//host`, control characters and whitespace, and any backslash, and accepts same-origin relative paths (which Synapse rejected). Browsers read `\` as `/`, so `http://evil.test\@app.test` passed the Synapse check (PHP saw the app's host) while the browser went to `evil.test`.
