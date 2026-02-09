# MCCAnalytics Website

Main landing page for MCCAnalytics at `https://mccanalytics.com`. Showcases the GoldenBoot and Sideline soccer apps.

## Repo Structure

```
index.html      → Landing page
images/         → Logos and product icons
webhook.php     → GitHub webhook handler (version-controlled copy)
```

## Deployment

Pushes to `main` auto-deploy via GitHub webhook:

1. Push to `main`
2. GitHub sends webhook to `https://mccanalytics.com/webhook.php`
3. Webhook runs `git pull` in `/home/jo7qy94ypdj1/public_html`
4. Changes are live immediately

## Related Repos

- **[mccanalytics-wiki](https://github.com/mccanalytics/mccanalytics-wiki)** — DokuWiki documentation (deploys to `/wiki/`)
- **[goldenboot-website](https://github.com/mccanalytics/goldenboot-website)** — GoldenBoot product page (deploys to `goldenboot.mccanalytics.com`)
