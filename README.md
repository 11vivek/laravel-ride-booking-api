# Laravel Ride Booking API

This project is a simple ride booking system built using Laravel 8.
It provides REST APIs for passengers and drivers, and a basic admin panel
to view all rides.

## Features

### Passenger APIs

- Create a ride request (pickup & destination coordinates)
- Approve a driver
- Mark ride as completed

### Driver APIs

- Update current location
- View nearby pending rides
- Request / claim a ride
- Mark ride as completed

### Ride Completion Logic

A ride is marked as completed only when:
- Passenger marks ride completed
- Driver marks ride completed

### Admin Panel (Blade)

- View list of all rides
- View ride status, passenger ID, driver ID


## Tech Stack

- Laravel 8
- MySQL
- REST APIs (JSON)
- Blade Templates (Admin Panel)


## Installation Steps

- git clone <your-repo-url>
- cd ride-booking
- composer install
- cp .env.example .env
- php artisan key:generate


## Database Setup

- Create database ride_booking
- Update .env file with DB credentials
- php artisan migrate
- php artisan serve

## API Endpoints

## For Passenger
- POST /api/passenger/create-ride
- POST /api/passenger/approve-driver
- POST /api/passenger/complete-ride

## For Driver
- POST /api/driver/update-location
- GET /api/driver/nearby-rides
- POST /api/driver/request-ride
- POST /api/driver/complete-ride

## Admin Panel
- http://127.0.0.1:8000/admin/rides


## Notes
- Authentication is not implemented as per assessment requirement
- Role-based logic is handled internally
- APIs return JSON responses