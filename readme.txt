=== Clicklastica ===
Contributors: digidepot
Tags: content protection, disable right click, prevent copy, disable long press, disable developer tools
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.6.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Clicklastica discourages casual copying by blocking right-click, shortcuts, text selection, and image dragging.

== Description ==

Clicklastica is a lightweight WordPress plugin that helps discourage casual copying of website content.

It silently blocks common actions used to copy text and images without displaying popup messages. The plugin works automatically after activation and requires no configuration.

Clicklastica is designed to be simple, lightweight, and compatible with most WordPress themes and plugins.

The plugin helps protect website content by blocking right-click context menus, common keyboard shortcuts, text selection, drag-and-drop actions, and mobile image long-press behaviors.

Clicklastica runs only on the frontend. Logged-in users with the edit_posts capability, including administrators and standard editors, authors and contributors, are automatically excluded from protection.

Scoped CSS and isolated JavaScript variables help reduce potential conflicts with other WordPress plugins and themes. Protection remains page-wide, so some interactions provided by other plugins may still be affected.

Clicklastica does not guarantee complete protection against advanced users. Like all browser-based protection tools, determined users may still find ways to access content. However, it helps reduce casual copying attempts without annoying visitors with popup messages or complicated settings.

== Features ==

* Disable right-click context menu
* Block common keyboard shortcuts including F12
* Disable Ctrl+C, Ctrl+U, Ctrl+S and Ctrl+X
* Disable drag and drop
* Disable text selection
* Improved mobile image protection for long press and image dragging
* Silent protection with no popup messages
* No settings required
* Frontend only
* Automatically bypasses administrators
* Automatically bypasses users with the edit_posts capability
* Scoped CSS and isolated JavaScript for improved compatibility

== Installation ==

1. Upload the plugin to the `/wp-content/plugins/` directory, or install it through the WordPress Plugins screen.
2. Activate the plugin.
3. Protection is enabled automatically.

== Frequently Asked Questions ==

= Does this completely prevent content theft? =

No. Like all content protection plugins, Clicklastica helps discourage casual copying but cannot stop determined users.

= Does it affect administrators? =

No. Administrators are automatically excluded so they can continue editing and managing the website normally.

= Can I allow other user roles to bypass protection? =

Users with the edit_posts capability are automatically excluded. Clicklastica does not provide a role-selection setting.

= Does it work on mobile devices? =

Yes. Clicklastica includes protection for Android devices and touchscreen browsers. Protection on Apple Safari may vary because of browser limitations.

== Changelog ==

= 1.6.6 =

* Scoped protection CSS to a dedicated frontend body class.
* Improved JavaScript isolation and compatibility by preserving existing event handlers and removing duplicate listeners.
* Kept existing protection and frontend user exemptions unchanged.

= 1.6.5 =

* Tested compatibility with WordPress 7.2.

= 1.6.4 =

* Tested compatibility with WordPress 7.1.

= 1.6.3 =

* Added support for bypassing protection for selected logged-in user roles.
* Improved compatibility for websites with multiple user roles.
* Minor code improvements.

= 1.6.2 =

* Improved mobile image protection for long press and image dragging.
* Improved compatibility with touchscreen browsers.
* Kept administrator bypass and frontend-only behavior.
* Prevents blocking forms, buttons and editable fields.
* Updated plugin tags to comply with WordPress.org guidelines.

= 1.6 =

* Improved content protection.
* Better compatibility with WordPress 7.0.
* Performance improvements.

= 1.5 =

* Added administrator bypass.
* Improved keyboard shortcut protection.
* Better compatibility with modern browsers.

= 1.0 =

* Initial release.
* Disable right-click.
* Block common keyboard shortcuts.
* Disable text selection.
* Disable drag and drop.

== Upgrade Notice ==

= 1.6.6 =

Improved CSS isolation and JavaScript event handling.

= 1.6.5 =

Tested compatibility with WordPress 7.2.