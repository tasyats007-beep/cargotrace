# CargoTrace — Database ERD & Data Dictionary

## Entity-Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "owns (customer_id)"
    USERS ||--o{ NOTIFICATIONS : "receives"
    USERS ||--o{ AUDIT_LOGS : "performs"
    USERS ||--o{ TRACKING_EVENTS : "records (created_by)"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "handles (handled_by)"

    CARRIERS ||--o{ SHIPMENTS : "transports"
    LOCATIONS ||--o{ SHIPMENTS : "origin (origin_id)"
    LOCATIONS ||--o{ SHIPMENTS : "destination (destination_id)"
    LOCATIONS ||--o{ TRACKING_EVENTS : "checkpoint"

    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "has_history"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "experiences"
    SHIPMENTS ||--o{ NOTIFICATIONS : "triggers"
```

## Tables & Cardinality

1. **`users`**: Stores accounts with `role` (`admin`, `operator`, `customer`). One customer can own many `shipments`.
2. **`carriers`**: Logistics providers (`name`, `code`, `service_type`, `is_active`). One carrier has many `shipments`.
3. **`locations`**: Ports & transit hubs (`name`, `city`, `country`, `code`, `type`, `latitude`, `longitude`). Referenced by `shipments` (`origin_id`, `destination_id`) and `tracking_events`.
4. **`shipments`**: Core shipment record (`tracking_number` unique, `status`, `weight`, `cargo_type`, `expected_departure`, `expected_arrival`, `estimated_arrival`, `is_delayed`, `delay_hours`, `delay_reason`).
5. **`shipment_items`**: Cargo manifest line items belonging to a `shipment` (`onDelete('cascade')`).
6. **`tracking_events`**: Immutable chronological milestones (`status`, `location_name`, `latitude`, `longitude`, `event_at`, `note`, `is_exception`).
7. **`shipment_exceptions`**: Operational issues (`customs_hold`, `weather_delay`, `port_congestion`, `damaged`, `misrouted`, `documentation_issue`) with `priority` and `status` (`open`, `in_progress`, `resolved`).
8. **`notifications`**: In-app alerts per user with `read` flag and `read_at` timestamp.
9. **`audit_logs`**: Tracks actor (`user_id`), `action`, `model`, `model_id`, `description`, and `ip_address`.
10. **`settings`**: Key-value platform configuration, including `delay_threshold_hours` (default `12`).
