PC Parts Hub - CS 3311
Mwape Allison

SETUP (Windows / XAMPP)
1. Extract the project folder to C:\xampp\htdocs\project.
   Rename the old project folder first to keep a backup.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. If you already imported pc_parts_hub_simple for the previous version,
   open http://localhost/phpmyadmin/ and import upgrade_compatibility.sql.
   This keeps existing accounts, orders and stock, and adds sample parts.
   For a fresh database, import schema.sql instead (includes the update).
4. If you do not already have an admin account, open Command Prompt:
   cd /d C:\xampp\htdocs\project
   C:\xampp\php\php.exe setup_admin.php storeowner
   Enter a password of 12-72 bytes. Input is visible; do this privately.
5. Open http://localhost/project/ (or login.php) and register or sign in.
   If MySQL uses a different password or port, edit database.php.

USING THE WEBSITE
Customers begin at My Build List. Click Choose CPU (or another category),
search/sort the parts table, then click Add to return to the build list.
Update quantities or remove parts, then use Checkout to place an order.
Browse All Parts also includes consoles and games. The list is the cart;
one distinct CPU, motherboard, RAM model and case can be selected at a time.
Quantities still work. Remove an old model before selecting a replacement.
The catalog hides incompatible options by default; uncheck the filter to
see them and the reason they are blocked. PHP checks again on add and checkout.
Incomplete builds and individual purchases are allowed.

ADMIN COMPATIBILITY DATA
Enter the following in Specifications, one field per line.
CPU: Socket: AM5
Motherboard (three lines): Socket: AM5 / Memory: DDR5 / Form factor: ATX
RAM: Type: DDR5
Case: Supported motherboards: ATX, Micro-ATX, Mini-ITX
Use matching labels/values (case-insensitive). Missing fields block relevant
pairs until corrected. Demo listings use example sizes; verify custom parts.
The upgrade only updates unchanged original sample specs. If you have edited
them, add the relevant fields manually through Admin.

TEST BEFORE SUBMISSION
- Register and log in. Choose CPU; verify the catalog filters to CPU.
- Search Ryzen, change the category, sort by price and open More info.
- Add an available part; check that it appears in the build list.
- Choose Ryzen 5 7600; B760 DDR4 Motherboard should be hidden.
- Uncheck the compatible filter: B760 is visible but Add is disabled.
- Choose B650 AM5; DDR4 RAM and Compact Micro-ATX Case are blocked.
- Choose DDR5 and ATX case; update quantity or remove parts.
- Clear the build; select B760 first, then verify Ryzen is blocked.
- Add Core i5-13400F, DDR4 RAM and Compact Micro-ATX Case.
- Try submitting an incompatible add directly; PHP should reject it.
- If inventory specs change to cause a conflict, checkout should block.
- Checkout with pickup (or shipping with an address).
- Confirm the order appears in My Orders and the build list is empty.
- Log in as admin; verify stock decreased. Add/edit/hide a product.
- Update the order status and verify it as the customer.
- Visit admin.php as a customer; access must be denied.

NOTES
Plain HTML, CSS, JavaScript, PHP and MySQL; no React or npm needed.
PCPartPicker-inspired layout, not a copy of its branding or its services.
No live retailer prices or real payments. Basic socket, memory and case size
checks only; GPU length, PSU wattage, cooler, BIOS and storage not checked.
Database table structure unchanged; demo inventory update is included.
PHP and JS syntax and compatibility function tested locally. Full database
workflow and SQL import still require XAMPP testing.
