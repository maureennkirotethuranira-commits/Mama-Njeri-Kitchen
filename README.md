# Mama Njeri's Kitchen

A responsive one-page Kenyan restaurant website with a reservation form. The supplied `index.html` design and content have been retained and separated into HTML and CSS files.

## Project folders
- `html/index.html` – main website
- `css/style.css` – styling
- `javascript/script.js` – browser-side form validation
- `php/reservation.php` – server-side validation and reservation storage
- `database/mama_njeri.sql` – database and table creation script
- `images/` – folder for any locally stored images (the supplied design currently uses image URLs)

## Run using XAMPP
1. Install and open XAMPP. Start **Apache** and **MySQL**.
2. Copy the whole `Mama-Njeri-Kitchen` folder into `C:\xampp\htdocs\` (Windows) or the equivalent XAMPP `htdocs` directory.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Choose **Import**, select `database/mama_njeri.sql`, and run the import. The script creates the database and reservations table.
5. If your MySQL root account has a password, update `$pass` in `php/reservation.php`. The default XAMPP setup commonly uses a blank password.
6. Visit `http://localhost/Mama-Njeri-Kitchen/html/index.html`. Submit a test reservation.
7. In phpMyAdmin, open `mama_njeri_kitchen` then `reservations` to view saved submissions.

## GitHub upload
Create a **public** GitHub repository named `Mama-Njeri-Kitchen`. Upload the contents of this folder while keeping the folder structure. Commit the files.

**Important:** GitHub Pages only hosts static websites; it does not execute PHP or provide MySQL. The reservation feature must be tested on XAMPP (or another PHP/MySQL web host). Do not publish real customer information or database passwords.

## Before submission
- Confirm the restaurant's actual phone, email, address, prices and opening hours if these are meant to be real. The supplied page includes sample contact details.
- Add locally owned/licensed images to `images/` if your lecturer requires an images folder with image files.
