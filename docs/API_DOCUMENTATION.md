# CargoTrace REST API Documentation

Base URL: `http://127.0.0.1:8000/api`
Authentication: **Laravel Sanctum** (`Authorization: Bearer <token>`)
All responses return `application/json` with standard HTTP status codes (`200`, `201`, `401`, `403`, `404`, `422`).

## 1. Authentication

- `POST /api/register` — Register a new Customer account (`name`, `email`, `password`, `password_confirmation`) → `201`
- `POST /api/login` — Authenticate and receive Bearer token (`email`, `password`) → `200`
- `POST /api/logout` *(auth:sanctum)* — Revoke current token → `200`
- `GET /api/user` *(auth:sanctum)* — Get authenticated user profile → `200`

## 2. Shipments *(auth:sanctum)*

- `GET /api/shipments` — Paginated list (Customers see only their own shipments; supports `?search=`, `?status=`, `?carrier_id=`)
- `POST /api/shipments` *(Admin/Operator)* — Create a shipment → `201` (`403` for Customer)
- `GET /api/shipments/{id}` — View shipment detail (`403` if Customer accesses another customer's shipment)
- `PUT/PATCH /api/shipments/{id}` *(Admin/Operator)* — Update shipment & re-evaluate ETA delay
- `DELETE /api/shipments/{id}` *(Admin only)* — Delete shipment
- `GET /api/shipments/{id}/tracking` — Get chronological tracking events
- `POST /api/shipments/{id}/tracking` *(Admin/Operator)* — Add tracking event (returns `422` on invalid status transition)

## 3. Related Resources *(auth:sanctum)*

- `GET /api/carriers` / `POST /api/carriers` *(Admin only)*
- `GET /api/locations` / `POST /api/locations` *(Admin only)*
- `GET /api/shipments/{id}/exceptions` / `POST /api/shipments/{id}/exceptions` *(Admin/Operator)*
- `PATCH /api/exceptions/{id}` *(Admin/Operator)* — Update exception handling status (`open`, `in_progress`, `resolved`)
