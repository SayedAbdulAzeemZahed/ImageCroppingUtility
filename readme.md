# Image Cropping Utility

A Laravel web utility for uploading, cropping, and managing a gallery of images.

## Description

This application lets a user upload an image, crop it interactively in the
browser, and store the cropped result. Uploaded images can also be organized
and browsed in a simple image gallery with titles and delete support.

## Tech Stack

- PHP 7.1+ / Laravel 5.8
- [Intervention Image](http://image.intervention.io/) for server-side image
  manipulation (crop/resize/save)
- MySQL (or any Laravel-supported database) for gallery metadata
- Laravel Mix (Webpack), Bootstrap 4, jQuery, Sass for the front end
- Blade templates for views

## Features

- **Upload** — upload a profile/source image through a web form.
- **Crop** — interactively select a crop area and submit the crop
  coordinates (`x1`, `y1`, `w`, `h`) to the server, which crops and saves the
  resulting image.
- **Gallery** — upload titled images into a gallery, list them, and remove
  individual entries.

## Architecture

Standard Laravel MVC structure:

- `app/Http/Controllers/ImageController.php` — handles upload and crop
  requests, using Intervention Image to perform the crop and persisting the
  cropped file under `storage/app/public/profile_images`.
- `app/Http/Controllers/ImageGalleryController.php` — handles gallery image
  uploads, listing, and deletion, backed by the `ImageGallery` Eloquent
  model.
- `resources/views` — Blade views for the crop UI and the gallery.
- `routes/web.php` — maps the above to the application's routes.

## Getting Started

### Prerequisites

- PHP 7.1+ with the GD or Imagick extension
- Composer
- Node.js / npm
- A database (MySQL, SQLite, etc.)

### Installation

```bash
git clone <repo-url>
cd ImageCroppingUtility
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

Configure your database connection in `.env`, then run migrations:

```bash
php artisan migrate
```

Build front-end assets and start the dev server:

```bash
npm run dev
php artisan serve
```

## Configuration

All configuration is driven by environment variables in `.env` (see
`.env.example` for the full list of stock Laravel placeholders — database
connection, app key, mail, cache/session drivers, etc.). No real credentials
are present in this repository; copy `.env.example` to `.env` and fill in
values for your own environment.

## Project Context

This is a small, self-contained portfolio project demonstrating image
upload/crop handling in Laravel with the Intervention Image library, plus a
basic CRUD-style gallery feature.

## Author

Sayed Abdul Azeem Zahed
