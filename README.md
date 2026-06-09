# Hotel Booking System

Simple hotel booking system — PHP + MariaDB + Apache on Kali Linux.

---

## First Time Setup (বাসায় — শুধু একবার)

### 1. Install করো
```bash
sudo apt update
sudo apt install apache2 php php-mysqli mariadb-server git -y
sudo systemctl start apache2
sudo systemctl start mariadb
```

### 2. Project folder বানাও
```bash
sudo mkdir /var/www/html/hotel
sudo chown -R $USER:$USER /var/www/html/hotel
cd /var/www/html/hotel
```

### 3. ZIP extract করো
```bash
cd ~/Downloads
unzip hotel-booking.zip
cp -r hotel/* /var/www/html/hotel/
```

### 4. Database setup করো
```bash
sudo mysql -u root < /var/www/html/hotel/sql/db_creation.sql
```

### 5. Browser এ দেখো
```
http://localhost/hotel/
```

### 6. GitHub repo বানাও (browser এ)
- github.com এ login করো
- New Repository → নাম দাও "hotel-booking" → Public → Create

### 7. Git init করো
```bash
cd /var/www/html/hotel
git init
git remote add origin https://github.com/YOUR_USERNAME/hotel-booking.git
git add .
git commit -m "Initial: full project"
git push -u origin main
```

---

## Lab 1 — Database + Server Setup

### বাসায় করবে:
- db_creation.sql দেখো, বোঝো
- MariaDB তে run করে tables দেখো
- README পড়ো

### বাসায় push করবে:
```bash
cd /var/www/html/hotel
git add sql/db_creation.sql README.md .gitignore
git commit -m "Lab1: DB schema ready"
git push origin main
```

### Lab এ clone করবে:
```bash
# Apache + MariaDB চালু করো
sudo systemctl start apache2
sudo systemctl start mariadb

# Clone করো
sudo git clone https://github.com/YOUR_USERNAME/hotel-booking.git /var/www/html/hotel
sudo chown -R $USER:$USER /var/www/html/hotel

# Database setup করো
sudo mysql -u root < /var/www/html/hotel/sql/db_creation.sql

# MariaDB তে ঢুকে দেখাও
sudo mysql -u root
SHOW DATABASES;
USE hotel_db;
SHOW TABLES;
SELECT * FROM rooms;
```

---

## Lab 2 — PHP + Web Server Connection

### বাসায় করবে:
- db.php দেখো
- http://localhost/hotel/ browser এ open করো
- Room list দেখাচ্ছে কিনা দেখো

### বাসায় push করবে:
```bash
cd /var/www/html/hotel
git add db.php index.php
git commit -m "Lab2: PHP DB connect, room list"
git push origin main
```

### Lab এ clone করবে:
```bash
sudo systemctl start apache2
sudo systemctl start mariadb

sudo rm -rf /var/www/html/hotel
sudo git clone https://github.com/YOUR_USERNAME/hotel-booking.git /var/www/html/hotel
sudo chown -R $USER:$USER /var/www/html/hotel

sudo mysql -u root < /var/www/html/hotel/sql/db_creation.sql
```

### Lab এ দেখাবে:
```
Browser: http://localhost/hotel/
→ Room list দেখাচ্ছে
```

---

## Lab 3 — Guest Booking Form

### বাসায় করবে:
- Register করো একটা account
- Room book করো
- Confirm page এ booking ID দেখো
- Search page এ ID দিয়ে খোঁজো

### বাসায় push করবে:
```bash
cd /var/www/html/hotel
git add book.php confirm.php search.php
git commit -m "Lab3: Guest booking + search"
git push origin main
```

### Lab এ clone করবে:
```bash
sudo systemctl start apache2
sudo systemctl start mariadb

sudo rm -rf /var/www/html/hotel
sudo git clone https://github.com/YOUR_USERNAME/hotel-booking.git /var/www/html/hotel
sudo chown -R $USER:$USER /var/www/html/hotel

sudo mysql -u root < /var/www/html/hotel/sql/db_creation.sql
```

### Lab এ দেখাবে:
```
1. http://localhost/hotel/         → Room list
2. Book Now click করো             → Booking form
3. Form fill করো → Submit         → Confirm page + Booking ID
4. http://localhost/hotel/search.php → ID দিয়ে search করো
```

---

## Lab 4 — Guest Login System

### বাসায় করবে:
- Register করো
- Login করো
- My Bookings দেখো
- Logout করো

### বাসায় push করবে:
```bash
cd /var/www/html/hotel
git add register.php login.php logout.php my_bookings.php
git commit -m "Lab4: Guest login system"
git push origin main
```

### Lab এ clone করবে:
```bash
sudo systemctl start apache2
sudo systemctl start mariadb

sudo rm -rf /var/www/html/hotel
sudo git clone https://github.com/YOUR_USERNAME/hotel-booking.git /var/www/html/hotel
sudo chown -R $USER:$USER /var/www/html/hotel

sudo mysql -u root < /var/www/html/hotel/sql/db_creation.sql
```

### Lab এ দেখাবে:
```
1. /register.php → নতুন account বানাও
2. /login.php    → login করো
3. Room book করো
4. /my_bookings.php → নিজের bookings দেখো
5. Logout করো
```

---

## Lab 5 — Admin Panel + Room CRUD

### বাসায় করবে:
- admin/login.php তে login করো
- নতুন room add করো
- Room edit করো
- Guest list দেখো

### বাসায় push করবে:
```bash
cd /var/www/html/hotel
git add admin/login.php admin/dashboard.php admin/rooms.php admin/guests.php admin/logout.php
git commit -m "Lab5: Admin panel + room CRUD"
git push origin main
```

### Lab এ clone করবে:
```bash
sudo systemctl start apache2
sudo systemctl start mariadb

sudo rm -rf /var/www/html/hotel
sudo git clone https://github.com/YOUR_USERNAME/hotel-booking.git /var/www/html/hotel
sudo chown -R $USER:$USER /var/www/html/hotel

sudo mysql -u root < /var/www/html/hotel/sql/db_creation.sql
```

### Lab এ দেখাবে:
```
1. /admin/login.php
   Email: admin@hotel.com
   Password: password

2. Dashboard → summary দেখাও
3. Rooms → নতুন room add করো
4. Guests → list দেখাও
```

---

## Lab 6 — Booking Management + Revenue

### বাসায় করবে:
- admin/bookings.php এ booking cancel করো
- Cancel করার পর room আবার available হয় কিনা দেখো
- stats.php তে revenue দেখো

### বাসায় push করবে:
```bash
cd /var/www/html/hotel
git add admin/bookings.php admin/stats.php
git commit -m "Lab6: Booking cancel + revenue stats"
git push origin main
```

### Lab এ clone করবে:
```bash
sudo systemctl start apache2
sudo systemctl start mariadb

sudo rm -rf /var/www/html/hotel
sudo git clone https://github.com/YOUR_USERNAME/hotel-booking.git /var/www/html/hotel
sudo chown -R $USER:$USER /var/www/html/hotel

sudo mysql -u root < /var/www/html/hotel/sql/db_creation.sql
```

### Lab এ দেখাবে:
```
1. Guest হিসেবে একটা booking করো
2. Admin এ login করো
3. Bookings → Cancel করো
4. Index page এ room আবার Available দেখাও
5. Stats → Revenue দেখাও
```

---

## Lab 7 — Final Demo

### বাসায় করবে:
- পুরো flow একবার test করো
- কোনো error আছে কিনা দেখো
- Final push করো

### বাসায় push করবে:
```bash
cd /var/www/html/hotel
git add .
git commit -m "Lab7: Final version ready"
git push origin main
```

### Lab এ clone করবে:
```bash
sudo systemctl start apache2
sudo systemctl start mariadb

sudo rm -rf /var/www/html/hotel
sudo git clone https://github.com/YOUR_USERNAME/hotel-booking.git /var/www/html/hotel
sudo chown -R $USER:$USER /var/www/html/hotel

sudo mysql -u root < /var/www/html/hotel/sql/db_creation.sql
```

### Lab এ দেখাবে (পুরো flow):
```
1. http://localhost/hotel/         → Homepage
2. Register → Login
3. Room book করো → Confirm page
4. Search by booking ID
5. Admin login করো
6. Dashboard → Rooms → Bookings → Cancel → Stats
```

---

## Default Admin Login
- URL: http://localhost/hotel/admin/login.php
- Email: admin@hotel.com
- Password: password

---

## File Structure
```
hotel/
├── db.php
├── index.php
├── register.php
├── login.php
├── logout.php
├── book.php
├── confirm.php
├── search.php
├── my_bookings.php
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── rooms.php
│   ├── bookings.php
│   ├── guests.php
│   ├── stats.php
│   └── logout.php
└── sql/
    └── db_creation.sql
```
