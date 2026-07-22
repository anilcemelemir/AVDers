# AVDers Deployment Guide

## Quick Start (Development)

```bash
# Clone the repository
git clone https://github.com/your-repo/avders.git
cd avders

# Copy environment file
cp .env.example .env
# Edit .env with your settings

# Start with Docker Compose
docker-compose up -d

# Access the application
open http://localhost
```

## Production Deployment (Hetzner/DigitalOcean VPS)

### 1. Server Setup (Ubuntu 22.04)

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh
sudo usermod -aG docker $USER

# Install Docker Compose
sudo apt install docker-compose-plugin -y

# Install Nginx (for SSL termination)
sudo apt install nginx certbot python3-certbot-nginx -y
```

### 2. Deploy Application

```bash
# Create app directory
sudo mkdir -p /opt/avders
cd /opt/avders

# Clone repository
git clone https://github.com/your-repo/avders.git .

# Configure environment
cp .env.example .env
nano .env  # Edit with production values

# Build and start containers
docker compose up -d --build

# Check logs
docker compose logs -f
```

### 3. SSL Certificate (Certbot)

```bash
# Copy Nginx config
sudo cp docker/nginx-ssl.conf /etc/nginx/sites-available/avders

# Edit domain name in config
sudo nano /etc/nginx/sites-available/avders
# Replace 'yourdomain.com' with your actual domain

# Enable site
sudo ln -s /etc/nginx/sites-available/avders /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default

# Test Nginx config
sudo nginx -t

# Obtain SSL certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Restart Nginx
sudo systemctl restart nginx
```

### 4. Firewall Setup

```bash
# Allow HTTP/HTTPS
sudo ufw allow 'Nginx Full'
sudo ufw allow OpenSSH
sudo ufw enable
```

### 5. Auto-renewal (SSL)

```bash
# Test renewal
sudo certbot renew --dry-run

# Certbot auto-creates cron job for renewal
```

## Environment Variables

| Variable | Description | Example |
|----------|-------------|---------|
| `DB_HOST` | MySQL host | `db` (Docker) or `localhost` |
| `DB_NAME` | Database name | `course_scheduler` |
| `DB_USER` | Database user | `avders` |
| `DB_PASS` | Database password | `secure_password` |
| `APP_ENV` | Environment | `production` |
| `GOOGLE_CLIENT_ID` | OAuth client ID | `xxx.apps.googleusercontent.com` |
| `GOOGLE_CLIENT_SECRET` | OAuth secret | `GOCSPX-xxx` |

## Docker Commands

```bash
# View logs
docker compose logs -f app

# Restart services
docker compose restart

# Rebuild after code changes
docker compose up -d --build

# Stop everything
docker compose down

# Stop and remove volumes (CAUTION: deletes data)
docker compose down -v

# Access container shell
docker compose exec app sh

# Run migrations manually
docker compose exec app sh -c "mysql -h db -u avders -p course_scheduler < migrations/001_initial.sql"
```

## Database Backup

```bash
# Backup
docker compose exec db mysqldump -u root -p course_scheduler > backup.sql

# Restore
docker compose exec -T db mysql -u root -p course_scheduler < backup.sql
```

## Monitoring

```bash
# Check container status
docker compose ps

# Check resource usage
docker stats

# View Nginx access logs
docker compose exec app tail -f /var/log/nginx/access.log
```

## Troubleshooting

### Container won't start
```bash
docker compose logs app
```

### Database connection failed
```bash
# Check if database is ready
docker compose exec db mysqladmin ping -h localhost

# Check database logs
docker compose logs db
```

### Permission errors
```bash
# Fix permissions
sudo chown -R www-data:www-data /opt/avders
```

### SSL certificate issues
```bash
# Renew manually
sudo certbot renew

# Check certificate status
sudo certbot certificates
```
