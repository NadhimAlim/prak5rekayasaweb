# TODO - API Products CRUD (Service + Controller + Routes)

- [x] Create `app/Services/ProductService.php` with CRUD methods
- [x] Create `app/Http/Controllers/API/ProductController.php` using `ProductService`
- [x] Update `routes/api.php` with CRUD routes under `products` prefix
- [ ] Run `php artisan migrate`
- [ ] Run `php artisan db:seed` (optional, if you want demo data)
- [ ] Run `php artisan route:list` and verify `api/products...` routes exist
- [ ] Test in Postman:
  - [ ] GET    `/api/products`
  - [ ] GET    `/api/products/{id}`
  - [ ] POST   `/api/products`
  - [ ] PUT    `/api/products/{id}`
  - [ ] DELETE `/api/products/{id}`

