# Contributing to Security Header Generator

Thanks for taking the time to contribute. This guide covers how to report problems, set up a development environment, and submit changes.

## Reporting bugs

Open an [issue](https://github.com/kpirnie/wpplugin-security-header-generator/issues) and include:

- What you expected to happen and what actually happened
- Steps to reproduce
- Your plugin, WordPress, and PHP versions, plus browser information when relevant
- Relevant log output
- The affected settings, generated response headers, and any relevant cache or CDN

Remove passwords, tokens, keys, and private hostnames from anything you post.

**Security problems must not be reported in public issues.** Follow [SECURITY.md](SECURITY.md) instead.

## Suggesting features

Open an issue describing the problem you want solved before writing code. For larger changes this avoids work on something that doesn't fit the project.

## Development setup

Requirements:

- WordPress 6.9 or later and PHP 8.2 or later
- Bash, rsync, Node.js with npm, Composer, and WP-CLI for the build

```bash
git clone https://github.com/kpirnie/wpplugin-security-header-generator.git
cd wpplugin-security-header-generator
git checkout develop
npm install
npm run build
```

## Project layout

| Path | Purpose |
| ---- | ------- |
| `source/` | Plugin source, assets, and WordPress.org readme |
| `distribute/` | Generated plugin files used for release ZIPs |
| `build.sh` | Builds the release files from source |

## Making changes

1. Fork the repository and create a branch from `develop`: `git checkout -b feature/short-description`
2. Keep the change focused. Don't mix unrelated fixes, refactors, or reformatting into the same pull request.
3. Match the surrounding code: naming, comment style, and error handling.
4. Comment new code properly, following the project's documentation style.
5. Run the checks below.

```bash
composer validate --no-check-publish
npm run build
```

Keep credentials, `.env` files, and local build output out of contribution commits. The project commits the generated `distribute/` directory for releases.

## Pull requests

- Target the `develop` branch.
- Describe what changed and why, and link any related issue.
- Note how you verified the change.
- Keep the first line of each commit message short and in the imperative mood, for example `Fix crash when the config file is missing`.

Pull requests are reviewed as time allows. You may be asked for changes before a merge.

## License

By contributing, you agree that your contributions are licensed under the [MIT License](LICENSE).
