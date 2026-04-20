# JasaNgoding WordPress Theme

A high-performance, modern WordPress theme built for digital product storefronts and technical documentation. This theme integrates **Midtrans Payment Gateway**, a custom **Accounting System**, and a seamless UI powered by **Tailwind CSS 4**, **Alpine.js**, and **HTMX**.

![WordPress](https://img.shields.io/badge/WordPress-21759B?style=for-the-badge&logo=wordpress&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS_4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![HTMX](https://img.shields.io/badge/HTMX-3366CC?style=for-the-badge&logo=htmx&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)

## 🚀 Key Features

### 🛒 Digital Storefront & E-commerce
- **Custom Product CPT:** Specialized post type for digital products with price, discount, and file upload support.
- **Dynamic Cart System:** Session-based cart handled via **HTMX** for a "Single Page App" feel without the complexity of a heavy framework.
- **Promo Code Logic:** Built-in validation for discount codes with usage limits (quota) and expiration dates.
- **Midtrans Integration:** Fully integrated with Midtrans Snap for secure payments and a robust Webhook handler to process orders automatically.

### 📚 Documentation System
- **Hierarchical Docs:** A dedicated "Dokumentasi" CPT with category support to organize technical guides.
- **Auto Table of Contents:** Automatically generates a floating TOC for long articles using Alpine.js.

### 📊 Built-in Accounting System
- **Double-Entry Bookkeeping:** Custom database tables to track journal entries (`debit`/`credit`).
- **Automated Journals:** Automatically records invoices upon checkout (Accrual) and cash entries upon payment success (Cash Basis).
- **Admin Dashboard:** A visual analytics dashboard with charts (Chart.js) to monitor revenue, expenses, and net profit.

### ⚡ Performance & UX
- **Vite Build Tool:** Fast development and optimized assets.
- **Modern Stack:** Tailwind CSS 4 for styling and Alpine.js for lightweight reactivity.
- **Image Optimization:** Automatic conversion of uploaded images to **AVIF** format for better PageSpeed scores.
- **Sci-Fi UI:** Unique "Cyber" aesthetic with custom cursors and backdrop-blur effects.

## 🛠️ Tech Stack

- **Backend:** PHP (WordPress)
- **Frontend:** Tailwind CSS 4, Alpine.js, HTMX
- **Build Tool:** Vite
- **Database:** MySQL (Custom tables for accounting)
- **Payment:** Midtrans API

## 📦 Installation

1. **Clone the repository** into your WordPress themes folder:
   ```bash
   cd wp-content/themes/
   git clone <https://github.com/yourusername/JasaNgoding.git>
   ```

2. **Install Dependencies:**
   ```bash
   cd JasaNgoding
   npm install
   ```

3. **Development Mode:**
   ```bash
   npm run dev
   ```

4. **Production Build:**
   ```bash
   npm run build
   ```

## ⚙️ Configuration

### 1. Midtrans Setup
Update your Midtrans Server Key in `functions.php` and Client Key in `header.php`:
```php
// functions.php
$server_key = 'YOUR_MIDTRANS_SERVER_KEY';
```

### 2. Accounting System Initialization
After activating the theme, initialize the accounting database tables by visiting:
`http://yourdomain.test/?setup_db_akuntansi=true`

### 3. Demo Data (Optional)
To populate the store with dummy products and documentation:
`http://yourdomain.test/?run_seed=true`
*(Note: You must be logged in as an Administrator)*

## 📝 Custom Post Types

- `produk`: For your digital items.
- `dokumentasi`: For technical guides and manuals.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

---
Developed with ❤️ by JasaNgoding
```
