# Deploying HEAL for free

The app runs as a Docker container on **Render** (free web service) and stores its data in **Neon** (free PostgreSQL that does not expire). Both sign-ups are free and need no credit card at the time of writing.

## 1. Create the database on Neon

1. Sign up at https://neon.com and create a project (any name, e.g. `heal`), pick the region closest to you.
2. On the project dashboard click **Connect**, choose the default branch and database, **turn off "Connection pooling"**, and copy the **connection string**. It looks like
   `postgresql://user:password@ep-xxxx.region.aws.neon.tech/neondb?sslmode=require` (no `-pooler` in the host). The pooled connection breaks database migrations.
3. Keep it private: it contains the database password.

## 2. Create the web service on Render

1. Sign up at https://render.com with your GitHub account.
2. Click **New > Blueprint** and select the `HEAL-hospital-management-system` repository. Render reads `render.yaml` and proposes a free web service called `heal-hospital`.
3. Render asks for the two values marked `sync: false`:
   - `DB_URL`: paste the Neon connection string from step 1.
   - `APP_URL`: put `https://heal-hospital.onrender.com` for now (change it in step 4 if Render gives a different address).
4. Click **Apply**. The first build takes about 5 to 10 minutes. When it shows **Live**, open the URL at the top of the service page.
5. If the URL differs from what you typed for `APP_URL`, update `APP_URL` under **Environment** and save (Render redeploys automatically).

On every start the container runs the migrations and loads the demo accounts (`DemoDataSeeder`). It only adds sample appointments the first time, so data people create is kept. Set `SEED_DEMO_DATA` to `false` to turn this off.

## Good to know

- **Cold starts:** free Render services sleep after 15 minutes without visits. The next visit wakes it up in about a minute. Opening the link yourself shortly before an interview avoids the wait.
- **Uploaded files** (test reports, medical history files) are stored on the container disk, which free Render services reset on every deploy or restart. The database (on Neon) is permanent.
- **Emails** (password reset) are written to the log instead of being sent, because no mail service is configured.
- **Updates:** every push to the branch Render watches (`main` by default) redeploys the site.

## Run the same image locally

```bash
docker compose up --build
```

Open http://localhost:8080.
