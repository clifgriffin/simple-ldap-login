# PaidCommunities launch record

Updated: 2026-11-19. Catalog publication and checkout were verified on 2026-11-18.

## Version 2.0.1 released: 2026-11-19

- Free source: `6812ba116cfba4a3f60286263791299e5d864640`. Paid source: `c188910a0083c58ab8d6e10dfd77bad50c9aa43a`. Both branches and the `2.0.1` tags were pushed to GitHub. Both source-commit check runs passed.
- The full release checks passed: source tests, PHP standards, JavaScript and CSS lint, package checks, all 24 catalogs, and all 36 real WordPress/OpenLDAP/Samba AD configurations. Composer validation and the production dependency audit passed. See [Plugin Check](plugin-check.md) for its findings.
- The final readme copy changed after the matrix ZIPs were built. Every other file in each final ZIP matches its tested package. Both readmes and the plugin headers identify 2.0.1.
- PaidCommunities released 2.0.1 on the Simple LDAP Login parent product for both paid plans. Its admin download matches the final paid ZIP exactly: 1,915,367 bytes, SHA-256 `c3bfaa2f64eecb8dbdc12bd4f1fb9e3da1596f007d9b27aa23b369a5734e9fb5`.
- SVN revision `3812605` published Free to `trunk/` and `tags/2.0.1/`, with stable tag 2.0.1. All 768 files in the public WordPress.org download match the final Free ZIP. The local build is 1,888,283 bytes, SHA-256 `f0f38c44f4eb7a35f440e21e434b60cf930148db72d4e50a224081fc856191e3`. Existing IDE files were excluded from the commit.

## Prepared

- Parent: `prd_9TSP2lBG2KzRAHhQ`, Simple LDAP Login. Pro and Enterprise remain linked children.
- Parent release: Version 2.0.0, Released on 2026-11-18 after user approval. The file tested that day was: `simple-ldap-login-pro-2.0.0.zip`, 2,539,878 bytes. Minimum WordPress: 6.5. Tested WordPress: 7.1.4. Minimum PHP: 8.1.
- The admin download on 2026-11-18 matched the local paid build at that time. SHA-256: `350ea34aca1140e30c00f6f9bc40b1715ec319bf56bb16186811e80dd39cde9e`.
- Shared description, both icon sizes, both banner sizes, and eight screenshots were saved on the parent. Both plans use these assets and the same paid ZIP.
- Pro and Enterprise are Published child products. Public checkout pages show USD 99 and USD 499 per year. Each plan covers one site.
- Live and test Stripe connections show Connected. Tax calculation is off.
- The previous 36-configuration integration matrix passed. See [test results](testing.md).
- Real SDK activation and parent update checks passed for Pro and Enterprise. The service returned the correct child ID in each case. Both temporary `.test` activations were removed. No customer license was changed.
- Published download and WordPress dashboard update tests passed with both Pro and Enterprise test licenses. Each SDK request returned 2.0.0 from the parent. Each downloaded ZIP matched the tested SHA-256. Settings, migration backups, and activation stayed unchanged. Temporary service activations were removed.
- The user completed the Pro preview checkout with Stripe test card 4242. The receipt showed order `ord_9Tb7iwrkZowdvrVM`, USD 99, an issued license key, and a download link. The receipt stated that a confirmation email was sent; inbox delivery was not checked. No real payment was made.
- WordPress Plugin Check completed on both ZIPs. The Free upgrade notice was shortened and checked again. See [Plugin Check](plugin-check.md).

- On 2026-11-19, the final paid ZIP replaced the parent release file. PaidCommunities names the download `simple-ldap-login-2.0.0.zip`. The release remains Released. Its admin download matches `dist/simple-ldap-login-pro.zip`: 2,539,903 bytes, SHA-256 `d6a76611faee4d616197a23fb24b9c8faabf7f4e97db942a3f94de500ac699a6`. Both policy links are present and the preview statement is absent. Only `readme.txt` changed from the ZIP used for the integration and update tests.

## WordPress.org release prepared: 2026-11-19

The local SVN checkout at `/Users/cliftongriffin/Repositories/WP.org/simple-ldap-login` has the Free 2.0.0 package in `trunk/` and `tags/2.0.0/`. All 1,642 files in each tree match the final Free ZIP exactly. The ZIP is 2,512,833 bytes, SHA-256 `227158bdf6942c5620a70a32e44b3ef28a70e1ea6b4b713cf84e42f0fd8f0deb`. Only the readme changed from the previous tested Free ZIP. The 2.0.0 changelog describes customer changes and omits build details and paid-plan notes. The eight listing assets are also staged; old duplicate screenshots are scheduled for removal.

The first commit was rejected because the saved HTTPS account was `reviewbird`, which cannot write to this plugin. No SVN revision was created. The working copy remains on HTTPS. The user will authenticate with the plugin maintainer account and commit the prepared release. No further commit was attempted after the user took over publication.

SVN publication was confirmed on 2026-11-19: artwork revision `3812485`, trunk revision `3812496`, and 2.0.0 release revision `3812516`, all committed by `clifgriffin`.

## Open checks and user decision

- The browser receipt-download wait timed out. On 2026-11-19, the user chose to assume that download works and stop that test. It is unverified, not a passed test. The separate SDK downloads and WordPress updates passed for both plans.
- Enterprise checkout and the payment lifecycle tests for cancellation, renewal, refunds, and plan changes remain untested against the service. Source tests cover license status changes with controlled responses.
- Tax calculation is off. The business's tax and checkout terms still need review. The public [privacy policy](https://simpleldaplogin.com/privacy/) and [terms](https://simpleldaplogin.com/terms/) were verified and linked in both readmes on 2026-11-19.

## Optional hosted pricing page

This issue does not block launch. The plugin's Buy Pro, Buy Enterprise, and Get Enterprise links use direct checkout URLs through `Commerce::checkout_url()`. No customer link to the hosted pricing page was found in this repository. Fix its editor only if that page will be used.

The product family editor still does not retain its title, description, and feature changes. On 2026-11-18, both plan cards were filled with the implemented features and saved. After reload, the customer preview again showed `Feature Example 1` and the generic website description. Do not use this hosted pricing page until the provider fixes it. The direct checkout links show the correct product and annual price.

## Test and live payments

The dashboard's Test label only selects the records shown. It does not change checkout payment processing. Public checkout URLs use live Stripe keys. Use **Products > Preview Checkout** for test payments, and confirm the `TEST MODE` label and Stripe test key mode. Preview tokens expire after 30 minutes. Do not put these tokens in documentation or public links. See [PaidCommunities test-mode documentation](https://paidcommunities.com/documentation/getting-started/test-mode).
