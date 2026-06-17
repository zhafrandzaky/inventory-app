# Inventory System API v1

Base URL: `http://localhost:8000/api/v1`

All protected endpoints require header:
`Authorization: Bearer {token}`

---

## Auth

### POST /register
Body (form-data or JSON):
```json
{
  "name": "string",
  "email": "string",
  "password": "string",
  "password_confirmation": "string"
}
```
Response 201:
```json
{
  "status": "success",
  "data": { "user": {}, "token": "string" },
  "message": "User registered"
}
```

### POST /login
Body:
```json
{ "email": "string", "password": "string" }
```
Response 200:
```json
{
  "status": "success",
  "data": { "user": {}, "token": "string" },
  "message": "User logged in"
}
```

---

## Categories
> All routes require `Authorization: Bearer {token}`

| Method | URL | Auth | Body |
|--------|-----|------|------|
| GET | /categories | user/admin | — |
| POST | /categories | user/admin | `{ name }` |
| GET | /categories/{id} | user/admin | — |
| PUT | /categories/{id} | user/admin | `{ name }` |
| DELETE | /categories/{id} | **admin only** | — |

Response success shape:
```json
{ "success": true, "data": {}, "message": "string" }
```
Response error shape:
```json
{ "success": false, "message": "string" }
```

---

## Items
> All routes require `Authorization: Bearer {token}`

| Method | URL | Auth | Body |
|--------|-----|------|------|
| GET | /items | user/admin | — |
| POST | /items | user/admin | `{ name, stock, price, category_id }` |
| GET | /items/{id} | user/admin | — |
| PUT | /items/{id} | user/admin | `{ name?, stock?, price?, category_id? }` |
| DELETE | /items/{id} | **admin only** | — |

> **Query filter — `GET /items`**
>
> | Param | Required | Description |
> |-------|----------|-------------|
> | `category_id` | No | Filter items by category. Omit to return all items. |
>
> - Omitting `category_id` returns all items.
> - A valid `category_id` with no matching items returns **200 OK** with an empty `data` array (`"data": []`), **not** 404.

---

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK |
| 201 | Created |
| 204 | No Content (DELETE) |
| 401 | Unauthorized (no/invalid token) |
| 403 | Forbidden (role insufficient) |
| 404 | Not Found |
| 422 | Validation failed |
| 500 | Server error |
