# Plugin Check

## Version 2.0.1 checks: 19 November 2026

Plugin Check 2.2.0 ran against the final extracted Free and Pro 2.0.1 ZIPs in separate Docker WordPress sites with runtime checks enabled. Free had no errors and 32 warnings. Pro had the expected external `Update URI` error and 49 warnings. The warnings concern the retained short hook and global names, the translation loader, and the paid readme's historical 2.0.0 upgrade notice. The 2.0.1 upgrade notice is 159 characters in both readmes. No warnings were hidden.

Plugin Check 2.2.0 ran against the installed release ZIPs in isolated Docker WordPress sites on 18 November 2026. The sites used WordPress 7.1.4 and PHP 8.4.27. The CLI bootstrap enabled the runtime checks.

| Package | Errors | Warnings |
| --- | ---: | ---: |
| Free | 0 | 27 |
| Pro | 1 | 42 |

The Pro error is `plugin_updater_detected`: WordPress.org rejects the `Update URI` header used by external update services. Pro uses `Update URI: https://paidcommunities.com` and is distributed through PaidCommunities. Do not submit the paid ZIP to WordPress.org.

The warnings concern the existing short `sll_*` and `SLL_*` names, WordPress core hook names, the `str_true()` helper, and `load_plugin_textdomain()`. The paid build also reports two short global variable names. The text-domain call loads the bundled PHP and MO catalogs. No warnings were hidden.

The first run also found that the Free upgrade notice exceeded 300 characters. The notice was shortened, the Free ZIP was rebuilt and installed, and Plugin Check passed again without that warning. That change did not affect the paid ZIP. On 19 November, both readmes were updated. The rebuilt ZIPs have the same runtime files as the tested packages; only `readme.txt` changed. Their short descriptions and upgrade notices remain within the directory limits. Plugin Check does not grant formal WordPress.org approval.

## Run the checks again

On the demo site:

```sh
wp plugin install plugin-check --activate --path="$HOME/Sites/simple-ldap-demo"
wp plugin check simple-ldap-login \
  --path="$HOME/Sites/simple-ldap-demo" \
  --require="$HOME/Sites/simple-ldap-demo/wp-content/plugins/plugin-check/cli.php"
```

Keep `plugin check` before the options. Plugin Check needs this order to set up its runtime environment. Without early loading through `--require`, WP-CLI runs only static checks.

The demo links to the full source repository. Its checks can report development files that are excluded from releases. Check the release contents separately:

```sh
npm run build:free
check_dir=$(mktemp -d)
unzip -q dist/simple-ldap-login.zip -d "$check_dir"
wp plugin check "$check_dir/simple-ldap-login" \
  --path="$HOME/Sites/simple-ldap-demo" \
  --require="$HOME/Sites/simple-ldap-demo/wp-content/plugins/plugin-check/cli.php"
```

Check Pro for code issues, with the external update header finding noted above. Read the findings; this Plugin Check version can return exit code zero even when it reports errors. Do not install a ZIP over the demo's source link.
