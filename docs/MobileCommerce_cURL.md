# Mobile commerce API

Use Postman Import → Raw text for any single cURL below, or import MobileCommerce.postman_collection.json. The collection contains 36 requests including setup and alternative flows. Send them individually. Running all of them would create multiple orders and conflicting actions.

## Before testing on Hostinger

Enable Razorpay in Admin → Store Settings. For a test payment without a mobile app, open [RazorpayTest.html](RazorpayTest.html) in a browser on your local development server. Paste only the checkout response and use Razorpay test mode. Paste the resulting JSON into the raw body of request 15. The helper loads the official checkout SDK and accepts only test keys. Never enter real payment details during testing.

1. Deploy the changed Laravel files, composer.json, composer.lock and migration. From the project folder run `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` and `php artisan optimize:clear`. Keep APP_DEBUG=false. Ensure storage is writable. Run Laravel's `php artisan schedule:run` every minute via cron to release unpaid reservations after one hour.
2. Set Razorpay test keys and a separate webhook secret in Store Settings or RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET and RAZORPAY_WEBHOOK_SECRET. Enable automatic capture. Configure **https://mindful-ivory-crane-58.hostingersite.com/webhooks/razorpay** for payment.captured, order.paid, payment.failed and refund.processed. Razorpay signs the raw body. Never put the secret in Postman or the app.
3. Activate a shipping method. Under Admin → Mobile App & Returns set the pickup address and ETA, support contacts, FAQs, minimum versions and store links for each theme. For veena-new a blank pickup location uses Store Settings → Store Address. Select Disable pickup to turn it off. Other themes need an explicit pickup location. Blank support fields use store contact details. An empty FAQ list uses the published FAQ page.
4. In Postman set email and password locally and select the correct theme. Login or register once. The collection saves the access token, order number and Razorpay order ID automatically. For individual cURLs replace all {{placeholders}} or define matching Postman variables. Use IDs from products, checkout options, pages and notifications. Example IDs and coupons are illustrative.
5. Add a product to the cart. Choose one checkout example. Coupon application is a preview before shipping. Send coupon_code again on checkout. The server calculates all prices in INR. Omit billing_address for same-as-shipping. For pickup, provide billing_address only. Change the idempotency key for every new purchase and reuse it only to retry identical input.
6. Checkout creates a pending store order and a Razorpay order. Use data.key_id as key, data.razorpay_order_id as order_id, data.amount in paise and data.currency in [Razorpay Checkout](https://razorpay.com/docs/payments/payment-gateway/web-integration/standard/integration-steps/). Complete test payment in the app or web SDK. Copy razorpay_payment_id and razorpay_signature from the successful handler into Postman. Verification checks the signature and [captured payment](https://razorpay.com/docs/api/payments/fetch-with-id/). Postman alone cannot generate valid checkout credentials. No separate place-order call is necessary.
7. Use Send and Download for the invoice. For cancellation choose an unshipped order without courier assignment. Process refunds manually in Razorpay. A full refund.processed event updates payment status. A late capture after cancellation stays cancelled and appears for refund review. For returns or exchanges, use a delivered or collected order. One request per whole order is supported. Completing a return restores stock. Exchange fulfillment is manual.
8. FCM registration stores encrypted tokens. Customer notices are in-app. No external push service is configured. Force update returns a flag for the app to enforce. Paginated lists expose data.data and accept page. Typical errors include 401 for invalid tokens, 404 for inaccessible orders, 409 for state conflicts, 422 for validation and 502 for gateway failures.

## 1. Available themes

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/themes' \
  --header 'Accept: application/json'
```

## 2. Register a test customer

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/register' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "email": "{{email}}",
  "password": "{{password}}",
  "name": "Asha Patil",
  "phone": "9876543210"
}'
```

## 3. Login

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/login' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "email": "{{email}}",
  "password": "{{password}}"
}'
```

## 4. Products

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/products' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}'
```

## 5. Product and variants

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/products/{{product_id}}' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}'
```

## 6. Add simple product

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/cart' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "product_id": "{{product_id}}",
  "quantity": 1
}'
```

## 7. Add variable product

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/cart' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "product_id": "{{product_id}}",
  "variant_id": "{{variant_id}}",
  "quantity": 1
}'
```

## 8. View cart

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/cart' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 9. Shipping methods, pickup and addresses

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/checkout/options' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 10. List coupons

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/coupons' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 11. Apply coupon preview

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/coupons/apply' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "coupon_code": "{{coupon}}"
}'
```

## 12. Place order and create Razorpay order — ship

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/checkout' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "contact": "{{email}}",
  "marketing_opt_in": false,
  "save_address": true,
  "delivery": "ship",
  "shipping_method_id": "{{shipping_id}}",
  "shipping_address": {
    "firstname": "Asha",
    "lastname": "Patil",
    "address": "12 Park Road",
    "apartment": "Flat 202",
    "city": "Pune",
    "state": "Maharashtra",
    "country": "India",
    "zip": "411001",
    "mobile": "9876543210"
  },
  "idempotency_key": "{{ship_key}}"
}'
```

## 13. Ship with coupon and separate billing

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/checkout' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "contact": "{{email}}",
  "marketing_opt_in": false,
  "save_address": true,
  "delivery": "ship",
  "shipping_method_id": "{{shipping_id}}",
  "shipping_address": {
    "firstname": "Asha",
    "lastname": "Patil",
    "address": "12 Park Road",
    "apartment": "Flat 202",
    "city": "Pune",
    "state": "Maharashtra",
    "country": "India",
    "zip": "411001",
    "mobile": "9876543210"
  },
  "idempotency_key": "{{coupon_key}}",
  "billing_address": {
    "firstname": "Asha",
    "lastname": "Patil",
    "address": "6 Lake Road",
    "apartment": "Flat 202",
    "city": "Pune",
    "state": "Maharashtra",
    "country": "India",
    "zip": "411001",
    "mobile": "9876543210"
  },
  "coupon_code": "{{coupon}}"
}'
```

## 14. Place order and create Razorpay order — pickup

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/checkout' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "contact": "{{email}}",
  "marketing_opt_in": false,
  "save_address": true,
  "delivery": "pickup",
  "billing_address": {
    "firstname": "Asha",
    "lastname": "Patil",
    "address": "12 Park Road",
    "apartment": "Flat 202",
    "city": "Pune",
    "state": "Maharashtra",
    "country": "India",
    "zip": "411001",
    "mobile": "9876543210"
  },
  "idempotency_key": "{{pickup_key}}"
}'
```

## 15. Verify payment

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/payments/verify' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "order_number": "{{order_number}}",
  "razorpay_order_id": "{{razorpay_order_id}}",
  "razorpay_payment_id": "{{razorpay_payment_id}}",
  "razorpay_signature": "{{razorpay_signature}}"
}'
```

## 16. Order history

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/orders?page=1' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 17. Order details

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/orders/{{order_number}}' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 18. Tracking

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/orders/{{order_number}}/tracking' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 19. Download PDF invoice

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/orders/{{order_number}}/invoice' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 20. Cancel before shipment

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/orders/{{order_number}}/cancel' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "reason": "Ordered by mistake"
}'
```

## 21. Request return

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/orders/{{order_number}}/requests' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "type": "return",
  "reason": "Wrong size"
}'
```

## 22. Request exchange

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/orders/{{order_number}}/requests' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "type": "exchange",
  "reason": "Please exchange M for L"
}'
```

## 23. Android config and force update

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/app-config?platform=android&version=1.0.0' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}'
```

## 24. iOS config and force update

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/app-config?platform=ios&version=1.0.0' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}'
```

## 25. Static pages

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/pages' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}'
```

## 26. Page details

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/pages/{{page_slug}}' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}'
```

## 27. FAQs

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/faqs' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}'
```

## 28. Support contacts

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/support' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}'
```

## 29. Open support ticket

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/support/tickets' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "title": "Delivery question",
  "message": "When will my parcel arrive?"
}'
```

## 30. My support tickets

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/support/tickets' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 31. Register FCM token

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/fcm-token' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "platform": "android",
  "token": "{{fcm_token}}"
}'
```

## 32. Notifications

```bash
curl --request GET 'https://mindful-ivory-crane-58.hostingersite.com/api/notifications?page=1' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 33. Mark notification read

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/notifications/{{notification_id}}/read' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{}'
```

## 34. Unregister FCM token

```bash
curl --request DELETE 'https://mindful-ivory-crane-58.hostingersite.com/api/fcm-token' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "token": "{{fcm_token}}"
}'
```

## 35. Logout current session

Use the theme and bearer token from login. If the device registered for notifications, unregister its FCM token first. Logout revokes only this access token. Reusing it returns HTTP 401.

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/logout' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}'
```

## 36. Save customer address before checkout

Run after login, before logout. Fill in the real customer's address variables locally. This saves a default address, updates their profile and returns the saved row. Repeat request 9 to retrieve options. A profile-only address has a null ID until saved. Customers without a saved address or profile address receive an empty list. Order history is never used for this lookup.

```bash
curl --request POST 'https://mindful-ivory-crane-58.hostingersite.com/api/addresses' \
  --header 'Accept: application/json' \
  --header 'X-Theme-Name: {{theme}}' \
  --header 'Authorization: Bearer {{access_token}}' \
  --header 'Content-Type: application/json' \
  --data-raw '{
  "label": "Home",
  "name": "{{customer_name}}",
  "phone": "{{customer_phone}}",
  "address": "{{street_address}}",
  "city": "{{city}}",
  "state": "{{state}}",
  "zip": "{{pin_code}}",
  "country": "India",
  "is_default": true
}'
```
