# Run this in PowerShell
cd C:\Users\nallyhoo\.gemini\antigravity\scratch\inventory_system

# 1. Fix Dependencies
C:\xampp\php\php.exe ..\composer.phar install

# 2. Create Database (Manually if this fails)
& "C:\Program Files\MySQL\MySQL Server 9.5\bin\mysql.exe" -u root -pMyDnDb6939$ -e "CREATE DATABASE IF NOT EXISTS inventory_system;"

# 3. Migrate
C:\xampp\php\php.exe artisan migrate:fresh --seed

# 4. Build Assets
npm run build

# 5. Serve
C:\xampp\php\php.exe artisan serve
