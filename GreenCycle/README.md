# GreenCycle

**GreenCycle** is a web-based recycling management system designed to streamline waste collection and resident engagement. It facilitates efficient scheduling between residents and waste management services, promotes recycling through a rewards program, and provides comprehensive analytics for administrators.

## Features

### Role-Based Access
- **Resident Portal**:
    - **Schedule Pickups**: Easy-to-use form for requesting waste collection.
    - **Digital History**: Track past requests and monitor their status (Pending, Approved, Collected).
    - **Rewards Integration**: Earn points for recycling and redeem them for community perks.
    - **Management**: Cancel pending requests if plans change.
- **Admin Dashboard**:
    - **Overview**: Visual analytics for growth, waste distribution, and zone performance.
    - **User Management**: Full CRUD capabilities for managing residents and staff.
    - **Pickup Logistics**: Approve schedules and log collection weights.
    - **Zone Configuration**: Organize service areas for optimized routing.
- **Staff Portal**:
    - **Assigned Queue**: View pickups assigned by admin.
    - **Collection Completion**: Submit collected weight to close jobs.
    - **Data Sync**: Automatically triggers collection records and resident points.

### Technical Highlights
- **Framework**: Laravel 10
- **Frontend**: Blade Templates with Bootstrap 5 (Responsive Design)
- **Database**: MySQL with Eloquent ORM
- **Security**: Role-based middleware, CSRF protection, and secure authentication.

## Setup Instructions

1.  **Clone the repository**
    ```bash
    git clone <repository_url>
    cd GreenCycle
    ```
2.  **Install Dependencies**
    ```bash
    composer install
    npm install && npm run build
    ```
3.  **Environment Configuration**
    - Copy `.env.example` to `.env`.
    - Set your database credentials in `.env`.
4.  **Database Migration & Seeding**
    ```bash
    php artisan migrate --seed
    ```
    *This will create default accounts:*
    - **Admin**: `admin@greencycle.org` / `password123`
    - **Staff**: `staff@greencycle.org` / `password123`
    - **Resident**: `resident@greencycle.org` / `password123`
5.  **Run the Application**
    ```bash
    php artisan serve
    ```

## Academic Integrity
This project was developed for educational purposes. It utilizes **Artificial Intelligence (GitHub Copilot)** for code generation, debugging, and documentation assistance, adhering to the project's AI usage policy.





