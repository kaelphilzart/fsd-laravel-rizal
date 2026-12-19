## Deployment Diagram

```mermaid
flowchart LR
    Tauri["Desktop Tauri + Vue (Mac)"]
    Agent["Golang Agent (systemctl)"]

    subgraph Server["Linux Server - fsd.test.intitek.id"]
        App["Nginx + Laravel + Vue"]
        DB[("MariaDB")]
        App --> DB
    end

    Tauri -- "Auth & History API" --> App
    Agent -- "POST /api/metrics" --> App
```