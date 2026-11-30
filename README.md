# Mama Njeri's Kitchen

Responsive one-page restaurant website based on the supplied `index.html` reference.

## Project folders
- `html/` — website page
- `css/` — responsive styling
- `javascript/` — navigation and client-side form validation
- `php/` — reservation handler and database connection
- `database/` — MySQL schema
- `images/` — optional local image assets

## Run with XAMPP
1. Copy the complete `Mama-Njeri-Kitchen` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database/mama_njeri_kitchen.sql`, and run it.
5. Visit `http://localhost/Mama-Njeri-Kitchen/html/`.

The reservation form posts to `php/reserve.php`, validates the submitted values again on the server, and stores them in the `reservations` table using PDO prepared statements.

## Images
The page includes local image paths with online Unsplash fallbacks, so it will display even before you add image files. For an offline submission, download suitable food/kitchen photographs from Wikimedia Commons, Unsplash, or Pexels, save them in `images/`, and use these filenames:
`kitchen.jpg`, `nyama-choma.jpg`, `kenyan-meal.jpg`, `salad.jpg`, `pilau.jpg`, `traditional-food.jpg`, `dining.jpg`, `family-combo.jpg`.

Check each image's licence and attribution requirements before publishing. Do not use photographs you do not have permission to use.

## GitHub publishing
Create a **public** repository named `Mama-Njeri-Kitchen`, then run these commands from this project folder:

```bash
git init
git add .
git commit -m "Build Mama Njeri's Kitchen restaurant website"
git branch -M main
git remote add origin https://github.com/YOUR-GITHUB-USERNAME/Mama-Njeri-Kitchen.git
git push -u origin main
```

Replace `YOUR-GITHUB-USERNAME` with your GitHub username. Do not commit passwords or private credentials.
