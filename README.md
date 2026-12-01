<<<<<<< HEAD
# Device4Rent

**Device4Rent** is a web-based electronic device and gadget rental platform built with **PHP**, **MySQL**, and **Bootstrap 5**. It connects equipment vendors with customers looking to rent DSLR/mirrorless cameras, gaming consoles & VR headsets, laptops, studio speakers, and 4K projectors at daily rates.

---

## Features

### Public & Discovery
- **Interactive Homepage (`index.php`):** Mouse-parallax hero section with interactive category scenes (*Tech Workspace*, *Gaming Gadgets*, *Photography*, *Audio & Cinema*), category gallery, and featured gadgets.
- **Device Catalog (`showDevices.php`):** Search by name/brand, sort by newest or price, and filter by category (`Photography`, `Music_Speaker`, `Projectors`, `PC_Systems`, `Gaming`, `Other`).

### Customer Portal
- **Registration & Login (`register.php`, `user_login.php`):** Account creation with dynamic Indian state/city selection (`assets/js/locations.js`), password validation, and CSRF protection.
- **Customer Dashboard (`userdashboard.php`):** Rental statistics, profile summary, recent bookings, and quick actions.
- **Profile Management (`user_profile.php`):** View and update personal details, phone number, state/city, and delivery address.
- **Book & Return Devices (`rentDevice.php`, `viewUserBooking.php`, `return_device.php`):** Rent devices by date and duration, track booking status, cancel pending bookings, or submit a **Return Device** request to the vendor.
- **Feedback (`user_feedback_form.php`, `feedback_form.php`):** Submit platform feedback and ratings.

### Vendor Portal
- **Vendor Registration & Login (`vendor_register.php`, `vendor_login.php`):** Dedicated vendor onboarding and authentication.
- **Vendor Dashboard (`vendor_dashboard.php`):** Overview of listed devices, total bookings, pending approvals, and recent activity.
- **Inventory Management (`device.php`, `show_perticular_vdevice.php`, `vdevicedelete.php`):** Add new devices with category, daily rate, and product photo upload (`uploads/`), or remove listings.
- **Order & Return Management (`showBooking.php`, `deleteBooking.php`):** Confirm customer bookings and click **Receive Device** on return requests to mark rentals as `Returned`.

---

## Tech Stack

- **Backend:** PHP 8.x (`mysqli` prepared statements, session auth, CSRF tokens)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Vanilla JavaScript

---

## Local Setup

### 1. Clone the Repository
```bash
git clone https://github.com/<your-username>/<your-repo-name>.git
cd device
```

### 2. Database Setup
1. Start **MySQL** (e.g., via XAMPP Control Panel).
2. Import `database_setup.sql` into MySQL:
   ```bash
   mysql -u root < database_setup.sql
   ```
   Or import `database_setup.sql` via **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Verify database credentials in `connects.php` (defaults to `localhost`, user `root`, empty password, database `device`).

### 3. Run the Application
- **Using PHP built-in server:**
  ```bash
  php -S localhost:8000
  ```
  Then open http://localhost:8000/index.php in your browser.
- **Or using XAMPP Apache:** Place the project folder in `htdocs/device` and open `http://localhost/device/index.php`.

### Default Seeded Accounts (from `database_setup.sql`)
- **Customer:** `user@example.com` / `Password@123`
- **Vendor:** `vendor@example.com` / `Password@123`

---

## Project Structure

```text
device/
├── assets/
│   ├── css/main.css
│   ├── img/                 # Logo, hero backgrounds, and static images
│   ├── js/
│   │   ├── locations.js     # Indian states & cities selector
│   │   └── main.js
│   └── vendor/              # Bootstrap, Bootstrap Icons, etc.
├── uploads/                 # Uploaded & sample device product images
├── connects.php             # MySQL database connection helper
├── database_setup.sql       # Schema and sample seed data
├── index.php                # Homepage
├── showDevices.php          # Browse & filter devices
├── rentDevice.php           # Device rental booking form
├── register.php             # Customer registration
├── user_login.php           # Customer login
├── userdashboard.php        # Customer dashboard
├── user_profile.php         # Customer profile editor
├── viewUserBooking.php      # Customer bookings list
├── return_device.php        # Customer return device page
├── vendor_register.php      # Vendor registration
├── vendor_login.php         # Vendor login
├── vendor_dashboard.php     # Vendor dashboard
├── device.php               # Add new device listing
├── show_perticular_vdevice.php # Vendor's device listings
└── showBooking.php          # Vendor booking & return management
```
=======
# Device4Rent
>>>>>>> ee7bd84985a1007d591f3783cd88f8b955412169
