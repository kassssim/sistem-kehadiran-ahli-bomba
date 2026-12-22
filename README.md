# Sistem Kehadiran Ahli Bomba

A PHP and MySQL web app for recording attendance at a school fire cadet unit's (ahli bomba) activities. The interface is in Malay.

## Features

**Members (`AHLI BIASA`)**
- Sign up and log in with an IC number (No. KP) and password
- View their attendance for each activity
- Confirm their own attendance. The button only appears on the activity date.
- Show a QR code of their IC number for the counter

**Admins (`ADMIN`)**
- Add, edit and delete activities
- Edit and delete members
- Bulk import members from a `.txt` file
- Record attendance at a counter (type or scan the IC number) or with a checklist
- View and print attendance reports

## Demo videos

### Not logged in

https://github.com/user-attachments/assets/1e3485a8-0bce-4b20-86c6-b18bb720c945

### Member (`AHLI BIASA`)

https://github.com/user-attachments/assets/e23a0af9-8986-4705-927d-a2080964438c

### Admin

https://github.com/user-attachments/assets/c739d78f-8e44-4663-9f79-c6cebaf0ff9b

## Requirements

- WampServer (PHP and MySQL)
- A web browser
- Internet access for icons, fonts and QR codes

The database dump was exported from MySQL 8.4.7 with PHP 8.3.28.

## Setup on WampServer

### 1. Copy the project

Copy the `kehadiranH` folder into WampServer's web folder, usually:

```
C:\wamp64\www\kehadiranH
```

### 2. Start WampServer

Wait until the tray icon turns green.

### 3. Create and import the database

1. Open `http://localhost/phpmyadmin` and log in. The WampServer default is user `root` with an empty password. Select MySQL if asked for a server.
2. Create a new database named `kehadiran_ahli`.
3. Select it, open the **Import** tab, choose `kehadiran_ahli.sql` and run the import.

Import into an empty database.

### 4. Check the connection settings

Edit `kehadiranH/connection.php` if your MySQL settings differ:

```php
$nama_host = "localhost";
$nama_sql  = "root";
$pass_sql  = "";
$nama_db   = "kehadiran_ahli";
```

### 5. Open the app

Go to `http://localhost/kehadiranH/`.

## Logging in

The SQL file includes one sample admin and one sample member. Find their login details in the `ahli` table in phpMyAdmin. Change the sample passwords before anyone else uses the system.

New sign-ups are always created as `AHLI BIASA`. To make someone an admin, change their `tahap` value to `ADMIN`.

The sample activities are dated 2024. Add an activity dated today to try self check-in.

## Database

| Table | Contents |
|---|---|
| `ahli` | Members: name, IC number, class, role, password |
| `kelas` | Form and class names |
| `aktiviti` | Activity name, date and start time |
| `kehadiran` | Who attended which activity, and when |

## Importing members

As admin, open **Senarai Ahli** and click the upload icon. The file must be `.txt`, with one member per line:

```
nokp|nama|id_kelas|katalaluan|tahap|
```

- `nokp`: 12 digits, no dashes
- `id_kelas`: an ID from the `kelas` table
- `katalaluan`: up to 15 characters
- `tahap`: `AHLI BIASA` or `ADMIN`

## Security warning

This is a school project. Run it on your own computer only, and do not expose it to the internet.

- SQL queries use user input directly, so they are open to SQL injection.
- Passwords are stored as plain text and are visible to admins.
- Some pages that change data do not check who is logged in, for example `kehadiran-proses.php`.
- User input is printed without escaping (cross-site scripting).
- The QR code feature sends the member's IC number to `api.qrserver.com`.

Use made-up data for testing.
