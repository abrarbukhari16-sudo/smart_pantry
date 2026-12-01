# Smart Pantry & Expiry Tracker
A web-based kitchen inventory and expiry tracking system built with **PHP**, **Django (Python)**, **MySQL**, and **HTML/CSS**. The application allows users to organize pantry items by category and storage location, monitor upcoming expiration dates, and receive recipe suggestions based on available ingredients.
---
## Features
- **User Authentication:** Secure user registration, login, and session management (`Users` and `User_Email` tables).
- **Pantry Item Management (CRUD):** Add, view, update, and delete pantry items with quantity, expiration date, category, and storage location (`item` table).
- **Expiry Alerts:** Automatically highlights items that are expired or expiring within 3 days.
- **Category Organization:** Manage food categories (`category` table) for structured inventory tracking.
- **Smart Recipe Suggestions:** Suggests recipes matching items currently available in the user's pantry using relational mappings (`Recipe` and `Recipe_ingredient` tables), supported by a **Django REST-style JSON API**.
---
## Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript (Fetch API)
- **Backend (Core Web App):** PHP (PDO) running on XAMPP Apache
- **Backend (Recipe API):** Python 3.12, Django 4.2 LTS, PyMySQL
- **Database:** MySQL / MariaDB (Port `3316`)
---
## Database Schema
The `smart_pantry` database consists of 6 normalized relational tables:
1. `Users` (`UserID`, `UserName`, `password`)
2. `User_Email` (`UserID`, `Email`)
3. `category` (`categoryID`, `categoryName`)
4. `item` (`ItemID`, `ItemName`, `Quantity`, `ExpiryDate`, `StorageLocation`, `UserID`, `categoryID`)
5. `Recipe` (`RecipeID`, `RecipeName`, `instruction`)
6. `Recipe_ingredient` (`RequiredAmount`, `RecipeID`, `ItemID`)
---
## Setup & Installation Instructions
### 1. Place Project Files
Copy the `smart_pantry` folder into your XAMPP `htdocs` directory:
```text
C:\xampp\htdocs\smart_pantry