# Frontend API

Base URL:

```text
http://localhost:8080/api
```

All responses use JSON:

```json
{
  "success": true,
  "data": {}
}
```

## Public Frontend Endpoints

### Site Data

Get everything needed for the frontend homepage:

```http
GET /api/site.php
```

Returns:

- settings
- menus
- banners
- categories
- products

### Settings

```http
GET /api/settings.php
```

### Products

```http
GET /api/products.php
GET /api/products.php?id=1
GET /api/products.php?category_id=2
GET /api/products.php?search=phone
GET /api/products.php?limit=8
```

### Categories

```http
GET /api/categories.php
GET /api/categories.php?id=1
```

### Banners

```http
GET /api/banners.php
```

### Frontend Users

Users created from the frontend sign-up form are stored as dashboard customers.

```http
GET /api/users.php
GET /api/users.php?id=1
```

### Menus

```http
GET /api/menus.php
```

## Example JavaScript

```js
const response = await fetch("http://localhost:8080/api/site.php");
const result = await response.json();

if (result.success) {
  console.log(result.data.products);
}
```

Product and image records include both the stored path and full URL:

```json
{
  "image": "/uploads/products/example.jpg",
  "image_url": "http://localhost:8080/uploads/products/example.jpg"
}
```
