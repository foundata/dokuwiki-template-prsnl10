# Changelog

<!--
SPDX-FileCopyrightText: foundata GmbH <https://foundata.com>
SPDX-License-Identifier: GPL-2.0-only
-->

Notable, user-facing changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
Releases use the DokuWiki date format (`YYYY-MM-DD`).


## [Unreleased]

### Added

- Optional header search and settings for page width, minimum content
  height, header columns and title size. Thanks to
  [brenard](https://github.com/foundata/dokuwiki-template-prsnl10/pull/3)
  for the proposal.

### Changed

- Header navigation uses the nearest readable page, searching from the current
  namespace up to the wiki root.
- Wiki pages use local fonts.

### Fixed

- Wrapped page titles and keyboard focus stay visible.
- Footer links work with interactive plugins such as Bookcreator.
- Image details show metadata and link only to pages the reader can access.
- Template assets load on Apache 2.4 without `mod_access_compat`.
