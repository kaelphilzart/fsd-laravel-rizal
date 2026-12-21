## 1. Entity Relationship Diagram (ERD)

erDiagram
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : "morphs tokenable"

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
        bigint tokenable_id "morphs"
        text name
        string token UK "varchar(64)"
        text abilities "nullable"
        timestamp expires_at "nullable, idx"
        timestamp created_at
        timestamp updated_at
    }

    METRICS {
        bigint id PK
        string node_id "varchar(120) - unique & idx"
        timestamp collected_at "unique & idx"
        decimal cpu_usage_pct "decimal(5,2)"
        bigint ram_total_bytes "unsigned"
        bigint ram_used_bytes "unsigned"
        decimal ram_used_pct "decimal(5,2)"
        string disk_path "varchar(120), default '/', unique"
        bigint disk_total_bytes "unsigned"
        bigint disk_used_bytes "unsigned"
        decimal disk_used_pct "decimal(5,2)"
        timestamp created_at
        timestamp updated_at
    }
