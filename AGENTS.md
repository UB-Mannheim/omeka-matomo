# Repository guide

This is an Omeka Classic plugin for Matomo Analytics.

- [MatomoPlugin.php](MatomoPlugin.php): plugin hooks, configuration, and tracking output.
- [config-form.php](views/admin/config-form.php): admin settings form.
- [matomo.js](views/public/javascripts/matomo.js): public JavaScript tracker setup.
- [plugin.ini](plugin.ini): plugin metadata and Omeka compatibility.
- [README.md](README.md): installation, usage, and configuration.
- [roadmap.md](roadmap.md): task status and future features.
- [LICENSE](LICENSE): license terms.

## Commits and pull requests

- One task per branch and pull request, created from `main`. No unrelated
  cosmetic changes.
- Commits are signed off (`git commit -s`). Work materially shaped by an AI
  tool also carries an `Assisted-by` trailer before the sign-off, and no
  `Co-Authored-By` for the tool:

  ```
  Assisted-by: <ModelName> <Version> (<Vendor>)
  Signed-off-by: Jane Doe <jane@example.org>
  ```
