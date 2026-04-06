# Quản Lý Việt - Quick Start Guide (Docker Setup)

This directory contains an automated Docker setup for running Quản Lý Việt locally on Windows.

## Prerequisites

Before you start, make sure you have:

1. **Docker Desktop** installed on Windows
   - Download from: https://www.docker.com/products/docker-desktop
   - Make sure Docker is running before executing setup scripts

## Quick Start (Easiest Method)

### Option 1: Windows Batch File (Click & Run)
```bash
start.bat
```
This will:
- Start Docker services (PHP + MySQL)
- Wait for services to be ready
- Automatically open the application in your browser

### Option 2: PowerShell Script
```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
.\setup.ps1
```

### Option 3: Manual Docker Compose
```bash
docker compose up -d
```

## Access the Application

Once running, access the application at:
```
http://localhost
```

## Database Connection Details

Inside the Docker containers:
- **Host**: `mysql`
- **User**: `quanlyviet`
- **Password**: `quanlyviet123`
- **Database**: `quanlyviet`

For local MySQL client:
- **Host**: `localhost:3306`
- **User**: `quanlyviet`
- **Password**: `quanlyviet123`

## Useful Docker Commands

### View logs
```bash
docker compose logs -f
```

### View logs for specific service
```bash
docker compose logs -f php
docker compose logs -f mysql
```

### Access PHP container shell
```bash
docker compose exec php bash
```

### Access MySQL shell
```bash
docker compose exec mysql mysql -u root -prootpassword
```

### Stop all services
```bash
docker compose down
```

### Restart services
```bash
docker compose restart
```

### Remove everything and start fresh
```bash
docker compose down -v
docker compose up -d
```

## Default Login Credentials

After the first setup, check your database for default admin credentials.

## Project Structure

```
.
├── docker-compose.yml       # Docker configuration
├── Dockerfile.php           # PHP Apache container configuration
├── setup.ps1               # PowerShell setup script
├── start.bat               # Windows batch startup script
├── QUICK_START.md          # This file
├── config_db.php           # Database configuration (auto-created)
├── sql/                    # SQL files for database initialization
├── admin/                  # Admin modules
├── sales/                  # Sales modules
├── purchasing/             # Purchasing modules
├── inventory/              # Inventory modules
├── gl/                     # General ledger modules
├── dashboard/              # Dashboard modules
└── [other modules...]      # Other ERP modules
```

## Troubleshooting

### Docker fails to start
- Make sure Docker Desktop is running
- Check if port 80 and 3306 are available
- Try: `docker compose down -v` then restart

### Cannot connect to MySQL
- Wait longer for MySQL to initialize (first startup takes longer)
- Check logs: `docker compose logs mysql`

### Port already in use
If port 80 or 3306 are already in use, edit `docker-compose.yml`:
```yaml
ports:
  - "8080:80"        # Change 80 to 8080
  - "3307:3306"      # Change 3306 to 3307
```

### Permission denied errors
Run PowerShell as Administrator or use:
```bash
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
```

## File Upload Size

By default, max upload size is set to 100MB. To change it, edit `Dockerfile.php`:
```dockerfile
echo "upload_max_filesize = 200M" >> /usr/local/etc/php/conf.d/uploads.ini
```

Then rebuild: `docker compose up -d --build`

## Performance Tips

1. **WSL2 Backend**: For better performance on Windows, use WSL2 with Docker Desktop
2. **Resource Allocation**: In Docker Desktop settings, allocate enough CPU and memory
3. **Volume Mounting**: The application files are mounted as volumes for live editing

## Support

For issues or questions:
- Check the official documentation: http://quanlyviet.com
- Visit forums: http://forums.quanlyviet.com
- GitHub repository: https://github.com/aodieu/quanlyviet

## License

Quản Lý Việt is released under the GNU GPL v3 license. See LICENSE file for details.
