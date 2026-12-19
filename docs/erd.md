## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : "has many"

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PERSONAL_ACCESS_TOKENS {
        bigint id PK
        string tokenable_type "morphs"
        bigint tokenable_id "FK, morphs"
        text name
        string token UK "varchar(64)"
        text abilities "nullable"
        timestamp last_used_at "nullable"
        timestamp expires_at "nullable, index"
        timestamp created_at
        timestamp updated_at
    }

    METRICS {
        bigint id PK
        string node_id "varchar(120) - idx & unique"
        timestamp collected_at "idx & unique"
        decimal cpu_usage_pct "decimal(5,2)"
        bigint ram_total_bytes "unsigned"
        bigint ram_used_bytes "unsigned"
        decimal ram_used_pct "decimal(5,2)"
        string disk_path "varchar(120), default '/' - unique"
        bigint disk_total_bytes "unsigned"
        bigint disk_used_bytes "unsigned"
        decimal disk_used_pct "decimal(5,2)"
        timestamp created_at
        timestamp updated_at
    }
```