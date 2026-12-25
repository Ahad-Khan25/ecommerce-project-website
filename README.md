# SwiftShip — Electronics E-Commerce & Parcel Shipping Platform

> Full-stack **Laravel 12** e-commerce storefront and parcel fulfillment platform integrated with **PayFast Pakistan** merchant checkout and MySQL persistence.

## Key Capabilities
- **Storefront & Catalog:** Category filtering, product detail views, session/authenticated cart, and order history.
- **PayFast PK Payment Gateway:** Localized Pakistani payment checkout and callback verification workflow.
- **Parcel & Shipping Management:** Shipment creation, status tracking, and administrative order management dashboard.

## Quickstart

```bash
git clone https://github.com/Ahad-Khan25/ecommerce-project-website.git
cd ecommerce-project-website
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## License

Released under the [MIT License](./LICENSE).
