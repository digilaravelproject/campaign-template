# Extended Theme API — Postman-ready cURL

Base URL: `https://mindful-ivory-crane-58.hostingersite.com`

These examples use `theme_name=veena-new`. Replace `YOUR_BEARER_TOKEN`, IDs, email, OTP, and reset token with real response values. You can paste each complete command into **Postman → Import → Raw text**.

## Prerequisite: existing login API

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/login' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","email":"customer@example.com","password":"old-password"}'
```

Copy `data.access_token` from the response into `YOUR_BEARER_TOKEN` below.

## 1. Forgot password — send 6-digit OTP by email

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/forgot-password' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","email":"customer@example.com"}'
```

## 2. Verify OTP

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/verify-otp' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","email":"customer@example.com","otp":"123456"}'
```

Copy `data.reset_token` from the response for the next request.

## 3. Reset forgotten password

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/reset-password' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","email":"customer@example.com","reset_token":"YOUR_64_CHARACTER_RESET_TOKEN","password":"new-password","password_confirmation":"new-password"}'
```

## 4. Change password while logged in

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/change-password' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","current_password":"old-password","password":"new-password","password_confirmation":"new-password"}'
```

## 5. Delete account

```bash
curl --location --request DELETE 'https://mindful-ivory-crane-58.hostingersite.com/api/account' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","password":"new-password"}'
```

## 6. Home banners / sliders

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/banners?theme_name=veena-new&placement=home_hero' --header 'Accept: application/json'
```

## 7. Get categories

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/categories?theme_name=veena-new' --header 'Accept: application/json'
```

## 8. Get products by category ID

Replace `1` with `data.categories[*].id` from the categories API.

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/categories/1/products?theme_name=veena-new&per_page=16&page=1' --header 'Accept: application/json'
```

The existing `/api/products` endpoint also accepts `category_id=1`.

## 9. Filter and sort products

Supported filters: `category_id`, `category` (slug), `brand` (slug), `min_price`, `max_price`, `availability=in_stock|out_of_stock`, `color` (comma-separated), `size` (comma-separated), `product_type`, and `featured=1`.

Supported `sort_by`: `latest`, `oldest`, `price_asc`, `price_desc`, `rating`, `best_selling`, `featured`, `name_asc`, and `name_desc`.

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/products?theme_name=veena-new&category_id=1&min_price=500&max_price=5000&availability=in_stock&color=Black%2CRed&size=M%2CL&product_type=simple&sort_by=price_asc&per_page=16&page=1' --header 'Accept: application/json'
```

## 10. Search products

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/products/search?theme_name=veena-new&q=jacket&per_page=16&page=1' --header 'Accept: application/json'
```

## 11. Get wishlist

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/wishlist?theme_name=veena-new' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Accept: application/json'
```

## 12. Add / toggle wishlist

Calling this again for the same product removes it.

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/wishlist/toggle' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","product_id":1}'
```

## 13. Remove from wishlist

Replace `1` with the product ID.

```bash
curl --location --request DELETE 'https://mindful-ivory-crane-58.hostingersite.com/api/wishlist/1' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new"}'
```

## 14. Get cart

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/cart?theme_name=veena-new' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Accept: application/json'
```

## 15. Add to cart

For a simple product, omit `variant_id`. For a variable product, send its variant ID.

```bash
curl --location 'https://mindful-ivory-crane-58.hostingersite.com/api/cart' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","product_id":1,"variant_id":null,"quantity":1}'
```

## 16. Update cart quantity

Replace `1` in the URL with `data.items[*].cart_id` from the cart response.

```bash
curl --location --request PATCH 'https://mindful-ivory-crane-58.hostingersite.com/api/cart/1' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new","quantity":3}'
```

## 17. Remove from cart

Replace `1` with the cart ID, not the product ID.

```bash
curl --location --request DELETE 'https://mindful-ivory-crane-58.hostingersite.com/api/cart/1' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new"}'
```

## 18. Clear cart

```bash
curl --location --request DELETE 'https://mindful-ivory-crane-58.hostingersite.com/api/cart' --header 'Authorization: Bearer YOUR_BEARER_TOKEN' --header 'Content-Type: application/json' --header 'Accept: application/json' --data-raw '{"theme_name":"veena-new"}'
```

## Notes

- `theme_name` is mandatory on every endpoint. Allowed values are `veena-new`, `hyper`, `minimal`, and `precious`.
- Protected endpoints require the custom Bearer token returned by register/login.
- OTPs expire after 10 minutes and lock after five incorrect attempts.
- A verified reset token is single-use. A successful forgotten-password reset revokes existing login tokens.
- Product/cart/wishlist IDs must belong to the selected theme.
