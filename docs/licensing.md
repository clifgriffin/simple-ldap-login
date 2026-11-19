# Pro and Enterprise licenses

Free LDAP login needs no license. One paid ZIP, `simple-ldap-login-pro.zip`, contains the Pro and Enterprise features. The purchased child product controls access. Both packages use the same plugin folder.

## Product catalog

The parent product is **Simple LDAP Login**, ID `prd_9TSP2lBG2KzRAHhQ`. Activation, update checks, and plugin information use this ID. The parent holds the release for both plans. It is not sold.

| Child product | Annual price | Sites | Product ID | Plan ID |
| --- | --- | --- | --- | --- |
| Pro | USD 99 | 1 | `prd_9QyrKxQpvZGrcCW8` | `plan_9R8xkMlq1nmCekmG` |
| Enterprise | USD 499 | 1 | `prd_9R92jB1prxMfJR36` | `plan_9R937DcDDy4wMH4x` |

Both child products were linked to the parent in PaidCommunities on 2026-11-17. The parent remains Draft. Version 2.0.0 was uploaded and released on 2026-11-18 after user approval. Its downloaded ZIP matches the local tested build. The product family `prgrp_9R8wuq4vA3Dtc9b8` is separate from the parent product. Checkout uses the child product and its billing plan. A family ID, billing plan, price, or submitted product field cannot enable features.

## SDK integration

The Composer dependency is pinned to `paidcommunities/wordpress-sdk` `0.0.5`. This version stores purchased product IDs during activation and update checks. See the [SDK tier guide](https://github.com/paidcommunities/paidcommunities-wordpress-sdk/blob/0.0.5/README.md) and [changelog](https://github.com/paidcommunities/paidcommunities-wordpress-sdk/blob/0.0.5/CHANGELOG.md).

`Pro\PaidCommunities_Config` extends `PluginConfig` and supplies the parent product ID. The native SDK handles activation, deactivation, updates, and plugin information. The paid ZIP uses `Update URI: https://paidcommunities.com`. Free keeps WordPress.org updates and has no license form.

`SimpleLdapLogin\License` extends the SDK license. It stores the parent in `product_id` and the purchased children in `product_ids`. Its read/save/delete methods preserve the `sll_pro_license` option, encrypted activation secret, site address binding, and site/network scope. The original license key is not stored.

The plugin requires the parent record format. It does not migrate old child-bound records or infer access from an installed edition. Development sites with an old record must activate their key again.

The activation component and PHP fallback use the native SDK handlers. Submitted product or plan fields are ignored. Capability and nonce checks run before changes. SDK 0.0.5 keeps the saved license when authorization fails. An authorized deactivation clears the record, including when its service request fails.

## Feature access and checks

The SDK supplies child IDs as `product_ids` during activation and as `license.product_ids` during update checks. `getProductIds()` and `hasProductId()` read the saved values. Pro features require active status and a known Pro or Enterprise child. Enterprise features require the Enterprise child. If both children are present, Enterprise takes priority. Settings must also enable optional features.

| Service result | Feature behavior |
| --- | --- |
| Active Pro child | Pro features can run. |
| Active Enterprise child | Pro and Enterprise features can run. |
| Empty, missing, parent-only, or unrelated child IDs | Paid features stop. No previous plan is retained. |
| Confirmed expired or inactive status | Paid features stop. |
| Confirmed renewal or plan change | Saved access follows the returned children. |
| Invalid response or failed service request | Keep the last saved status and access. |

WordPress plugin-update checks refresh license status and child IDs. Login reads local state and makes no license request. **Check license** clears the SDK cache entry for the parent, version, and activation secret, then uses the same update controller. A successful activation or check makes one service request. The SDK also checks inactive licenses so that renewal can restore access.

WordPress normally schedules update checks twice daily. Cron needs traffic or a system task. A delayed check delays plan changes. The plugin adds no separate license schedule.

HTTP filters limit this plugin's requests to ten seconds, block redirects, and limit response size. Malformed child IDs, unknown active result codes, and a mismatched parent slug are rejected. `invalid_product` overrides an active status. Missing child IDs are set to an empty list before the SDK saves the response, so a replacement key cannot inherit old access.

The update callback suppresses results without a download and results for inactive licenses. Exceptions do not break the settings page. Other plugins' SDK requests and download handling remain unchanged.

LDAP password login, account creation, group restrictions, and local recovery remain available. Existing suspensions, settings, and user data remain in place. Expiry does not end existing WordPress sessions.

## Purchases and plan changes

Free links to each child product's checkout. After purchase, install the paid ZIP from the receipt and activate the key. Both plans use that ZIP. Changing plans needs no package replacement.

**Get Enterprise** opens checkout for a new license. It does not change or cancel the Pro subscription. Manage that subscription through PaidCommunities. After purchase, deactivate the old key and activate the new key. A service change to an existing license takes effect on the next successful check.

Activation sends the license key, site domain, plugin version, parent product ID, and server IP address. Later checks use the activation secret. LDAP credentials and directory records are not sent.

## Verification and release limits

Source tests run the native SDK handlers and updater with controlled HTTP responses. They cover both child products and storage scopes, plan changes, missing and malformed child IDs, cache clearing, authorization failure, expiry, renewal, copied sites, and encrypted storage. Package tests check both plans in the same paid ZIP. Docker fixtures use that ZIP for the Pro and Enterprise test sites.

Real API activation and parent update checks passed for both child products on 2026-11-18. The tests used existing licenses restricted to `.test` domains, and both temporary activations were removed. See the [launch record](launch-readiness.md).

The Pro test checkout issued a license and receipt. Published parent downloads and WordPress updates passed for both plans. The browser receipt-download test was skipped at the user's request. Payment lifecycle and other service acceptance tests remain open in the [launch record](launch-readiness.md). See the [release checklist](release-checklist.md).
