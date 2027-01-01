# SPDX-FileCopyrightText: foundata GmbH <https://foundata.com>
# SPDX-License-Identifier: GPL-2.0-only
"""Browser regression tests for the prsnl10 template's header and footer."""

from playwright.sync_api import Page, expect


def test_wrapped_site_title_stays_above_the_article(page: Page) -> None:
    page.goto("/demo:start")
    title = page.locator("#tmpl_header_logo a")
    expect(title).to_be_visible()
    # The test wiki's title is too long for one line of the header column.
    assert title.evaluate("e => e.getClientRects().length") > 1

    title_bottom = title.evaluate("e => e.getBoundingClientRect().bottom")
    article_top = page.get_by_role("main").evaluate(
        "e => e.getBoundingClientRect().top"
    )
    assert title_bottom <= article_top


def test_footer_link_returns_to_the_header_by_keyboard(page: Page) -> None:
    # A low window puts header and footer out of each other's sight.
    page.set_viewport_size({"width": 1280, "height": 400})
    page.goto("/demo:long")
    title = page.locator("#tmpl_header_logo a")
    back_to_top = page.locator("#tmpl_footer a[href='#dokuwiki__top']")

    back_to_top.focus()
    expect(back_to_top).to_be_in_viewport()
    expect(title).not_to_be_in_viewport()

    back_to_top.press("Enter")
    expect(title).to_be_in_viewport()
