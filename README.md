# MCCAnalytics Website

Main landing page for MCCAnalytics at `https://mccanalytics.com`: consulting services, healthcare consulting and HDSubmit.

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

- **[goldenboot-website](https://github.com/mccanalytics/goldenboot-website)** — GoldenBoot product page (deploys to `goldenboot.mccanalytics.com`)
