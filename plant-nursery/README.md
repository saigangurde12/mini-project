# EcoPlant - Plant Nursery Management System

EcoPlant is a professional, standalone web application designed for managing a plant nursery catalog, handling customer orders, and tracking business performance. Built with a focus on simplicity and portability, it requires no external database setup or complex server configurations.

## 🌿 Key Features

- **Storefront**: A beautiful, responsive catalog with diverse plant varieties.
- **Advanced Filtering**: Shop by category, search by name, or sort by price.
- **Shopping Cart**: Seamless add-to-cart experience with stock validation.
- **Secure Checkout**: Simple checkout process with Cash on Delivery and Mock Online Payment options.
- **Order Tracking**: Customers can track their orders in real-time.
- **Admin Dashboard**:
  - Manage plant catalog (Inventory, pricing, images).
  - Manage categories.
  - Track orders and update statuses.
  - Revenue and low-stock reports.

## 🛠️ Technology Stack

- **Frontend**: Vanilla CSS3, Javascript, HTML5 (Semantic).
- **Backend**: PHP 7.4+ (Standalone mode).
- **Database**: SQLite (No configuration required).
- **Design**: Premium custom design for a high-end botanical feel.

## 🚀 Quick Start

Ensure you have **PHP** and **Node.js/npm** installed on your system.

### 1. Initialize the Project
Standard npm commands to set up the environment and database:
```bash
npm run seed
```

### 2. Start the Application
Run the built-in development server:
```bash
npm start
```
The application will be available at [http://localhost:8000](http://localhost:8000).

### 3. Admin Access
Log in to the management dashboard to manage your nursery:
- **URL**: [http://localhost:8000/admin](http://localhost:8000/admin)
- **Default Username**: `admin`
- **Default Password**: `password` (Recommended to change for production)

## 📁 Project Structure

- `admin/`: Management panel screens and logic.
- `assets/`: UI/UX resources (CSS, JS, Icons).
- `includes/`: Core functions and reusable components.
- `database.sqlite`: The self-contained database file.
- `package.json`: Task automation and project meta.

## 📄 License
This project is licensed under the MIT License.
