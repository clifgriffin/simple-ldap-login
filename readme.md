# Simple LDAP Login

Use the [Herd demo](docs/demo.md) for manual tests with the current plugin source and Docker LDAP accounts.

Use the [Docker test environments](docs/docker-tests.md) to test the Free, Pro, and Enterprise release ZIPs with OpenLDAP or Samba AD.

Use Active Directory or OpenLDAP accounts to log in to WordPress. The plugin requires WordPress 6.5 or later and PHP 8.1 or later, with LDAP, OpenSSL, and iconv.

Version 2.0.1 restores integration filters and adds hook documentation. Complete the [release checks](docs/release-checklist.md) before each release. Source checks use simulated directory responses. Docker tests use real WordPress, MariaDB, OpenLDAP, Samba AD, and Apache server sign-on. Microsoft AD and Kerberos still need deployment tests.

Free includes password login, account creation, required groups, nested and primary AD groups, standard profile attributes, network settings, and one LDAP server. Pro costs USD 99 per year and adds backup LDAP servers, server SSO, custom metadata mappings, group role rules, and profile updates. Enterprise costs USD 499 per year and adds scheduled account import and access removal, multisite membership rules, and audit history with retention and CSV export. Both paid plans cover one site. Both paid plans use the same Pro ZIP. The `sll_user_meta_data` filter works in every edition without a license. Automatic LDAP mappings remain a paid feature.

For a direct upgrade from 1.x, install the Pro ZIP and activate a Pro or Enterprise license if the site uses backup LDAP servers, server SSO, or automatic LDAP-to-user-meta mapping. The `sll_user_meta_data` filter works in Free. Test the upgrade on a site copy and keep a working local administrator account.

## Development

Use Composer 2, PHP 8.2 or later for package builds, and the Node LTS version in `.nvmrc`. The installed plugin requires PHP 8.1 or later.

```sh
composer install
nvm use
npm ci
composer check
npm run lint
npm run test:packages
```

These commands check Free and need no paid repo. Run `npm run test:release` before a Free release. For all three editions, install the paid repo as described below and run `npm run test:release:paid`. The paid suite also checks native package replacement and server SSO. See the [coverage map](docs/test-coverage.md).

See the [translation guide](docs/translations.md) for the 24 bundled locales and translation commands.

Composer manages PSR-4 autoloading, WordPress Coding Standards, and PHP compatibility checks. LdapRecord provides the LDAP connection and directory model APIs. The PHP LDAP extension remains a server requirement. Plugin code uses library methods for each LDAP operation. The source checks use the library transport fake without WordPress or a directory server.

The selected directory schema still controls login attributes and bind names. LdapRecord handles AD account filters, nested groups, primary groups, and SID conversion. OpenLDAP group queries use the saved schema attributes. Existing settings and WordPress hooks keep their current format.

The client has a small compatibility step for LdapRecord 4.1 password handling. It encodes ampersands and the literal password `0` before the library decodes them. Real directory tests check that passwords keep their exact bytes. Remove this step when the library preserves those bytes itself.

`@wordpress/scripts` checks the CSS, JavaScript, and package metadata. It also creates the release ZIP. The settings screen uses WordPress forms and CSS.

```sh
npm run build:free
# With the paid checkout installed:
npm run build:all
```

The ZIPs in `dist/` are:

| Command | ZIP | Contents |
| --- | --- | --- |
| `build:free` | `simple-ldap-login.zip` | LDAP login and the metadata filter; excludes SSO and automatic metadata mappings |
| `build:pro` | `simple-ldap-login-pro.zip` | Pro and Enterprise features; the purchased child product controls access |

Every ZIP contains the `simple-ldap-login` folder and `Simple-LDAP-Login.php` entry file. Install one edition. It replaces the existing package and does not require an add-on. `npm run plugin-zip` builds Free.

Each build copies release files into a temporary folder, installs production dependencies from the Composer lock files, uses PHP-Scoper to put bundled dependencies under `SimpleLdapLoginVendor`, and calls `wp-scripts plugin-zip`. It then removes the temporary folder. The source files and development dependencies stay unchanged. The PHP-Scoper build tool has its own manifest and lock in `tools/scoper/` and is excluded from the ZIP. Site owners install the ZIP without Composer or Node.

Builds remove vendor development files and keep only Carbon's default English language file. LdapRecord uses Carbon for internal dates, not translated output. The plugin's WordPress translations remain complete. Restore the required Carbon language files before adding translated Carbon output.

The Pro build includes feature classes from `pro/`. Paid features need an active PaidCommunities license for the correct product. The SDK saves license status during WordPress plugin-update checks. Login reads only that local state. Confirmed expiry stops paid features. A missing or unknown product grants no paid features. Existing suspensions and directory identity checks remain enforced. LDAP password login, recovery accounts, settings, and existing user data remain available. See [licensing](docs/licensing.md).

Paid builds use `Update URI: https://paidcommunities.com` and initialize the SDK updater. A published release download and purchase acceptance tests remain required before sales.

### Paid source in a separate repo

This public repo does not track `pro/`. The local folder is a separate Git repo for Pro and Enterprise. It is ignored by the public repo and has no submodule pointer. Keep both checkouts in this layout:

```text
simple-ldap-login/       # Public core repo.
  pro/                  # Separate paid repo.
    bootstrap.php
    readme.txt
    src/
    tests/
```

To set up another workspace, clone the paid repo into `pro/`, then run these commands from the public root:

```sh
composer check:paid
npm run test:packages:paid
npm run test:docker:paid
npm run build:all
```

`composer check` always checks Free. `composer check:paid` checks shared and paid behavior and fails if the paid checkout is missing. The existing individual build commands still work. Paid builds fail if paid source is missing.

Use `git status` for shared changes and `git -C pro status` for paid changes. Commit each repo separately. Keep this public repo's history intact. Removing the paid folder from the current tree does not remove old commits or existing forks.

Public CI checks Free without private credentials. The paid repo has its own workflow that checks out this public repo, installs itself at `pro/`, tests all editions, and saves build artifacts with both commit IDs. It does not push or publish releases. Its `CORE_REF` variable or manual `core_ref` input can select a public commit. See the paid repo's `README.md` for local setup and release commands.

The shared Composer manifest includes the PaidCommunities SDK. Free shows direct plan checkout links without a license form or external scripts. The paid build uses the native SDK handlers with the parent product ID. Stored child product IDs control feature access.

`pro/bootstrap.php` registers the `SimpleLdapLogin\Pro\` namespace with the shared Composer autoloader and starts the paid features through `sll_loaded`. Run Composer from the public root for all editions. Paid ZIPs add the bootstrap, feature classes, and assets to the shared package. Free excludes the paid source and keeps WordPress.org updates.

`npm run test:packages` checks Free. `npm run test:packages:paid` checks all editions. Both check the package contents, stable plugin path, PSR-4 class loading, production autoloaders, file exclusions, and source preservation. Test classes must not enter product ZIPs.

## Settings and migration

The plugin keeps its entry file, `Simple-LDAP-Login.php`, and settings option, `sll_settings`. It uses the original site or network scope. Migration reads the older `simpleldap_*` options, makes one `sll_settings_backup_v1` backup, and keeps the old options and unknown settings keys. A save changes only the submitted fields.

There are two packages: Free and Pro. The Pro ZIP supports both paid plans and checks one parent product ID. No eligibility flag or separate migration package is required. A 1.x site that uses backup LDAP servers, SSO, or automatic LDAP field mapping must install the Pro ZIP and activate a Pro or Enterprise license to retain those features. Free keeps the saved values and shows a notice if they are configured, but it cannot run code that is absent from its ZIP.

An active Pro installation rejects an incoming ZIP that lacks the Pro files. If WordPress deactivated the plugin before this check, the guard restores its original activation scope. To choose Free, deactivate Pro before installing Free.

Existing plain LDAP settings continue to work and show a warning. New installs require TLS by default. TLS failure stops the connection. Install the correct certificate authority on the PHP server; the plugin has no control to disable certificate checks.

Migration converts the search password from hostname-based encryption to AES-256-GCM. If the plugin cannot read the old password, it keeps the stored value. Enter the password again in the settings. Keep WordPress salts stable or set a long, random `SLL_ENCRYPTION_KEY` in `wp-config.php` before setting the search password. Keep this key outside the database. A key change requires password re-entry.

The backup can contain old weakly encrypted credentials. Restrict database backup access. Remove the migration backup after the upgrade and recovery checks are complete. Do not restore it to an active system without a tested recovery plan.

## Login behavior

LDAP checks run before the core password handlers. LDAP-only mode blocks core username, email, and application password fallback for other users. Local administrators retain local password recovery unless an existing `sll_force_ldap` filter explicitly disables it. Other WordPress authentication and user checks remain installed. Group denial blocks local fallback for other users.

For Active Directory, a verified UPN or domain login uses the directory account name when no WordPress account matches the entered name. Existing exact login names are kept. New accounts receive a random local password, never the LDAP password. Standard profile values are set during account creation. The public metadata filter uses the two original suffix keys in every edition. Automatic LDAP attribute mappings require an active paid license. Local edits are kept until the LDAP source value changes. Mappings cannot change protected WordPress account metadata.

Server SSO is included in Pro and Enterprise. It requires a web server that authenticates the user and sets `REMOTE_USER`. It also requires a nonempty search account password and a unique LDAP user result. `DOMAIN\name` identities must match the configured Login domain. See [server SSO](docs/server-sso.md).

The connection and login tests require an administrator action and a nonce. They do not create users or sessions. Save connection settings before running a test.

## Recovery and removal

Keep a separate local administrator account. To stop LDAP password and SSO hooks, add this before WordPress loads in `wp-config.php`:

```php
define( 'SLL_DISABLE_LDAP', true );
```

Log in with a local password, correct the settings, and remove the constant. You can also rename the plugin folder through your host's file manager.

Deactivation keeps your settings. Uninstall removes them only if an administrator selected **Delete settings on uninstall** for that scope. It keeps WordPress users and does not load the plugin or connect to LDAP.

## Extension hooks

All seven filter names from version 1.8.0 remain. Their scope is listed below. An upgrade is not fully compatible with every old callback.

| Filter | Version 2.0 behavior |
| --- | --- |
| `sll_get_setting` | Receives the setting value and key, including calls through the old global object. |
| `sll_force_ldap` | Keeps the inverted boolean meaning in legacy recovery mode. Selected recovery accounts and Off mode do not use this filter. Existing sites migrate to legacy mode. |
| `sll_remove_default_authentication_hook` | Controls local password fallback. It does not remove WordPress filters. Group denial still blocks fallback for users without a recovery exception. |
| `sll_ldap_auth` | Receives a boolean bind result for password login and server SSO. It can deny access but cannot permit a failed bind. |
| `sll_user_has_groups` | Receives the boolean group result and can change it. It also runs when no groups are configured. |
| `sll_user_data` | Receives the account fields before creation, including `user_nicename`. It does not run for existing accounts. |
| `sll_user_meta_data` | Runs in every edition without a license. Free supplies an empty array; integrations can return custom metadata. Licensed Pro supplies mapped LDAP values. Protected account keys cannot be written. |

Metadata callbacks work in Free and after a paid license expires. Saved suffixes still apply to values returned by callbacks. Automatic LDAP mappings and the mapping editor remain in Pro. The actions `sll_auth_success` and `sll_auth_failure` remain. A compatibility class provides the old global object and its settings methods. The old `adLDAP` object and its directory administration methods are no longer available.

`false` from `sll_force_ldap` means that the administrator must use LDAP. Callbacks that used `sll_ldap_auth` to permit a failed bind must change. `sll_auth_success` now runs for both new and existing LDAP accounts. The filter checks in `tests/filters.php` run with `php tests/run.php` and `php tests/run.php paid`.

Directory modules can use `sll_ldap_entry` to add checked group data and `sll_account_verified` to reject an identity before account update actions. `sll_ldap_hosts` selects the servers for a connection; Free supplies only the primary server, and the paid module adds backup servers after a local license check. `sll_settings_defaults` and `sll_validate_setting` add module defaults and input validation. `sll_settings_saved` reports a successful settings write with the scope and before/after arrays. These are local hooks; they do not send data to an external service.

Extensions can register through `sll_loaded`, which supplies the settings and authentication services. Do not call a licensing service during login.

## Product plan

Pro includes backup LDAP servers, server SSO, automatic LDAP field mapping, group role rules, and profile updates. Enterprise includes Pro plus scheduled account import and access removal, multisite membership rules, and audit history with retention and CSV export. A 1.x site that uses backup LDAP servers, SSO, or automatic LDAP field mapping must install the Pro ZIP and activate a Pro or Enterprise license. Central network settings remain free. Multiple independent directories and network configuration templates remain planned features.

PaidCommunities manages purchases, license activation, and status checks. Free has a Go Pro tab with both plan feature lists and direct checkout links. It has no license form and loads no purchase service scripts. Pro replaces Free in the same plugin folder. Its License tab shows the plan returned by PaidCommunities. The SDK checks the parent product and saves the purchased child IDs. Native SDK handlers manage activation and deactivation. Live purchase and published release tests remain required. See the [product plan](docs/product-plan.md).

All editions use GPL-2.0-or-later. Paid features require an active license for the correct product. A service error keeps the last verified status and product access; it does not activate an expired license. Expiry does not end existing WordPress sessions or delete settings. Without Enterprise, saved Enterprise settings stay in place and its controls link to the License tab.

Checkout runs on PaidCommunities when an administrator selects a purchase link. After purchase, install the paid ZIP from the receipt at the same plugin path and activate the key on the License tab. A retained license record stays in place when packages are replaced. Free has no activation controls and cannot run paid feature code.

For an active Pro license, **Get Enterprise** opens checkout for a new Enterprise license. It does not change or cancel the Pro subscription. Manage the Pro subscription separately. After purchase, deactivate the Pro key and activate the Enterprise key.

See [paid account features](docs/pro-features.md) for feature settings, scheduled task requirements, and access rules.
