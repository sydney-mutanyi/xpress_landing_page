# Deploying to xpressnetworks.co.ke

The landing page runs as one container on the server that already serves
`app.xpressnetworks.co.ke`. That server's Caddy owns ports 80 and 443, so it handles HTTPS
for this site too and passes requests to the container over a shared Docker network.

```text
visitor -> Cloudflare DNS -> Caddy (already running) -> edge network -> xpress-landing
```

Do the steps in order. Replace `SERVER_IP` with your server's address.

## 1. DNS (Cloudflare)

| Type | Name | Content | Proxy status |
| --- | --- | --- | --- |
| A | `@` | `SERVER_IP` | DNS only (grey cloud) |
| A | `www` | `SERVER_IP` | DNS only (grey cloud) |

Delete any other `A`, `AAAA` or `CNAME` records for `@` and `www`. Keep the cloud grey until
step 5, so Caddy can get its certificate.

## 2. Start the site on the server

```bash
ssh root@SERVER_IP
docker network create edge
git clone https://github.com/sydney-mutanyi/xpress_landing_page.git /opt/xpress-landing
cd /opt/xpress-landing
cp .env.production.example .env.production
chmod 600 .env.production
echo "base64:$(openssl rand -base64 32)"
nano .env.production
```

In `.env.production`, paste the generated line after `APP_KEY=` and fill in your contact
details. Keep that key: changing it signs everyone out of the forms.

```bash
docker compose --env-file .env.production -f docker-compose.prod.yml up -d --build --wait
docker compose --env-file .env.production -f docker-compose.prod.yml ps
```

The container should show as `healthy`. It is not visible from the internet yet.

## 3. Point Caddy at it (change in the billing project)

Caddy's settings belong to the billing project, so this change is made and pushed **there**.
Do step 2 first: the billing stack will not start if the `edge` network is missing.

In `docker/caddy/Caddyfile`, add:

```caddy
# Landing page (separate project, reached over the "edge" network)
xpressnetworks.co.ke {
	encode gzip
	reverse_proxy xpress-landing:80
}

www.xpressnetworks.co.ke {
	redir https://xpressnetworks.co.ke{uri} permanent
}
```

In `docker-compose.prod.yml`, give the `caddy` service both networks:

```yaml
  caddy:
    # ...existing settings stay as they are
    networks:
      - net
      - edge
```

and declare the new one at the bottom of the file, under the existing `networks:`:

```yaml
networks:
  net:
    driver: bridge
  edge:
    external: true
```

Commit and push to `main`. The billing deploy recreates Caddy, so expect a few seconds of
interruption to the app. Pick a quiet time.

If you later change only the Caddyfile, recreate Caddy to load it:
`./deploy/dc.sh up -d --force-recreate caddy`

## 4. Check

```bash
curl -I https://xpressnetworks.co.ke
curl -I https://www.xpressnetworks.co.ke
curl -I https://app.xpressnetworks.co.ke/login
```

Expect `200`, `301` and `200`. If the first one fails, read Caddy's log on the server:
`cd /opt/xpressnet && ./deploy/dc.sh logs --tail=50 caddy`

## 5. Cloudflare proxy (optional)

Once step 4 works, you can turn the cloud orange for `@` and `www`. First set
**SSL/TLS > Overview** to **Full (strict)**. That setting covers the whole domain.

## 6. Turn on automatic deploys

Make a key used only for this repository. On your PC:

```bash
ssh-keygen -t ed25519 -f xpress_landing_deploy -N "" -C "github-landing-deploy"
```

Add the contents of `xpress_landing_deploy.pub` as a new line in
`~/.ssh/authorized_keys` on the server.

In the GitHub repository, open **Settings > Secrets and variables > Actions**:

| Kind | Name | Value |
| --- | --- | --- |
| Secret | `SERVER_HOST` | `SERVER_IP` |
| Secret | `SERVER_USER` | the SSH user, such as `root` |
| Secret | `SERVER_SSH_KEY` | the whole private file `xpress_landing_deploy` |
| Variable | `DEPLOY_ENABLED` | `true` |

Then delete both key files from your PC. Open **Actions > CI/CD > Run workflow** to try it.

From now on a push to `main` runs the tests, then deploys if they pass. Pull requests only run
the tests.

## Everyday tasks

Run these on the server in `/opt/xpress-landing`. To shorten them:

```bash
alias dc='docker compose --env-file .env.production -f docker-compose.prod.yml'
```

| Task | Command |
| --- | --- |
| Logs | `dc logs --tail=100 web` |
| Apply a change to `.env.production` | `dc up -d --force-recreate --wait` |
| Read demo requests | `dc exec web php artisan tinker --execute="print_r(App\Models\DemoRequest::latest()->take(20)->get()->toArray());"` |
| Back up demo requests | `dc cp web:/var/www/html/storage/app/database.sqlite ./backup.sqlite` |
| Roll back | `git checkout --detach <good-commit> && dc up -d --build --wait` |

Never run `dc down -v`: it deletes the saved demo requests.
