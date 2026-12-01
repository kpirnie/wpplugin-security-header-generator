# Security Policy

## Supported versions

Security fixes are applied to the latest release and the `main` branch. Please reproduce any issue on the latest version before reporting it.

## Reporting a vulnerability

**Do not open a public issue, pull request, or discussion for a security problem.**

Report it privately using one of:

- GitHub's **Report a vulnerability** button under the repository's **Security** tab, when available
- Email: iam@kevinpirnie.com

Please include:

- A description of the vulnerability and its impact
- Steps to reproduce, or a proof of concept
- The affected version or commit
- Your WordPress, PHP, and browser versions, plus any relevant web server, cache, or CDN
- Any suggested fix

Remove real credentials, API tokens, and private hostnames from anything you send.

## What to expect

- You will receive an acknowledgement of your report.
- The report will be validated, and you may be asked for more detail.
- A fix is prepared and released, and you are credited in the release notes unless you prefer to stay anonymous.
- Please allow time for a fix to ship before disclosing the issue publicly.

## Scope

In scope: Security Header Generator's header and policy generation, WordPress settings handlers, settings import and export, and release tooling.

Out of scope: vulnerabilities in third-party software such as WordPress core, other plugins, themes, and bundled dependencies. Report issues in how this plugin uses a dependency here. Also out of scope are findings that require an already-compromised host or administrator account, and denial of service through excessive resource use by an authenticated administrator.
